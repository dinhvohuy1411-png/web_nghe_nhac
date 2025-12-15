FROM php:8.2-fpm

# Cài thư viện hệ thống cần cho intl + zip
RUN apt-get update && apt-get install -y \
    libicu-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-install intl zip pdo pdo_mysql

# Copy Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy source code
COPY . .

# Cài dependency
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Phân quyền
RUN chown -R www-data:www-data /var/www

EXPOSE 9000
CMD ["php-fpm"]
