#!/bin/sh
set -e

mkdir -p /data/backup
[ -f /data/database.sqlite ] || touch /data/database.sqlite

# kunci aplikasi dibuat sekali lalu disimpan di volume data
if [ ! -s /data/app.key ]; then
    php artisan key:generate --show > /data/app.key
fi
export APP_KEY="$(cat /data/app.key)"

php artisan migrate --force
exec php artisan serve --host=0.0.0.0 --port=8000
