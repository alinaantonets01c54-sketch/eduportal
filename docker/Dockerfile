# syntax=docker/dockerfile:1
# EduPortal: образи для продакшн-запуску. Базові образи multi-arch (amd64 і arm64/Ampere A1).

# ---- 1. PHP-залежності ----
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --no-dev --optimize --no-scripts

# ---- 2. Збірка фронтенду (Vite + Tailwind) ----
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY --from=vendor /app /app
RUN npm run build

# ---- 3. Застосунок: PHP-FPM 8.3 ----
FROM ubuntu:24.04 AS app
ENV DEBIAN_FRONTEND=noninteractive
RUN apt-get update \
 && apt-get install -y --no-install-recommends ca-certificates \
      php8.3-fpm php8.3-cli php8.3-mysql php8.3-sqlite3 php8.3-mbstring php8.3-xml \
      php8.3-curl php8.3-zip php8.3-gd php8.3-intl php8.3-opcache \
 && rm -rf /var/lib/apt/lists/* \
 && mkdir -p /run/php
COPY docker/app/php.ini /etc/php/8.3/fpm/conf.d/99-eduportal.ini
COPY docker/app/php.ini /etc/php/8.3/cli/conf.d/99-eduportal.ini
COPY docker/app/www.conf /etc/php/8.3/fpm/pool.d/www.conf
RUN sed -i 's|^error_log = .*|error_log = /proc/self/fd/2|' /etc/php/8.3/fpm/php-fpm.conf

WORKDIR /var/www/html
COPY --from=vendor /app ./
COPY --from=assets /app/public/build ./public/build
COPY docker/app/entrypoint.sh /usr/local/bin/eduportal-entrypoint
RUN chmod +x /usr/local/bin/eduportal-entrypoint \
 && rm -f bootstrap/cache/*.php \
 && rm -f public/storage && ln -s /var/www/html/storage/app/public public/storage \
 && chown -R www-data:www-data storage bootstrap/cache
EXPOSE 9000
ENTRYPOINT ["eduportal-entrypoint"]
CMD ["php-fpm8.3", "-F"]

# ---- 4. Вебсервер nginx зі статикою ----
FROM nginx:1.27-alpine AS web
RUN rm -f /etc/nginx/conf.d/default.conf
COPY --from=assets /app/public /var/www/html/public
RUN rm -f /var/www/html/public/storage && ln -s /var/www/html/storage/app/public /var/www/html/public/storage
COPY docker/nginx/app.inc docker/nginx/http.conf docker/nginx/https.conf /etc/nginx/eduportal/
COPY docker/nginx/40-eduportal.sh /docker-entrypoint.d/40-eduportal.sh
RUN chmod +x /docker-entrypoint.d/40-eduportal.sh
