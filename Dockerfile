# ---------------------------------------------------------------
# UniChat App - production image
# Stage 1: build frontend assets (Tailwind CSS + Vite)
# Stage 2: install PHP dependencies with Composer
# Stage 3: PHP 8.4 + Apache runtime serving /public
# ---------------------------------------------------------------

# --- Stage 1: frontend assets ---
FROM node:22-slim AS assets
WORKDIR /app
COPY package.json package-lock.json* ./
RUN npm ci || (rm -f package-lock.json && npm install --no-audit --no-fund)
COPY . .
RUN npm run build

# --- Stage 2: PHP dependencies ---
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

# --- Stage 3: runtime ---
FROM php:8.4-apache

# System libraries and PHP extensions required by Laravel and MySQL
RUN apt-get update && apt-get install -y --no-install-recommends \
        libzip-dev unzip default-mysql-client \
    && docker-php-ext-install pdo_mysql zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Serve Laravel's public folder
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY --from=vendor /app /var/www/html
COPY --from=assets /app/public/build /var/www/html/public/build

# Laravel needs write access to storage and cache
RUN chown -R www-data:www-data storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80
ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
