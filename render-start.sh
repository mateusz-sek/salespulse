#!/usr/bin/env bash
set -e
touch /var/www/html/database/database.sqlite
php artisan config:clear
php artisan migrate --force
php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
