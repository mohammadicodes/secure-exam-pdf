FROM php:8.4-cli-bookworm

RUN apt-get update && apt-get install -y --no-install-recommends chromium nodejs npm libzip-dev unzip git fonts-dejavu fonts-noto-core fonts-noto-extra && docker-php-ext-install pdo_sqlite && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY composer.json composer.lock* ./
RUN composer install --no-interaction --prefer-dist --no-scripts
COPY . .
RUN composer dump-autoload --optimize && mkdir -p storage/app/private storage/app/tmp storage/framework/cache storage/framework/sessions storage/framework/views storage/logs database && touch database/database.sqlite && chown -R www-data:www-data storage database bootstrap/cache
ENV CHROME_PATH=/usr/bin/chromium NODE_PATH=/usr/bin/node NPM_PATH=/usr/bin/npm
EXPOSE 8000
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
