# Multi-stage Dockerfile untuk KKNHub Laravel Production di Render.com & PostgreSQL
FROM php:8.5-fpm-alpine AS base

# Install system dependencies & PostgreSQL development libraries
# Catatan PHP 8.5: OPcache kini wajib dan sudah ter-compile di dalam PHP,
# tidak lagi menghasilkan modules/opcache.so. Menyertakannya di
# docker-php-ext-install membuat build gagal ("cp: can't stat 'modules/*'",
# Makefile:89 install-modules). Pengaturan tetap jalan lewat docker/opcache.ini.
RUN apk add --no-cache \
    nginx \
    curl \
    libpq-dev \
    libpng-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    oniguruma-dev \
    supervisor \
    icu-dev \
    && docker-php-ext-configure intl \
    && docker-php-ext-install \
        pdo \
        pdo_pgsql \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Salin konfigurasi dependensi composer untuk memanfaatkan Docker layer cache
COPY composer.json composer.lock ./

# Install dependensi PHP tanpa dev dependencies
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# Salin seluruh kode proyek
COPY . /var/www/html

# Generate optimized authoritative classmap
RUN composer dump-autoload --optimize --no-dev --classmap-authoritative

# Konfigurasi OPcache produksi
COPY docker/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

# Konfigurasi batas upload PHP
RUN echo "upload_max_filesize = 15M" > /usr/local/etc/php/conf.d/uploads.ini \
    && echo "post_max_size = 20M" >> /usr/local/etc/php/conf.d/uploads.ini \
    && echo "memory_limit = 256M" >> /usr/local/etc/php/conf.d/uploads.ini

# Konfigurasi Nginx & Supervisor
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Skrip Entrypoint
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Atur kepemilikan folder storage & bootstrap cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80 10000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
