#!/bin/sh
set -e

# Install Composer dependencies if vendor/ is missing
if [ ! -f "vendor/autoload.php" ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction --prefer-dist
fi

# Create .env from .env.example if it doesn't exist
if [ ! -f ".env" ] && [ -f ".env.example" ]; then
    echo "Creating .env file..."
    cp .env.example .env
fi

# Generate APP_KEY if it is missing or empty
if ! grep -q "^APP_KEY=base64:" .env; then
    echo "Generating application key..."
    php artisan key:generate --force
fi
php artisan config:clear

# Fix storage and cache permissions
chmod -R 775 storage bootstrap/cache

# Wait for MySQL and run migrations
echo "Waiting for database and running migrations..."
retries=15
until php artisan migrate --force; do
    retries=$((retries - 1))
    if [ "$retries" -le 0 ]; then
        echo "Database migration failed after multiple attempts."
        exit 1
    fi
    echo "Database not ready yet, retrying in 3 seconds..."
    sleep 3
done

# Start PHP-FPM
exec "$@"