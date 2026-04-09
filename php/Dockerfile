FROM php:8.4-fpm

# Install dependencies sistem (dibutuhkan Laravel)
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev zip unzip

# Bersihkan cache agar image ringan
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install extensions PHP (untuk MySQL dll)
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Tentukan lokasi kerja di dalam container
WORKDIR /var/www/html