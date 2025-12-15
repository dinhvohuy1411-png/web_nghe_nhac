FROM php:8.2-fpm

# Cài system dependencies CHUẨN cho intl + zip
RUN apt-get update && apt-get install -y \
    libicu-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-configure intl \
    && docker-php-ext-configure zip \
    && docker-php-ext-install intl zip pdo pdo_mysql \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Copy composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy source
COPY . .

# Cài package PHP
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Permission
RUN chown -R www-data:www-data /var/www

CMD ["php-fpm"]
