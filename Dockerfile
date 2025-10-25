FROM php:8.3-apache
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev \
 && docker-php-ext-install pdo_mysql zip
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN a2enmod rewrite
WORKDIR /var/www/html
