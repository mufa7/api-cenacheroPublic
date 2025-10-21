FROM php:8.1-fpm

RUN apt-get update && apt-get install -y \
    libicu-dev \
    libzip-dev \
    unzip \
    git \
    curl \
    zip \
    && docker-php-ext-install intl pdo pdo_mysql zip

# Instala Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copia el php.ini personalizado dentro del contenedor
COPY ./docker/php/php.ini /usr/local/etc/php/conf.d/99-upload.ini

WORKDIR /var/www/html

# Instala el bundle CORS antes de compilar dependencias
RUN composer require nelmio/cors-bundle \
    && composer install --no-dev --optimize-autoloader \
    && composer dump-env prod
