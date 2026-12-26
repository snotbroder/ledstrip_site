FROM php:8.6-apache
# mbstring is not included in the 8.6 image, and it needs libonig-dev to be installed
RUN apt-get update && apt-get install -y libonig-dev
RUN docker-php-ext-install pdo pdo_mysql mbstring
RUN a2enmod rewrite 