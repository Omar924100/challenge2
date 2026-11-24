FROM php:8.1-apache
RUN docker-php-ext-install mysqli pdo_mysql
COPY src/ /var/www/html/
COPY bot/bot.php /bot/bot.php
RUN chown -R www-data:www-data /var/www/html/collect
