# Menggunakan image PHP dengan Apache
FROM php:8.0-apache

# Install ekstensi mysqli agar bisa konek ke MySQL
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copy source code ke dalam container
COPY ../src /var/www/html/