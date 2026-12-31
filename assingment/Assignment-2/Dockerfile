FROM php:8.4-apache

ENV PORT=10000

# Apache expands PORT when it starts. The PHP image routes Apache errors to stderr.
RUN set -eu; \
    printf '%s\n' 'Listen 0.0.0.0:${PORT}' > "$APACHE_CONFDIR/ports.conf"; \
    sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' \
        "$APACHE_CONFDIR/sites-available/000-default.conf"; \
    sed -i 's/DirectoryIndex index.php index.html/DirectoryIndex index.html/' \
        "$APACHE_CONFDIR/conf-available/docker-php.conf"; \
    cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"; \
    printf '%s\n' 'display_errors = Off' 'display_startup_errors = Off' 'log_errors = On' \
        > "$PHP_INI_DIR/conf.d/zz-production-errors.ini"

RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

COPY index.html style.css form.js submit.php storage.php /var/www/html/
COPY vendor/ /var/www/html/vendor/

RUN apache2ctl configtest && php -l /var/www/html/submit.php

EXPOSE 10000
