FROM php:8.4-fpm-bookworm AS base

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN install-php-extensions gd intl pdo_pgsql redis zip

WORKDIR /app

FROM base AS dependencies

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .

RUN mkdir -p \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative

FROM node:22-bookworm-slim AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY --from=dependencies /app/vendor ./vendor
COPY --from=dependencies /app/resources ./resources
COPY --from=dependencies /app/public ./public
COPY --from=dependencies /app/bootstrap ./bootstrap
COPY vite.config.js ./

RUN npm run build

FROM base AS runtime

COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --from=assets --chown=www-data:www-data /app/public/build /app/public/build
COPY --chown=www-data:www-data docker/production.ini /usr/local/etc/php/conf.d/local.ini

ENV PORT=8000

USER www-data

CMD ["php-fpm"]
