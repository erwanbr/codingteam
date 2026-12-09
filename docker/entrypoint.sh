#!/bin/sh
# Prepare the writable directories CodingTeam expects (see INSTALL, section 2)
set -e
cd /var/www/codingteam

for d in public/cache/atom public/cache/rss public/cache/xhtml \
         public/upload/avatars public/upload/briefcase \
         public/upload/projects public/upload/teams \
         public/codestats/temp public/codestats/reports \
         public/svn/_apache public/svn/_authz \
         public/hg/_apache public/hg/_authz \
         public/git/_apache public/git/_authz; do
    mkdir -p "$d"
done
chown -R www-data:root public/cache public/upload public/codestats \
                       public/svn public/hg public/git
chown www-data:root inc/modules/*/infos.xml inc/data/* 2>/dev/null || true

# Build the French translation if it is missing
if [ ! -f i18n/fr/LC_MESSAGES/codingteam.mo ] && [ -f i18n/fr/LC_MESSAGES/codingteam.po ]; then
    msgfmt -o i18n/fr/LC_MESSAGES/codingteam.mo i18n/fr/LC_MESSAGES/codingteam.po || true
fi

exec docker-php-entrypoint "$@"
