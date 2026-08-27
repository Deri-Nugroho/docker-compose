FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Enable PHP extensions
RUN docker-php-ext-enable pdo_mysql mysqli

# Set working directory
WORKDIR /var/www/html

# Copy PHP application files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html
