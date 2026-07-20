# ---- Shikha Singh Portfolio — Laravel on PHP 8.2 ----
FROM php:8.2-cli

# System deps + PHP extensions used by the app
RUN apt-get update && apt-get install -y \
        git unzip libzip-dev libpng-dev libonig-dev \
    && docker-php-ext-install pdo pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Install PHP dependencies first (better layer caching)
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-dev --no-scripts --prefer-dist

# Copy the application
COPY . .
RUN composer dump-autoload --optimize

# Ensure storage/cache are writable and use SQLite by default
RUN cp -n .env.example .env || true \
    && mkdir -p database \
    && touch database/database.sqlite \
    && chmod -R 777 storage bootstrap/cache

EXPOSE 8000

# Generate key, migrate + seed, then serve
CMD php artisan key:generate --force \
    && php artisan migrate --force --seed \
    && php artisan serve --host=0.0.0.0 --port=8000
