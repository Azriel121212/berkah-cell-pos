#!/usr/bin/env bash
# Update dependensi PHP dan Node
composer install --no-dev --optimize-autoloader
npm install
npm run build

# Menjalankan migrasi ke Supabase
php artisan migrate --force
php artisan db:seed --force
