#!/bin/sh
set -e
export PORT="${PORT:-10000}"

# 1) FastAPI (hanya bisa diakses dari dalam wadah, port 5000)
cd /agent
/opt/venv/bin/uvicorn api.main:app --host 127.0.0.1 --port 5000 &

# 2) Laravel
cd /var/www/html
envsubst '${PORT}' < /etc/nginx/app.conf.template > /etc/nginx/conf.d/app.conf

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/private bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

php artisan storage:link || true
php artisan config:cache
php artisan view:cache

php-fpm -D
exec nginx -g 'daemon off;'