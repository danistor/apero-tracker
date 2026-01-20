FROM php:8.3-fpm

# 1. Install System Deps & Node (This layer stays cached)
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev libzip-dev libpq-dev \
    zip unzip default-mysql-client postgresql-client gnupg \
    && curl -fsSL https://deb.nodesource.com/setup_24.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql pdo_pgsql pgsql mbstring exif pcntl bcmath gd zip
RUN pecl install redis && docker-php-ext-enable redis

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

# --- CACHE OPTIMIZATION START ---
# 2. Copy ONLY dependency files first
# If package.json is missing, THIS line will fail clearly
COPY package.json package-lock.json* ./ 
# 3. Install Node modules (Cached unless package.json changes)
RUN npm install

# 4. Copy ONLY Composer files
COPY composer.json composer.lock ./
# 5. Install PHP modules (Cached unless composer.json changes)
RUN composer install --no-dev --no-interaction --no-progress --optimize-autoloader --no-scripts
# --- CACHE OPTIMIZATION END ---

# 6. NOW copy the rest of the app code
COPY . .

# 7. Build Assets (Must run after COPY . . because it needs your CSS/JS)
RUN npm run build

# 8. Final Setup
RUN php artisan vendor:publish --tag=statamic-cp --force
RUN composer run-script post-autoload-dump

# Fix permissions including users folder
RUN chown -R www-data:www-data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache \
    /var/www/html/public/build \
    /var/www/html/public/vendor \
    /var/www/html/users \
    && chmod -R 775 \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache \
    /var/www/html/public/build \
    /var/www/html/public/vendor \
    /var/www/html/users

# Startup Script (Kept exactly as before)
RUN echo '#!/bin/bash\n\
    set -e\n\
    echo "🚀 Starting..."\n\
    if [ -n "$DB_HOST" ] && [ "$DB_CONNECTION" != "sqlite" ]; then\n\
    echo "⏳ Waiting for DB..."\n\
    sleep 5\n\
    fi\n\
    if [ ! -f .env ]; then\n\
    echo "📄 Creating .env file from example..."\n\
    cp .env.example .env\n\
    fi\n\
    if [ -z "$APP_KEY" ] || [[ ! "$APP_KEY" =~ ^base64: ]]; then\n\
    echo "🔑 Generating Laravel APP_KEY..."\n\
    php artisan key:generate --force\n\
    fi\n\
    php artisan migrate --force\n\
    echo "👤 Ensuring Superuser..."\n\
    php artisan statamic:make:user --name="Super Admin" --email="admin@apero-tracker.com" --password="Admin123!" --super || true\n\
    php artisan statamic:graphql:dump || true\n\
    php artisan config:clear || true\n\
    php artisan view:cache || true\n\
    php artisan statamic:stache:clear || true\n\
    php artisan statamic:stache:warm || true\n\
    echo "🌐 Starting server..."\n\
    exec php artisan serve --host=0.0.0.0 --port=${PORT:-8080}\n\
    ' > /var/www/html/start.sh && chmod +x /var/www/html/start.sh

EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=10s --start-period=40s --retries=3 CMD curl -f http://localhost:${PORT:-8080}/api/health || exit 1
CMD ["/var/www/html/start.sh"]