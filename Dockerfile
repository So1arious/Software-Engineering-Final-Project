FROM php:8.2-apache

RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli
RUN echo "DirectoryIndex shop.php" >> /etc/apache2/apache2.conf

COPY . /var/www/html/
EXPOSE 80
