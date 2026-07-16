# 📝 Changelog

Riwayat perubahan project JakBar Cafe Hub.

---

## [2.0.1] — Stabilitas Workflow & Kelanjutan Fitur — 2026

### 🐛 Perbaikan Fungsional
- Memperbaiki login yang gagal karena `ActivityLogger` belum ter-import.
- Normalisasi email saat login, registrasi, update profil, dan reset password.
- Checkout sekarang menampilkan nama/harga terbaru dari database dan voucher yang dipilih benar-benar ikut terkirim ke order.
- Endpoint QRIS hanya menerima order QRIS, aman terhadap request ganda, serta mencatat notifikasi dan activity log.
- Memperbaiki detail pesanan karyawan yang sebelumnya meng-query kolom `users.no_telp` yang tidak tersedia.
- Perubahan status oleh karyawan kini mengirim notifikasi customer dan menyimpan waktu pembayaran.
- Route terautentikasi memblokir sesi akun yang sudah disuspend.
- QRIS polling dibatasi berdasarkan pemilik transaksi/vendor/cafe agar tidak membocorkan data order.
- Menambahkan migrasi kompatibilitas role `karyawan` untuk instalasi MySQL lama.

### ⭐ Kelanjutan Fitur
- Admin sekarang dapat **mengedit voucher** tanpa mengubah jumlah penggunaan voucher.
- Booking baru otomatis tercatat di activity log dan menghasilkan notifikasi status pending.

### ✅ Validasi
- 12 feature/unit test lulus dengan 42 assertions.
- Blade view cache, PHP syntax check, Composer validation, dan Vite production build lulus.

---

## [2.0.0] — Pengembangan Fitur & Perbaikan — 2026

### ⭐ Fitur Baru

#### 1. **Review & Rating System** ⭐
- User bisa memberi rating (1-5 bintang) + komentar di cafe
- Hanya user yang pernah order & status Selesai yang bisa review
- Update otomatis rating rata-rata cafe
- Pilihan posting anonim (nama dimask)
- Tampil di cafe detail dalam grid card

#### 2. **Favorite Cafe** ❤️
- User bisa save/unsave cafe favorit
- Toggle via AJAX (no reload)
- Halaman khusus daftar favorit
- Tampil di cafe card dengan animasi heart

#### 3. **Voucher & Diskon** 🎟️
- Admin bisa buat voucher (tipe persen atau nominal)
- Validasi otomatis: tanggal, kuota, minimum transaksi
- Satu user hanya bisa pakai 1x per voucher
- Tampil di checkout dengan AJAX validation
- History penggunaan voucher tercatat
- 5 voucher sample: WELCOME10, HEMAT20K, KOPI25, GRAND15, WEEKEND50

#### 4. **Notification System** 🔔
- Notifikasi real-time untuk:
  - Status pesanan berubah (Masuk → Dibayar → Diproses → Siap → Selesai)
  - Status booking berubah (pending → confirmed/cancelled)
- Icon & warna berbeda per tipe
- Halaman khusus `/notifikasi`
- API endpoint untuk polling badge counter
- Tandai dibaca otomatis saat halaman dibuka

#### 5. **Activity Log / Audit Trail** 📜
- Log otomatis untuk: login, logout, create_order, update_order_status, cancel_order, create_booking, update_booking_status, create_review, add/remove_favorite, create_voucher, dll
- IP address & user agent tercatat
- Filter berdasarkan action & tanggal
- Halaman khusus untuk user di `/activity-log`
- Halaman admin di `/admin/activity-logs` dengan filter user

### 🗄️ Database Baru (6 migrations)

| Migration | Tabel |
|-----------|-------|
| `2026_07_05_000001_create_reviews_table` | `reviews` |
| `2026_07_05_000002_create_favorites_table` | `favorites` |
| `2026_07_05_000003_create_vouchers_tables` | `vouchers`, `voucher_usage` (+alter `transaksi`) |
| `2026_07_05_000004_create_notifications_table` | `notifications` |
| `2026_07_05_000005_create_activity_logs_table` | `activity_logs` |
| `2026_07_05_000006_add_avg_rating_to_cafe` | (+alter `cafe`) |

