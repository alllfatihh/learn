FROM php:8.2-apache

# Mengaktifkan mod_rewrite Apache
RUN a2enmod rewrite

# Install ekstensi mysqli dan pdo_mysql untuk koneksi database
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Mengatur working directory
WORKDIR /var/www/html

# Menyalin seluruh source code ke dalam container
COPY . /var/www/html/

# Mengatur hak akses folder agar bisa dibaca/tulis oleh Apache
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Ekspos port 80
EXPOSE 80
