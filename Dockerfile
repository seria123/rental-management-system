FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts --ignore-platform-reqs

FROM node:22-alpine AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY resources ./resources
COPY public ./public
COPY app ./app
COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

FROM php:8.4-fpm-alpine AS app
WORKDIR /var/www/html
RUN apk add --no-cache nginx supervisor bash gettext libpng-dev libjpeg-turbo-dev freetype-dev oniguruma-dev libxml2-dev curl-dev icu-dev zip libzip-dev ca-certificates \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install pdo_mysql mbstring xml curl zip bcmath gd intl opcache pcntl
COPY composer.json composer.lock ./
COPY --from=vendor /app/vendor ./vendor
COPY . .
COPY --from=frontend /app/public/build ./public/build
RUN php artisan package:discover --ansi || true
RUN chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R 775 storage bootstrap/cache
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/start.sh /start.sh
RUN chmod +x /start.sh
ENV DB_CONNECTION=mysql \
    LOG_CHANNEL=stderr \
    LOG_STACK=stderr \
    LOG_LEVEL=debug
EXPOSE 80
CMD ["/start.sh"]