
FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions gd intl pdo_pgsql redis zip

WORKDIR /app

# Install Composer dependencies first
FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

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

# Build frontend assets with Filament available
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

# Final production image
FROM base AS runtime

COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build

COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile
COPY --chown=www-data:www-data docker/production.ini "$PHP_INI_DIR/conf.d/production-uploads.ini"

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    CACHE_STORE=redis \
    SESSION_DRIVER=database \
    SESSION_ENCRYPT=true \
    SESSION_SECURE_COOKIE=true \
    GALLERY_DISK=supabase \
    LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK=supabase \
    QUEUE_CONNECTION=sync

USER www-data

#CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
#CMD ["sh", "-c", "php artisan migrate --force --isolated && exec frankenphp run --config /etc/frankenphp/Caddyfile"]
CMD ["sh", "-c", "php artisan db:seed --class=DatabaseSeeder --force && exec frankenphp run --config /etc/frankenphp/Caddyfile"]
#CMD ["sh", "-c", "php artisan db:seed --class=DatabaseSeeder --force && exec frankenphp run --config /etc/frankenphp/Caddyfile"]
#CMD ["sh", "-c", "php artisan deploy:validate && php artisan migrate --force --isolated && php artisan db:seed --class=DatabaseSeeder --force && exec frankenphp run --config /etc/frankenphp/Caddyfile"]
