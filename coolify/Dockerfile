# syntax=docker/dockerfile:1
#
# Production image for a Laravel PHP application (Coolify-friendly).
# Build context: repository root. Default APP_PATH=. (app at repo root).
# This monorepo's demo lives under example-app/ — pass APP_PATH=example-app.
#
#   docker build -f coolify/Dockerfile -t laravel-php .
#   docker build -f coolify/Dockerfile --build-arg APP_PATH=example-app -t laravel-php .
#
# Runtime runs supervisord: nginx + php-fpm + queue + scheduler,
# with optional Reverb / Inertia SSR.
# Framework reference: https://laravel.com/php
# Coolify Laravel PHP guide: https://coolify.io/docs/applications/framework-examples/php/laravel

ARG PHP_VERSION=8.4
ARG NODE_VERSION=22
ARG COMPOSER_VERSION=2

# -----------------------------------------------------------------------------
# Frontend assets
# -----------------------------------------------------------------------------
FROM node:${NODE_VERSION}-bookworm AS assets

ARG APP_PATH=.
ARG BUILD_SSR=false
ARG VITE_REVERB_APP_KEY=
ARG VITE_REVERB_HOST=
ARG VITE_REVERB_PORT=443
ARG VITE_REVERB_SCHEME=https

WORKDIR /src
COPY ${APP_PATH}/package.json ${APP_PATH}/package-lock.json ./
RUN npm ci

COPY ${APP_PATH}/ ./

ENV VITE_REVERB_APP_KEY=$VITE_REVERB_APP_KEY \
    VITE_REVERB_HOST=$VITE_REVERB_HOST \
    VITE_REVERB_PORT=$VITE_REVERB_PORT \
    VITE_REVERB_SCHEME=$VITE_REVERB_SCHEME

RUN if [ "$BUILD_SSR" = "true" ]; then npm run build:ssr; else npm run build; fi \
    && mkdir -p bootstrap/ssr

# -----------------------------------------------------------------------------
# Composer dependencies
# -----------------------------------------------------------------------------
FROM composer:${COMPOSER_VERSION} AS vendor

ARG APP_PATH=.

WORKDIR /src
COPY ${APP_PATH}/composer.json ${APP_PATH}/composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

COPY ${APP_PATH}/ ./
RUN composer dump-autoload --optimize --no-dev --no-interaction

# -----------------------------------------------------------------------------
# Runtime (nginx + php-fpm + supervisord + node for SSR)
# -----------------------------------------------------------------------------
FROM php:${PHP_VERSION}-fpm-bookworm AS runtime

ARG NODE_VERSION=22

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        ca-certificates \
        curl \
        git \
        gnupg \
        libicu-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libpng-dev \
        libpq-dev \
        libzip-dev \
        nginx \
        supervisor \
        tini \
        unzip \
        zip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        bcmath \
        exif \
        gd \
        intl \
        opcache \
        pcntl \
        pdo_mysql \
        pdo_pgsql \
        zip \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && curl -fsSL https://deb.nodesource.com/setup_${NODE_VERSION}.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && rm -rf /var/lib/apt/lists/*

COPY coolify/nginx/default.conf /etc/nginx/sites-available/default
COPY coolify/nginx/nginx.conf /etc/nginx/nginx.conf
RUN rm -f /etc/nginx/sites-enabled/default \
    && ln -s /etc/nginx/sites-available/default /etc/nginx/sites-enabled/default

COPY coolify/php/php.ini /usr/local/etc/php/conf.d/99-laravel.ini
COPY coolify/php/www.conf /usr/local/etc/php-fpm.d/zz-laravel.conf

WORKDIR /var/www/html

COPY --from=vendor /src /var/www/html
COPY --from=assets /src/public/build /var/www/html/public/build
COPY --from=assets /src/bootstrap/ssr /var/www/html/bootstrap/ssr

COPY coolify/supervisor/supervisord.conf /etc/supervisor/supervisord.conf
COPY coolify/supervisor/conf.d/ /etc/supervisor/conf.d/
COPY coolify/supervisor/optional/ /opt/coolify/supervisor/optional/
COPY coolify/scripts/start.sh /usr/local/bin/start-laravel-php

RUN chmod +x /usr/local/bin/start-laravel-php \
    && mkdir -p \
        storage/app/public \
        storage/app/private \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
        /var/log/supervisor \
        /var/log/nginx \
        /run/php \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    RUN_MIGRATIONS=true \
    ENABLE_QUEUE=true \
    ENABLE_SCHEDULER=true \
    ENABLE_REVERB=false \
    INERTIA_SSR=false \
    BUILD_SSR=false \
    SERVER_PORT=8000 \
    REVERB_SERVER_HOST=0.0.0.0 \
    REVERB_SERVER_PORT=8080

EXPOSE 8000 8080

HEALTHCHECK --interval=30s --timeout=5s --start-period=45s --retries=3 \
    CMD curl -fsS "http://127.0.0.1:${SERVER_PORT:-8000}/up" || exit 1

ENTRYPOINT ["/usr/bin/tini", "--"]
CMD ["start-laravel-php"]
