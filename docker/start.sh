#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"

sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/*.conf

php artisan config:clear
php artisan route:clear
php artisan view:clear

php artisan migrate --force

exec apache2-foreground