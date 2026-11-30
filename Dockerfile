# 1. Gunakan image Apache untuk production di Render
FROM php:8.5-apache

# 2. Install dependensi sistem & ekstensi PHP (termasuk pendukung S3/R2 & image)
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    unzip \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    libpng-dev \
    libjpeg-dev \
    libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        xml \
        simplexml \
        dom \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
    && rm -rf /var/lib/apt/lists/*

# 3. Copy konfigurasi php.ini custom ke container
COPY php.ini /usr/local/etc/php/conf.d/custom-php.ini

# 4. Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Set working directory ke root project Laravel
WORKDIR /var/www/html

# 6. Copy seluruh kode project
COPY . .

# 7. Install dependensi Laravel (termasuk league/flysystem-aws-s3-v3 untuk R2)
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# 8. Pastikan direktori storage & cache ada dan permission milik www-data
RUN mkdir -p /var/www/html/storage/framework/{sessions,views,cache} \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R ug+rwx /var/www/html/storage /var/www/html/bootstrap/cache

# 9. Konfigurasi Apache: arahkan DocumentRoot ke folder /public dan aktifkan AllowOverride .htaccess
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && a2enmod rewrite

# 10. Render menggunakan port 8080 secara default
RUN sed -i 's/Listen 80/Listen 8080/g' /etc/apache2/ports.conf \
    && sed -i 's/:80/:8080/g' /etc/apache2/sites-available/000-default.conf

EXPOSE 8080

CMD ["apache2-foreground"]