# Menggunakan versi PHP 8.2 FPM yang stabil
FROM php:8.2-fpm

# Menginstal dependensi sistem (alat bantu) yang dibutuhkan
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Menginstal ekstensi PHP yang diwajibkan oleh Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Mengambil Composer dari image resminya
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Menetapkan folder kerja default di dalam container
WORKDIR /var/www/html