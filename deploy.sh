#!/bin/bash
# Railway post-deploy script
# This runs after each deploy

echo "Running post-deploy tasks..."

# Generate APP_KEY if not set
php artisan key:generate --force 2>/dev/null || true

# Run migrations
php artisan migrate --force

# Cache config
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create storage link
php artisan storage:link 2>/dev/null || true

# Set permissions
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

echo "Post-deploy completed!"
