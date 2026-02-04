#!/bin/bash
# Run this on deploy: migrations, seed (idempotent), and Laravel cache.
# Make executable: chmod +x railway/init-app.sh

set -e

echo "Running migrations..."
php artisan migrate --force

echo "Seeding database (if needed)..."
php artisan db:seed --force

echo "Clearing and rebuilding cache..."
php artisan optimize:clear
php artisan config:cache
php artisan event:cache
php artisan route:cache
php artisan view:cache

echo "Done."
