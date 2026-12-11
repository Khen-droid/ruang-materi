#!/usr/bin/env bash
# Opsional. Jalankan dari dalam proyek Laravel setelah folder app, database, resources, routes dari zip disalin & ditimpa.
set -e
composer require barryvdh/laravel-dompdf
php artisan migrate:fresh --seed
php artisan storage:link
echo "Selesai. Jalankan: php artisan serve"
