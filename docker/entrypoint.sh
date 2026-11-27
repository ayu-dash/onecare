#!/bin/sh
set -e

php artisan package:discover --ansi || true
php artisan storage:link --force || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
