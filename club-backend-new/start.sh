#!/bin/bash

echo "🚀 Starting Laravel application..."

# Create database file if it doesn't exist
echo "🗄️ Ensuring SQLite database exists..."
touch database/database.sqlite
chmod 644 database/database.sqlite

# Wait for database to be ready
echo "⏳ Waiting for database connection..."
until php artisan tinker --execute="DB::connection()->getPdo();" 2>/dev/null; do
  echo "⏳ Database not ready, waiting 2 seconds..."
  sleep 2
done

echo "✅ Database connected!"

# Run migrations safely
echo "🔄 Running migrations..."
if php artisan migrate --force; then
    echo "✅ Migrations completed successfully"
else
    echo "⚠️ Migrations failed, continuing anyway..."
fi

# Run seeders safely
echo "🌱 Running seeders..."
if php artisan db:seed --force; then
    echo "✅ Seeding completed successfully"
else
    echo "⚠️ Seeding failed, continuing anyway..."
fi

# Start the server
echo "🎯 Starting Laravel server on 0.0.0.0:$PORT"
exec php artisan serve --host=0.0.0.0 --port=$PORT
