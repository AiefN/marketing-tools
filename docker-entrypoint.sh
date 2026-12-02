#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi

if [ -z "${APP_KEY:-}" ]; then
    CURRENT_KEY=$(grep '^APP_KEY=' .env | cut -d '=' -f2- || true)
    if [ -z "$CURRENT_KEY" ]; then
        php artisan key:generate --force --no-interaction
    fi
fi

PORT_NUM="${PORT:-80}"
sed -ri "s/^Listen [0-9]+/Listen ${PORT_NUM}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT_NUM}>/" /etc/apache2/sites-available/000-default.conf

php artisan optimize:clear
php artisan migrate --force --no-interaction || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache database

exec "$@"
