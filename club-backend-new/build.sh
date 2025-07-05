#!/bin/bash

echo "🔧 Starting build process..."

# Install PHP and required extensions
echo "📦 Installing PHP and Composer..."
apt-get update -qq
apt-get install -y php8.3 php8.3-cli php8.3-common php8.3-sqlite3 php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip
curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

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