### 📁 File Baru

**Models** (5):
- `app/Models/Review.php`
- `app/Models/Favorite.php`
- `app/Models/Voucher.php`
- `app/Models/VoucherUsage.php`
- `app/Models/Notification.php`
- `app/Models/ActivityLog.php`

**Controllers** (5):
- `app/Http/Controllers/ReviewController.php`
- `app/Http/Controllers/FavoriteController.php`
- `app/Http/Controllers/VoucherController.php`
- `app/Http/Controllers/NotificationController.php`
- `app/Http/Controllers/ActivityLogController.php`

**Helpers** (2):
- `app/Helpers/NotificationHelper.php`
- `app/Helpers/ActivityLogger.php`

**Seeder** (1):
- `database/seeders/FeatureSeeder.php` (voucher + review + favorite + notif sample)

**Views** (5):
- `resources/views/user/favorites.blade.php`
- `resources/views/user/notifications.blade.php`
- `resources/views/user/activity-log.blade.php`
- `resources/views/admin/vouchers.blade.php`
- `resources/views/admin/activity-logs.blade.php`

### 🔄 Update File Existing

- `routes/web.php` — Tambah 20+ route baru
- `app/Http/Controllers/AuthController.php` — Log activity login/logout
- `app/Http/Controllers/OrderController.php` — Support voucher_id & diskon
- `app/Http/Controllers/VendorController.php` — Kirim notifikasi ke customer saat update status
- `resources/views/welcome.blade.php` — Tampilkan rating di cafe card
- `resources/views/cafe/detail.blade.php` — Tombol favorite, rating display, section review
- `resources/views/user/checkout.blade.php` — Input voucher dengan validasi AJAX
- `resources/views/profil/index.blade.php` — Menu navigasi ke fitur baru
- `resources/views/admin/admin-dashboard.blade.php` — Link ke Voucher & Activity Logs

### 📁 Struktur

- ✅ Tambah folder `docs/` berisi dokumentasi (STRUKTUR, API, CHANGELOG)
- ✅ Tambah folder `scripts/` berisi helper CLI
- ✅ Tambah `.editorconfig` (standar indentasi)
- ✅ Tambah `.gitattributes` (LF line endings)
- ✅ Tambah shortcut script `scripts/seed-banyak.sh`, `scripts/fresh-seed.sh`

### 🐛 Bug Fix

- ✅ `FeatureSeeder.php` ada typo "nsi<?php" di awal — sudah diperbaiki
- ✅ Transaction order sekarang wrap dalam DB::transaction untuk atomicity
- ✅ Notification terkirim otomatis saat ada perubahan status (sebelumnya manual)

### 📊 Hasil Test Runtime

```
✅ Voucher validation endpoint: WORKING
   WELCOME10 (10%) applied → diskon Rp 5.000 dari Rp 50.000

✅ Favorite toggle endpoint: WORKING
   Tambah/hapus favorit via AJAX

✅ Reviews list endpoint: WORKING
   Load 3 review dengan nama di-mask untuk anonymous

✅ Order + Voucher end-to-end: WORKING
   Voucher usage tercatat, counter incremented
   Notifikasi terkirim ke customer
   Activity log tercatat dengan IP & user agent

✅ Semua syntax check: PASSED (no errors)
```

---

## [1.0.0] — Initial Release

### ✨ Fitur Awal
- 3 role user: Admin, Vendor, Customer
- Pencarian & detail cafe
- Cart, Checkout (Cash/QRIS)
- Reservasi meja (Booking)
- Kelola menu, meja, galeri (Vendor)
- Moderasi cafe & user (Admin)
- Laporan komplain
- Auto-complete order via Artisan command