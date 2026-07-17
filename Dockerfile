# PHP-FPM application container for Northgate Dental.
# The project directory is bind-mounted in docker-compose.yml, so this image
# only needs PHP + the extensions Laravel and MySQL require, plus Composer.
FROM php:8.4-fpm

# System packages needed to build the PHP extensions and run Composer.
RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libzip-dev \
        libicu-dev \
    && docker-php-ext-install pdo_mysql bcmath zip intl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Composer, copied from the official image.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Run PHP-FPM as the host-friendly www-data user (default), listening on 9000.
EXPOSE 9000
CMD ["php-fpm"]
