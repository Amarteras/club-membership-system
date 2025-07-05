#!/bin/bash

echo "🔧 Starting build process..."

# Install dependencies
echo "📦 Installing Composer dependencies..."
composer install --optimize-autoloader --no-dev

# Create database file if it doesn't exist
echo "🗄️ Setting up SQLite database..."
touch database/database.sqlite

# Set proper permissions
echo "🔒 Setting permissions..."
chmod -R 755 storage bootstrap/cache
chmod 644 database/database.sqlite

# Cache configuration for production
echo "⚡ Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Build completed successfully!"
