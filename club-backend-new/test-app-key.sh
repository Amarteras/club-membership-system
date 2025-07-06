#!/bin/bash

echo "🧪 Testing APP_KEY loading logic..."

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
    echo "🔑 Would generate new APP_KEY..."
    export APP_KEY="base64:$(openssl rand -base64 32)"
fi

echo "✅ APP_KEY loaded: ${APP_KEY:0:20}... (truncated for security)"

# Test that Laravel can see the APP_KEY
echo "🧪 Testing Laravel config..."
php artisan config:show app.key || echo "Config command failed, but this is expected locally"
