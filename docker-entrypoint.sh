#!/bin/sh
set -e
cd /var/www/html
php artisan package:discover --ansi || true
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
exec "$@"
