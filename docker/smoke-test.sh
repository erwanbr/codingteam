#!/usr/bin/env bash
# Smoke test of CodingTeam's main pages, against the Docker stack.
#   docker compose up -d && ./docker/smoke-test.sh [base_url]
# The default base URL uses CT_HTTP_PORT, from the environment or else from
# the repository's .env file. For each page: HTTP status, and the CodingTeam error message if the page
# shows the "An error has occured" screen. Exit code = number of failures.
set -u
if [ -z "${CT_HTTP_PORT:-}" ] && [ -f "$(dirname "$0")/../.env" ]; then
    CT_HTTP_PORT="$(sed -n 's/^[[:space:]]*CT_HTTP_PORT[[:space:]]*=[[:space:]]*\([0-9]\{1,5\}\)[[:space:]]*$/\1/p' "$(dirname "$0")/../.env" | tail -1)"
fi
BASE="${1:-http://localhost${CT_HTTP_PORT:+:$CT_HTTP_PORT}}"
JAR="$(mktemp)"; trap 'rm -f "$JAR"' EXIT
FAIL=0
SINCE="$(date -u +%Y-%m-%dT%H:%M:%SZ)"

check() {   # check <path> [label]
    local path="$1" body code msg
    body="$(curl -s -b "$JAR" -c "$JAR" -H 'Accept-Language: en' -o - -w '\n%{http_code}' "$BASE$path")"
    code="${body##*$'\n'}"; body="${body%$'\n'*}"
    msg=""
    if grep -q 'An error has occured' <<<"$body"; then
        msg="$(sed -e 's/<[^>]*>/\n/g' <<<"$body" | sed -e 's/^[[:space:]]*//' -e '/^$/d' -e '/^&nbsp;$/d' \
              | grep -A3 -m1 '^An error has occured\.$' | sed 1d | grep -v '^Report$' | paste -sd' ' | cut -c1-220)"
    fi
    if [[ "$code" =~ ^(200|301|302)$ && -z "$msg" ]]; then
        printf 'OK    %s  %s\n' "$code" "$path"
    else
        printf 'FAIL  %s  %s  %s\n' "$code" "$path" "$msg"
        FAIL=$((FAIL+1))
    fi
}

csrf_token() {   # csrf_token <path>: the anti-CSRF token of the session, from the forms of a page
    curl -s -b "$JAR" -c "$JAR" -H 'Accept-Language: en' "$BASE$1" \
        | grep -o 'name="ct_csrf_token" value="[0-9a-f]*"' | head -1 | sed 's/.*value="//; s/"$//'
}

post_check() {   # post_check <path> <urlencoded data>: POST a form, then load the page it redirects to
    local path="$1" data="$2" out loc msg
    data="$data&ct_csrf_token=$(csrf_token "$path")"
    out="$(curl -s -b "$JAR" -c "$JAR" -H 'Accept-Language: en' -D - -o /tmp/ct-post-body.$$ --data "$data" "$BASE$path")"
    loc="$(grep -i '^Location:' <<<"$out" | tr -d '\r' | sed -E 's#^[Ll]ocation: *https?://[^/]+##')"
    if [[ -n "$loc" ]]; then
        printf 'OK    POST  %s -> %s\n' "$path" "$loc"
        check "${loc%%#*}"
    else
        msg="$(sed -e 's/<[^>]*>/\n/g' /tmp/ct-post-body.$$ | sed -e 's/^[[:space:]]*//' -e '/^$/d' \
              | grep -A3 -m1 '^An error has occured\.$' | sed 1d | grep -v '^Report$' | paste -sd' ' | cut -c1-220)"
        printf 'FAIL  POST  %s  no redirect %s\n' "$path" "$msg"
        FAIL=$((FAIL+1))
    fi
    rm -f /tmp/ct-post-body.$$
}

echo "== Anonymous pages ($BASE)"
for p in /index /index/about /index/tou /search "/search/?keyword=demo" /paste /paste/new \
         /teams /teams/show/demo-team /teams/create \
         /users/register /users/password /users/show/admin \
         /project/demo /project/demo/bugs /project/demo/board /project/demo/roadmap \
         /project/demo/news /project/demo/doc /project/demo/download /project/demo/forum \
         /project/demo/i18n /project/demo/statistics /project/demo/browse /project/demo/timeline \
         /atom/project/demo/news /atom/project/demo/forum /atom/paste \
         /inc/templates/default/screen.css /inc/templates/default/print.css /inc/templates/default/mobile.css \
         /svg/project/demo/bugs /svg/project/demo/contributors /svg/project/demo/commits /svg/project/demo/history; do
    check "$p"
done

echo "== Login as admin"
curl -s -b "$JAR" -c "$JAR" -o /dev/null -d "login_nickname=admin&login_password=admin&ct_csrf_token=$(csrf_token /index)" "$BASE/index"
if curl -s -b "$JAR" "$BASE/index" | grep -q 'users/logout'; then echo "OK    logged in"; else echo "FAIL  login did not stick"; FAIL=$((FAIL+1)); fi

echo "== Logged-in pages"
for p in /index /projects/add /users/messages /users/briefcase /users/show/admin \
         /dashboard /dashboard/edit/demo /dashboard/versions/demo /dashboard/news/demo \
         /dashboard/accessrights/demo /dashboard/features/demo /dashboard/downloads/demo \
         /dashboard/screenshots/demo /dashboard/i18n/demo /dashboard/briefcase/demo \
         /admin /admin/admin/modules /admin/admin/keys /admin/users/manage /admin/projects/validate \
         /project/demo/bugs /paste/new; do
    check "$p"
done

echo "== Write actions (as admin)"
post_check /paste/new 'title=Smoke+paste&nickname=admin&language=php&time=0&code=%3C%3Fphp+echo+%22hello%22%3B'
post_check /project/demo/bugs/add 'name=Smoke+bug&text=Created+by+smoke+test&version=1.0&type=bugreport&allow_nl2br=1'

if command -v docker >/dev/null && docker compose ps -q web >/dev/null 2>&1; then
    echo "== PHP errors logged by the web container during the run"
    docker compose logs --no-log-prefix --since "$SINCE" web 2>/dev/null \
      | grep -oE '(PHP (Fatal error|Warning|Deprecated|Notice)|CodingTeam (PHP8 notice|deprecated)):.{0,200}' | sed -E 's#\\n.*##; s#\[pid [0-9]+\]##' | sort | uniq -c | sort -rn | head -80
fi

echo "== $FAIL failure(s)"
exit "$FAIL"
