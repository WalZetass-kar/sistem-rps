#!/bin/bash
set -e

echo "=== Sistem RPS Deploy ==="

# Force overwrite .env with correct values
rm -f .env

cat > .env <<EOF
APP_NAME="${APP_NAME:-Sistem RPS}"
APP_ENV="${APP_ENV:-production}"
APP_KEY="${APP_KEY:-}"
APP_DEBUG="${APP_DEBUG:-false}"
APP_URL="${APP_URL:-http://localhost}"
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_SAME_SITE=lax
EOF

# Generate APP_KEY if empty
php artisan key:generate --force 2>/dev/null || true

# Clear and cache (skip route cache to avoid issues)
php artisan config:clear 2>/dev/null || true
php artisan route:clear 2>/dev/null || true
php artisan view:cache 2>/dev/null || true

# Storage link
php artisan storage:link 2>/dev/null || true

# Permissions
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# Test DB connection
echo "Testing database connection..."
php artisan tinker --execute="DB::connection()->getPdo(); echo 'DB Connected OK';" 2>&1 || echo "DB connection failed"

# Run migrations
php artisan migrate --force 2>/dev/null || true

# Seed
php artisan db:seed --force 2>/dev/null || true

# Create installed.lock
touch storage/installed.lock 2>/dev/null || true

# Disable maintenance mode
php artisan down 2>/dev/null || true
php artisan up 2>/dev/null || true

echo "Starting server on port ${PORT:-8000}..."
exec php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
