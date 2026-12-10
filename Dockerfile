# Stage 1: Generate Composer autoload files
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json ./
COPY src/ ./src/

RUN composer install --no-dev --no-interaction --no-progress --optimize-autoloader


# Stage 2: Production application
FROM php:8.3-apache AS runtime

# Install SQLite support and curl for health checks
RUN apt-get update && apt-get install -y --no-install-recommends \
    libsqlite3-dev \
    curl \
    && docker-php-ext-install pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# Configure Apache document root
RUN sed -ri 's!/var/www/html!/var/www/html/src!g' \
    /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

# Copy Composer autoload files
COPY --from=vendor /app/vendor/ ./vendor/

# Copy application source code
COPY src/ ./src/

# Prepare persistent database storage
RUN mkdir -p /var/www/html/storage \
    && chown -R www-data:www-data /var/www/html/storage \
    && chmod 775 /var/www/html/storage

ENV DB_PATH=/var/www/html/storage/tasks.sqlite

EXPOSE 80

# Docker health check
HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
    CMD curl --fail --silent http://localhost/health.php || exit 1

CMD ["apache2-foreground"]
