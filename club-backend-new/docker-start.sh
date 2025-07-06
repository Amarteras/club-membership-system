#!/bin/bash
set -e

echo "🚀 Starting Laravel application with Docker..."

# Set environment variables for Laravel
export APP_ENV=${APP_ENV:-production}
export APP_DEBUG=${APP_DEBUG:-true}
export APP_KEY=${APP_KEY:-}
export DB_CONNECTION=${DB_CONNECTION:-sqlite}
export DB_DATABASE=${DB_DATABASE:-/var/www/html/database/database.sqlite}

echo "🔧 Environment: $APP_ENV"
echo "🔧 Debug: $APP_DEBUG"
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

# Clear all caches first
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Run migrations
echo "🔄 Running migrations..."
php artisan migrate --force

# Run seeders
echo "🌱 Running seeders..."
php artisan db:seed --force || echo "Seeding failed, continuing..."

# Cache configuration
echo "⚡ Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Laravel setup completed!"

# Test basic PHP functionality
echo "🧪 Testing basic route..."
php artisan tinker --execute="echo 'Laravel loaded: ' . app()->version();"

# Start Apache
exec apache2-foreground
