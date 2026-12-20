# 1) Build aset Vite (CSS & JS)
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

# 2) Image dasar: PHP 8.4 + web server FrankenPHP
FROM dunglas/frankenphp:1-php8.4-bookworm AS base
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && { echo 'upload_max_filesize=5M'; echo 'post_max_size=50M'; } > "$PHP_INI_DIR/conf.d/uploads.ini" \
    && install-php-extensions intl zip pdo_pgsql pdo_mysql
WORKDIR /app

# 3) Install dependency Composer (tanpa paket dev)
FROM base AS dependencies
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress \
    --no-scripts --optimize-autoloader --prefer-dist
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN rm -f public/hot public/fonts-manifest.dev.json \
    && mkdir -p storage/framework/cache storage/framework/sessions \
    storage/framework/views storage/app/public/posts/thumbnails \
    storage/app/public/posts/gallery bootstrap/cache \
    && ln -sfn /app/storage/app/public /app/public/storage \
    && composer dump-autoload --no-dev --classmap-authoritative

# 4) Image akhir yang dijalankan Vercel
FROM base AS runtime
COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile
RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy
ENV PORT=80 APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr
USER www-data
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
