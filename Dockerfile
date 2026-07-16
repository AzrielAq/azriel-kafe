# Multi-stage Dockerfile untuk platform yang support Docker
# (Koyeb, Fly.io, Adaptable.io, GCP Cloud Run, dll)
# Build: docker build -t jakbar-kafe .
# Run:   docker run -p 8000:8000 jakbar-kafe

FROM php:8.2-cli-alpine AS base

# Install system deps + extensions Laravel butuh
RUN apk add --no-cache \
        bash \
        git \
        curl \
        libpng-dev \
        libzip-dev \
        zip \
        unzip \
        sqlite \
        sqlite-dev \
        oniguruma-dev \
        icu-dev \
    && docker-php-ext-install -j$(nproc) \
        bcmath \
        gd \
        intl \
        mbstring \
        pdo \
        pdo_sqlite \
        zip \
        opcache \
    && rm -rf /tmp/* /var/cache/apk/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy & install dependencies (cache friendly)
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Copy source
COPY . .

# Setup Laravel
RUN cp -n .env.example .env || true \
    && php artisan key:generate --force || true \
    && php artisan storage:link || true \
    && touch database/database.sqlite

EXPOSE 8000

# Auto-migrate + seed saat startup, lalu serve
CMD ["sh", "-c", "php artisan migrate:fresh --seed --force && php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}"]
