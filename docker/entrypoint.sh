#!/bin/sh
set -e

if [ ! -f /var/www/html/.env ] && [ -n "$APP_KEY" ]; then
    touch /var/www/html/.env
fi

php artisan config:cache
php artisan migrate --force
php artisan storage:link || true

exec "$@"
