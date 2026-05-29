FROM php:8.2-fpm

RUN apt-get update && apt-get install -y nginx

RUN docker-php-ext-install pdo_mysql mbstring

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN chown -R www-data:www-data /var/www/html/storage

RUN composer install --no-interaction --optimize-autoloader --no-dev

RUN php artisan config:cache && php artisan route:cache

CMD ["sh", "-c", "php artisan migrate --force && php -S 0.0.0.0:10000 -t public"]
