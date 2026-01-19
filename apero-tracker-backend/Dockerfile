# Production Dockerfile for Apéro Tracker Backend
# Optimized for Railway, Render, and other cloud platforms

FROM php:8.3-fpm

# 1. Install system dependencies AND Node.js (Required for Vite/Assets)
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libpq-dev \
    zip \
    unzip \
    default-mysql-client \
    postgresql-client \
    gnupg \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# 2. Install PHP extensions
RUN docker-php-ext-install \
    pdo_mysql \
    pdo_pgsql \
    pgsql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip

# 3. Install Redis extension
RUN pecl install redis && docker-php-ext-enable redis

# 4. Get Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Set working directory
WORKDIR /var/www/html

# 6. Copy application code
COPY . .

# 7. Build Frontend Assets (Vite)
# This creates public/build/manifest.json (Fixes the 500 error on web routes)
RUN npm install
RUN npm run build

# 8. Install PHP dependencies
# Moved after COPY to ensure we have all files needed
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --optimize-autoloader \
    --no-scripts

# 9. Publish Statamic Control Panel Assets
# This copies CP CSS/JS to public/vendor (Fixes the /cp 500 error)
RUN php artisan vendor:publish --tag=statamic-cp --force

# 10. Run composer scripts (post-install hooks)
RUN composer run-script post-autoload-dump

# 11. Ensure required directories exist
RUN mkdir -p \
    /var/www/html/storage/logs \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/bootstrap/cache \
    /var/www/html/public/build \
    /var/www/html/public/vendor \
    /var/www/html/users

# 12. Set permissions
# Added public/build and public/vendor so the server can read generated assets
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

# 12. Create startup script
RUN echo '#!/bin/bash\n\
    set -e\n\
    \n\
    echo "🚀 Starting Apéro Tracker Backend..."\n\
    \n\
    # Wait for database (if using external DB)\n\
    if [ -n "$DB_HOST" ] && [ "$DB_CONNECTION" != "sqlite" ]; then\n\
    echo "⏳ Waiting for database ($DB_CONNECTION)..."\n\
    \n\
    # Different connection test based on DB type\n\
    if [ "$DB_CONNECTION" = "pgsql" ]; then\n\
    for i in {1..30}; do\n\
    if PGPASSWORD="$DB_PASSWORD" psql -h "$DB_HOST" -p "${DB_PORT:-5432}" -U "$DB_USERNAME" -d "$DB_DATABASE" -c "SELECT 1" > /dev/null 2>&1; then\n\
    echo "✅ PostgreSQL database ready!"\n\
    break\n\
    fi\n\
    echo "Waiting for PostgreSQL... attempt $i/30"\n\
    sleep 2\n\
    done\n\
    else\n\
    for i in {1..30}; do\n\
    if mysql -h"$DB_HOST" -P"${DB_PORT:-3306}" -u"$DB_USERNAME" -p"$DB_PASSWORD" -e "SELECT 1" > /dev/null 2>&1; then\n\
    echo "✅ MySQL database ready!"\n\
    break\n\
    fi\n\
    echo "Waiting for MySQL... attempt $i/30"\n\
    sleep 2\n\
    done\n\
    fi\n\
    fi\n\
    \n\
    # Generate app key if not set\n\
    if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:" ]; then\n\
    echo "🔑 Generating application key..."\n\
    php artisan key:generate --force --show > /dev/null 2>&1 || true\n\
    echo "✅ APP_KEY generated"\n\
    fi\n\
    \n\
    # Run migrations\n\
    echo "📊 Running database migrations..."\n\
    php artisan migrate --force\n\
    \n\
    # Seed database (only if empty)\n\
    ENTRY_COUNT=$(php artisan tinker --execute="echo \\Statamic\\Facades\\Entry::whereCollection('\''apero_suggestions'\'')->count();" 2>/dev/null || echo "0")\n\
    if [ "$ENTRY_COUNT" = "0" ]; then\n\
    echo "🌱 Seeding database..."\n\
    php artisan db:seed --class=AperoSeeder --force\n\
    else\n\
    echo "✅ Database already seeded (found $ENTRY_COUNT entries)"\n\
    fi\n\
    \n\
    # Cache configuration for performance\n\
    echo "⚡ Optimizing application..."\n\
    if php artisan config:cache 2>/dev/null; then\n\
    echo "✅ Config cached"\n\
    else\n\
    echo "⚠️  Config cache failed, clearing and continuing..."\n\
    php artisan config:clear || true\n\
    fi\n\
    \n\
    # Skip route:cache to avoid silent failures\n\
    # php artisan route:cache\n\
    \n\
    php artisan view:cache || true\n\
    php artisan optimize || true\n\
    \n\
    # Clear and warm Statamic stache\n\
    echo "🗂️  Warming Statamic cache..."\n\
    php artisan statamic:stache:clear || true\n\
    php artisan statamic:stache:warm || true\n\
    \n\
    echo "✅ Application ready!"\n\
    echo "🌐 Starting server on port ${PORT:-8080}..."\n\
    \n\
    # Start PHP server\n\
    exec php artisan serve --host=0.0.0.0 --port=${PORT:-8080}\n\
    ' > /var/www/html/start.sh && chmod +x /var/www/html/start.sh

# Expose port
EXPOSE 8080

# Health check
HEALTHCHECK --interval=30s --timeout=10s --start-period=40s --retries=3 \
    CMD curl -f http://localhost:${PORT:-8080}/api/health || exit 1

# Start application
CMD ["/var/www/html/start.sh"]