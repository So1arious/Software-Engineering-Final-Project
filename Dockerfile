FROM php:8.2-apache

# Install mysqli extension so connect.php can talk to MySQL
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copy all project files into Apache's web folder
COPY . /var/www/html/

# Expose port 80
EXPOSE 80
