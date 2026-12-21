# syntax=docker/dockerfile:1

# ---- tahap 1: pasang dependensi PHP (tanpa paket pengembangan) ----
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts --ignore-platform-reqs

# ---- tahap 2: image jalan ----
FROM php:8.4-cli-alpine
WORKDIR /app
COPY --from=vendor /app /app
COPY docker/entrypoint.sh /usr/local/bin/zakat-entrypoint
RUN chmod +x /usr/local/bin/zakat-entrypoint \
 && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache /data \
 && rm -f .env \
 && php artisan package:discover --ansi \
 && printf 'upload_max_filesize=64M\npost_max_size=70M\n' > /usr/local/etc/php/conf.d/zakat.ini

ENV APP_ENV=production \
    APP_DEBUG=false \
    APP_LOCALE=id \
    APP_FALLBACK_LOCALE=id \
    LOG_CHANNEL=stderr \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/data/database.sqlite \
    SESSION_DRIVER=file \
    SESSION_LIFETIME=480 \
    CACHE_STORE=file \
    QUEUE_CONNECTION=sync \
    ZAKAT_BACKUP_DIR=/data/backup

VOLUME ["/data"]
EXPOSE 8000
ENTRYPOINT ["zakat-entrypoint"]
