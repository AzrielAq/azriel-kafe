#!/bin/bash
# ============================================================
# 🛠️ Helper script untuk seed banyak data tambahan
# ============================================================
# Cara pakai:
#   ./scripts/seed-banyak.sh
#
# Script ini akan menjalankan ManyDataSeeder yang menambah:
#   - 6 cafe tambahan
#   - 6 vendor + 6 karyawan
#   - 15 customer
#   - ~45 menu per cafe
#   - 50+ transaksi historis
#   - 24 booking
#   - 30+ foto galeri
# ============================================================

set -e

echo "🌱 Menjalankan ManyDataSeeder..."
echo ""

php artisan db:seed --class=ManyDataSeeder

echo ""
echo "✅ Selesai! Cek hasilnya:"
echo "   - Login admin:  http://127.0.0.1:8000/login  (admin@cafe.test / password)"
echo "   - Lihat daftar cafe: http://127.0.0.1:8000/"
echo ""