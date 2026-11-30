#!/bin/sh
set -e
export PORT=${PORT:-80}
export LOG_CHANNEL=stderr
export LOG_STACK=stderr
export LOG_LEVEL=${LOG_LEVEL:-debug}

echo "[start] Running database migrations..."
php artisan migrate --force --ansi

echo "[start] Seeding database..."
php artisan db:seed --force --ansi

envsubst '$PORT' < /etc/nginx/http.d/default.conf > /tmp/default.conf
mv /tmp/default.conf /etc/nginx/http.d/default.conf
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf