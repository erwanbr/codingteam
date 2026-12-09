# CodingTeam on Apache + PHP 8.6 (development / test image).
# PHP_VERSION picks the official php:<version>-apache image, e.g.
#   docker compose build --build-arg PHP_VERSION=8.3
ARG PHP_VERSION=8.6
FROM php:${PHP_VERSION}-apache

# locales: CodingTeam refuses to start without an en_* locale enabled in
# /etc/locale.gen. libonig-dev: mbstring. gettext: msgfmt for the .mo file.
# git/hg/svn: SCM browsing. cloc: code statistics.
RUN apt-get update \
 && apt-get install -y --no-install-recommends \
      locales gettext libonig-dev git mercurial subversion cloc \
 && sed -i -e 's/^# *\(en_US.UTF-8 UTF-8\)/\1/' -e 's/^# *\(fr_FR.UTF-8 UTF-8\)/\1/' /etc/locale.gen \
 && locale-gen \
 && docker-php-ext-install mbstring gettext pdo_mysql \
 && a2enmod rewrite cgi \
 && rm -rf /var/lib/apt/lists/*

COPY docker/php.ini /usr/local/etc/php/conf.d/99-codingteam.ini
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/codingteam-entrypoint
RUN chmod +x /usr/local/bin/codingteam-entrypoint

WORKDIR /var/www/codingteam
ENTRYPOINT ["codingteam-entrypoint"]
CMD ["apache2-foreground"]
