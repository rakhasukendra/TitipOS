#!/usr/bin/env bash
set -euo pipefail

# Platform (Render, Railway, dsb.) memberi port lewat env PORT.
PORT="${PORT:-8080}"
sed -ri "s/^Listen [0-9]+$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:8080>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Manifest paket dibuat saat runtime karena build image belum punya .env
php artisan package:discover --ansi

# Migrasi otomatis setiap deploy; aman dijalankan berulang.
php artisan migrate --force

# Seeding hanya saat database masih kosong, agar restart tidak menduplikasi data.
php artisan app:seed-if-empty

# Cache konfigurasi, route, dan view untuk produksi
php artisan optimize

# File cache dibuat sebagai root; kembalikan ke www-data agar bisa ditimpa saat runtime.
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
