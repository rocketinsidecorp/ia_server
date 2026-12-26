# syntax=docker/dockerfile:1
FROM php:8.3-apache-bookworm

# pdo_sqlite, mbstring and filter are already compiled into the official image,
# so no OS packages need to be installed.
RUN set -eux; \
    mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"; \
    docker-php-ext-enable opcache; \
    a2enmod headers expires

COPY docker/php.ini           /usr/local/etc/php/conf.d/zz-rocket.ini
COPY docker/apache/ports.conf /etc/apache2/ports.conf
COPY docker/apache/site.conf  /etc/apache2/sites-available/000-default.conf
COPY docker/apache/rocket.conf /etc/apache2/conf-available/zz-rocket.conf

COPY public/    /var/www/app/public/
COPY src/       /var/www/app/src/
COPY templates/ /var/www/app/templates/
COPY bin/       /var/www/app/bin/

# Code is owned by root and read-only for the web user; only storage/ is writable.
# Permissions are normalised so the build does not depend on the host umask.
RUN set -eux; \
    a2enconf zz-rocket; \
    chmod 0644 /etc/apache2/ports.conf \
               /etc/apache2/sites-available/000-default.conf \
               /etc/apache2/conf-available/zz-rocket.conf \
               /usr/local/etc/php/conf.d/zz-rocket.ini; \
    chmod -R u=rwX,go=rX /var/www/app; \
    mkdir -p /var/www/app/storage; \
    chown www-data:www-data /var/www/app/storage; \
    chmod 0750 /var/www/app/storage

WORKDIR /var/www/app

# Unprivileged user; Apache listens on 8080.
USER www-data
EXPOSE 8080

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
    CMD curl --fail --silent --show-error --output /dev/null http://127.0.0.1:8080/health.php || exit 1
