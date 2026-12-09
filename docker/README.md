# Running CodingTeam with Docker

Local development / test stack: Apache + PHP 8.6 (official `php:8.6-apache`
image) and MySQL 8.0, with `codingteam.sql` imported on first start.
Another PHP version: `docker compose build --build-arg PHP_VERSION=8.3`.

    docker compose up -d --build
    ./docker/smoke-test.sh          # exit code = number of failing pages

Then open http://localhost/ and log in as `admin` / `admin` (demo data from
`docker/initdb/04-demo-data.sql`, local use only).

- Port 80 already taken (e.g. by a local Apache)? `cp .env.example .env` and
  set `CT_HTTP_PORT=8080` in `.env` (not tracked): `docker compose` and the
  smoke test both read it, so the commands above stay the same; then open
  http://localhost:8080/. Links are built from the request's Host header, so
  they keep the port.
- Database: Adminer runs on http://localhost:8081/ (local access only;
  `CT_ADMINER_PORT` changes the port). Server `db`, user `codingteam` /
  `codingteam` (database `codingteam`), or `root` / `root`. From a shell:
  `docker compose exec db mysql -ucodingteam -pcodingteam codingteam`.
- `docker/codingteam.cfg` is mounted over `inc/codingteam.cfg`.
- Reset the database: `docker compose down -v`.
- PHP warnings that PHP 7 reported as notices are logged as
  `CodingTeam PHP8 notice: ...` and deprecations as `CodingTeam deprecated: ...`
  in `docker compose logs web`; the smoke test lists them at the end of its run.
