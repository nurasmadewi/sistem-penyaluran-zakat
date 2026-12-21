#!/bin/sh
set -e

mkdir -p /data/backup /data/sessions
[ -f /data/database.sqlite ] || touch /data/database.sqlite

# sesi login disimpan di volume data, supaya tidak hilang saat container dibuat ulang
rm -rf /app/storage/framework/sessions
ln -s /data/sessions /app/storage/framework/sessions

# kunci aplikasi dibuat sekali lalu disimpan di volume data
if [ ! -s /data/app.key ]; then
    php artisan key:generate --show > /data/app.key
fi
export APP_KEY="$(cat /data/app.key)"

php artisan migrate --force
export PHP_CLI_SERVER_WORKERS=4
exec php artisan serve --host=0.0.0.0 --port=8000 --no-reload
