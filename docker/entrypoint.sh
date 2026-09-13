#!/bin/sh
# =======================================================
# DeckLab - Docker Entrypoint Script
# Dijalankan setiap kali container start
# =======================================================
set -e

echo "============================================"
echo "  DeckLab - Starting Application"
echo "============================================"

# Tunggu MySQL siap
echo "[1/8] Waiting for MySQL..."
until php -r "new PDO('mysql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD'));" 2>/dev/null; do
    sleep 2
    echo "       MySQL not ready yet, retrying..."
done
echo "       MySQL is ready!"

# Generate APP_KEY jika belum ada
echo "[2/8] Checking APP_KEY..."
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "" ]; then
    echo "       Generating APP_KEY..."
    php artisan key:generate --force
else
    echo "       APP_KEY is set."
fi

# Clear & cache config
echo "[3/8] Caching configuration and publishing assets..."
php artisan filament:assets --quiet || true
php artisan vendor:publish --force --tag=livewire:assets --quiet || true
php artisan config:cache
php artisan route:cache
php artisan view:cache
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 777 /var/www/html/storage /var/www/html/bootstrap/cache

# Jalankan migrasi database
echo "[4/8] Running database migrations..."
php artisan migrate --force

# Jalankan seeder (hanya jika tabel users kosong)
echo "[5/8] Running database seeders..."
php artisan db:seed --force --class=AdminSeeder 2>/dev/null || true

# Link storage
echo "[6/8] Creating storage symlink..."
php artisan storage:link --force 2>/dev/null || true

# Set permission
echo "[7/8] Setting permissions..."
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Start supervisor (nginx + php-fpm + queue worker)
echo "[8/8] Starting services via Supervisor..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
