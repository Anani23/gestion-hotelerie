#!/bin/sh
set -e

if [ ! -f /var/www/html/.env ] && [ -n "$APP_KEY" ]; then
    touch /var/www/html/.env
fi

PORT="${PORT:-80}"
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/*.conf

php artisan config:cache
php artisan migrate --force
php artisan storage:link || true

exec "$@"
