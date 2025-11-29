#!/bin/bash

echo ""
echo "========================================"
echo "Website Absensi - Setup Script"
echo "========================================"
echo ""

echo "[1/3] Installing dependencies..."
composer install

echo ""
echo "[2/3] Running migrations..."
php artisan migrate --force

echo ""
echo "[3/3] Seeding database..."
php artisan db:seed

echo ""
echo "========================================"
echo "Setup Complete!"
echo "========================================"
echo ""
echo "Login dengan akun berikut:"
echo ""
echo "Admin:"
echo "- Email: admin@example.com"
echo "- Password: password"
echo ""
echo "Employee:"
echo "- Email: karyawan@example.com"
echo "- Password: password"
echo ""
echo "Jalankan server dengan: php artisan serve"
echo "Buka browser ke: http://localhost:8000/login"
echo ""
