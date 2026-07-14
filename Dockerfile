# PHP 8.3 CLI image
FROM php:8.3-cli


RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    && rm -rf /var/lib/apt/lists/*


RUN docker-php-ext-install \
    zip \
    pdo_mysql \
    mbstring

    
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install Node.js 20 for Vite asset builds
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# Application directory
WORKDIR /app

# Laravel development server
EXPOSE 8000