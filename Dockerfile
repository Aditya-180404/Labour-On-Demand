FROM php:8.4-apache

# Install system dependencies and PHP extensions required by the app & Composer packages
RUN apt-get update && apt-get install -y --no-install-recommends \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libwebp-dev \
        libonig-dev \
        unzip \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mysqli \
        zip \
        gd \
        mbstring \
        exif \
        opcache \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache modules used in .htaccess
RUN a2enmod rewrite headers expires deflate

# Ensure .htaccess overrides are allowed
RUN printf '<Directory /var/www/html>\n    AllowOverride All\n    Require all granted\n</Directory>\n' \
    > /etc/apache2/conf-available/lod-htaccess.conf \
    && a2enconf lod-htaccess

# PHP upload & execution settings matching .user.ini / .htaccess
RUN printf 'upload_max_filesize = 20M\npost_max_size = 150M\nmax_file_uploads = 30\nmax_input_time = 300\nmax_execution_time = 300\n' \
    > /usr/local/etc/php/conf.d/lod-uploads.ini

WORKDIR /var/www/html

COPY . /var/www/html

# Ensure runtime-writable directories exist and are owned by Apache's user
RUN mkdir -p /var/www/html/uploads /var/www/html/cron \
    && chown -R www-data:www-data /var/www/html/uploads /var/www/html/cron

EXPOSE 80
