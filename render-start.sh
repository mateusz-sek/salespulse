#!/usr/bin/env bash
set -e

[ -f .env ] || cp .env.example .env

mkdir -p /var/www/html/database \
         /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache

touch /var/www/html/database/database.sqlite
chmod -R 777 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database

php artisan key:generate --force --no-interaction
php artisan config:clear
php artisan view:clear
php artisan migrate --force
php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
