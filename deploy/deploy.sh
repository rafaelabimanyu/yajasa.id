#!/usr/bin/env bash
# Skrip deploy standar server produksi YaJasa (yajasa.id)
# Jalankan sebagai user deploy yang memiliki akses php, composer, npm, dan storage.
# JANGAN jalankan DemoDataSeeder di produksi.

set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/yajasa.id}"
cd "${APP_DIR}"

echo "[1/7] Mengaktifkan mode pemeliharaan..."
php artisan down --retry=60

echo "[2/7] Mengambil kode terbaru dari origin main..."
git pull --ff-only origin main

echo "[3/7] Instal dependensi produksi (Composer & NPM)..."
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
npm ci --ignore-scripts
npm run build

echo "[4/7] Menjalankan migrasi database..."
php artisan migrate --force

echo "[5/7] Seeder awal idempoten (tanpa DemoDataSeeder)..."
php artisan db:seed --class=CategorySeeder --force
php artisan db:seed --class=ServiceAreaSeeder --force
php artisan db:seed --class=AdminUserSeeder --force

echo "[6/7] Menyegarkan cache konfigurasi, rute, view, dan event..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan queue:restart

echo "[7/7] Menjamin hak akses storage dan mengaktifkan aplikasi..."
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache
php artisan up

echo "Deploy YaJasa selesai. Jalankan verifikasi schedule:list dan HTTP smoke check."
