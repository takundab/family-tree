# ─── Base: shared PHP + Node setup ───────────────────────────────────────────
FROM php:8.3-fpm AS base

# Install system dependencies
RUN apt-get update && apt-get install -y \
    curl git unzip zip libzip-dev libpq-dev libpng-dev libonig-dev \
    && docker-php-ext-install pdo pdo_mysql zip opcache mbstring gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install latest Node via NodeSource
RUN curl -fsSL https://deb.nodesource.com/setup_current.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# ─── Development target ───────────────────────────────────────────────────────
FROM base AS development

# Copy and install PHP dependencies
COPY src/composer*.json ./
RUN composer install --no-scripts --no-autoloader

# Copy and install Node dependencies
COPY src/package*.json ./
RUN npm install

# Copy full source
COPY src/ .

RUN composer dump-autoload --optimize

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

CMD ["php-fpm"]

# ─── Production target ────────────────────────────────────────────────────────
FROM base AS production

COPY src/composer*.json ./
RUN composer install --no-dev --no-scripts --no-autoloader

COPY src/package*.json ./
RUN npm install

COPY src/ .

RUN composer dump-autoload --optimize --no-dev \
    && npm run build \
    && rm -rf node_modules

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

CMD ["php-fpm"]
