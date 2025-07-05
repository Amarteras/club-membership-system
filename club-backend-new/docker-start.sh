#!/bin/bash
set -e

echo "🚀 Starting Laravel application with Docker..."

# Create database file if it doesn't exist
echo "🗄️ Ensuring SQLite database exists..."
touch /var/www/html/database/database.sqlite
chmod 664 /var/www/html/database/database.sqlite
chown www-data:www-data /var/www/html/database/database.sqlite

# Run migrations
echo "🔄 Running migrations..."
php artisan migrate --force

# Run seeders
echo "🌱 Running seeders..."
php artisan db:seed --force

# Cache configuration
echo "⚡ Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Laravel setup completed!"

# Start Apache
exec apache2-foreground
