FROM php:8.2-apache

# Install ekstensi MySQL untuk PHP Native
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Salin semua file project ke direktori web server Apache
COPY . /var/www/html/

# Buka port 80
EXPOSE 80

# Jalankan Apache
CMD ["apache2-foreground"]  