FROM php:8.6-apache

# unzip lets Composer install packages from dist archives, libonig builds mbstring
RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install mbstring pdo_mysql \
    && a2enmod rewrite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY _apache/apache_default.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

# Dependencies first, so source edits don't invalidate this layer
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-progress --no-autoloader

COPY . .
RUN composer dump-autoload

EXPOSE 80
