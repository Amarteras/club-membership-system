#!/bin/bash
set -e

echo "🚀 Starting Laravel application with Docker..."

# Set environment variables for Laravel
export APP_ENV=${APP_ENV:-production}
export APP_DEBUG=${APP_DEBUG:-true}

# Determine the correct path for .env file
if [ -f "/var/www/html/.env" ]; then
    ENV_FILE="/var/www/html/.env"
elif [ -f ".env" ]; then
    ENV_FILE=".env"
else
    ENV_FILE=""
fi

# Load APP_KEY from .env file if not set as environment variable
if [ -z "$APP_KEY" ] && [ -n "$ENV_FILE" ]; then
    echo "🔑 Loading APP_KEY from $ENV_FILE..."
    APP_KEY_FROM_FILE=$(grep "^APP_KEY=" "$ENV_FILE" | cut -d'=' -f2- | sed 's/^["'"'"']//g' | sed 's/["'"'"']$//g')
    if [ -n "$APP_KEY_FROM_FILE" ]; then
        export APP_KEY="$APP_KEY_FROM_FILE"
    fi
fi

# If still no APP_KEY, generate one
if [ -z "$APP_KEY" ]; then
    echo "🔑 Generating new APP_KEY..."
    export APP_KEY="base64:$(openssl rand -base64 32)"
    if [ -n "$ENV_FILE" ]; then
        echo "APP_KEY=$APP_KEY" >> "$ENV_FILE"
    fi
fi

export DB_CONNECTION=${DB_CONNECTION:-sqlite}
export DB_DATABASE=${DB_DATABASE:-/var/www/html/database/database.sqlite}

echo "🔧 Environment: $APP_ENV"
echo "🔧 Debug: $APP_DEBUG"
echo "🔧 APP_KEY: ${APP_KEY:0:20}... (truncated for security)"
echo "🔧 Database: $DB_DATABASE"

# Create database file if it doesn't exist
echo "🗄️ Ensuring SQLite database exists..."
mkdir -p /var/www/html/database
touch /var/www/html/database/database.sqlite
chmod 664 /var/www/html/database/database.sqlite
chown www-data:www-data /var/www/html/database/database.sqlite

# Ensure storage permissions
echo "📁 Setting storage permissions..."
chown -R www-data:www-data /var/www/html/storage
chmod -R 775 /var/www/html/storage
chown -R www-data:www-data /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/bootstrap/cache

# Clear only config cache (safe to do before migrations)
echo "🧹 Clearing config cache..."
php artisan config:clear

# Run migrations FIRST to create tables including cache table
echo "🔄 Running migrations..."
php artisan migrate --force

# NOW we can safely clear all caches since tables exist
echo "🧹 Clearing all caches after migrations..."
php artisan cache:clear || echo "Cache clear failed, continuing..."
php artisan route:clear
php artisan view:clear

# Run seeders
echo "🌱 Running seeders..."
php artisan db:seed --force || echo "Seeding failed, continuing..."

# Cache configuration for production
echo "⚡ Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Laravel setup completed!"

# Test basic Laravel functionality
echo "🧪 Testing Laravel..."
php -r "echo 'Laravel version: ' . trim(shell_exec('php artisan --version')) . PHP_EOL;"

# Start Apache
exec apache2-foreground
