#!/bin/bash
# ============================================================
# 🔄 Fresh migrate + seed lengkap (hapus semua data, isi ulang)
# ============================================================
# Cara pakai:
#   ./scripts/fresh-seed.sh
# ============================================================

set -e

echo "🗑️  Menghapus semua data lama..."
php artisan migrate:fresh

echo ""
echo "🌱 Seeding data dasar (4 akun demo + 1 cafe)..."
php artisan db:seed --class=DemoSeeder

echo ""
echo "🌱 Seeding banyak data tambahan..."
php artisan db:seed --class=ManyDataSeeder

echo ""
echo "✅ Database sudah fresh dan penuh!"
echo ""
echo "📊 Akun yang tersedia:"
echo "   Admin    : admin@cafe.test / password"
echo "   Vendor   : vendor@cafe.test / password"
echo "   Karyawan : karyawan@cafe.test / password"
echo "   User     : user@cafe.test / password"
echo "   + 6 vendor baru (vendor2@cafe.test s/d vendor7@cafe.test)"
echo "   + 15 customer baru (user2@cafe.test s/d user16@cafe.test)"