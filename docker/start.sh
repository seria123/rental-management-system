#!/bin/sh
set -e
export PORT=${PORT:-80}
export LOG_CHANNEL=stderr
export LOG_STACK=stderr
export LOG_LEVEL=${LOG_LEVEL:-debug}
envsubst '$PORT' < /etc/nginx/http.d/default.conf > /tmp/default.conf
mv /tmp/default.conf /etc/nginx/http.d/default.conf
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf