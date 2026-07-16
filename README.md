# JakBar Cafe Hub ☕

**Sistem Pemesanan Cafe & Reservasi Modern**

Aplikasi web untuk mencari cafe, memesan menu, dan melakukan reservasi meja secara online. Dibangun dengan **Laravel 11** dan tampilan frontend bergaya *"Kosmos"*.

---

## 🚀 Quick Deploy — Pilih Salah Satu

| Platform | Free Tier | Setup | Cocok Untuk |
|---|---|---|---|
| **🥇 Railway.app** | $5/bulan | 15 menit | Production / tugas sekolah |
| **🥈 Render.com** | Selamanya gratis | 10 menit | Demo, gak perlu kartu kredit |
| **🥉 Gitpod** | - | 30 detik | Instant preview tanpa setup |

### Klik salah satu untuk deploy langsung dari repo ini:

[![Deploy on Railway](https://railway.app/button.svg)](https://railway.app/new?template=https://github.com/AzrielAq/azriel-kafe)

[![Deploy to Render](https://render.com/images/deploy-to-render-button.svg)](https://render.com/deploy?repo=https://github.com/AzrielAq/azriel-kafe)

[![Open in Gitpod](https://gitpod.io/button/open-in-gitpod.svg)](https://gitpod.io/#https://github.com/AzrielAq/azriel-kafe)

Detail lengkap masing-masing: lihat [DEPLOYMENT.md](./DEPLOYMENT.md) (Railway), [PANDUAN_HP.md](./PANDUAN_HP.md) (HP access), atau [docs/API.md](./docs/API.md) (REST API).

---

## 🌟 Fitur Utama

3 role pengguna dalam sistem **RBAC**:

### 1. Customer (Pelanggan)
- Menjelajahi cafe yang sudah disetujui admin.
- Melihat detail cafe, foto galeri, jam buka, dan menu.
- **⭐ Review & Rating** untuk cafe (1-5 bintang + komentar).
- **❤️ Favorite Cafe** — save cafe favorit, lihat di halaman khusus.
- **🎟️ Pakai Voucher** — input kode diskon di checkout.
- Pemesanan menu (Cart → Checkout → Pembayaran Tunai / QRIS).
- Reservasi meja (Booking) dengan validasi bentrok jadwal.
- Memantau status pesanan & konfirmasi pesanan selesai.
- **🔔 Notifikasi Real-time** untuk perubahan status pesanan & booking.
- Melaporkan komplain pesanan.
- **📜 Activity Log** — lihat riwayat aktivitas sendiri.

### 2. Vendor (Pemilik Cafe)
- **Setup Cafe** (hanya sekali, otomatis redirect ke dashboard).
- **Dashboard** ringkasan pesanan & menu.
- **Manajemen Menu** (CRUD lengkap + status tersedia/habis).
- **Manajemen Pesanan** (ubah status Masuk → Dibayar → Diproses → Siap Diambil → Selesai).
- **Kelola Booking** (konfirmasi/tolak reservasi dari pelanggan).
- **Manajemen Meja** (CRUD nomor meja & kapasitas).
- **Profil Cafe** (nama, alamat, telepon, jam operasional, foto).
- **Galeri & Fasilitas** (upload foto ruangan + tulis daftar fasilitas).
- **Toggle Buka/Tutup** cafe realtime.

### 3. Admin (Administrator Sistem)
- **Dashboard analitik** (vendor aktif, vendor pending, total customer, revenue chart 30 hari, performa per cafe).
- **Kelola Cafe** — approve / reject pendaftar cafe baru.
- **Kelola Menu** (semua cafe) + filter per cafe.
- **Kelola User** — suspend / aktifkan akun customer.
- **Kelola Booking** semua cafe + filter per cafe.
- **Manajemen Transaksi** (search by kode, filter status, rentang tanggal).
- **Laporan / Komplain** — ubah status laporan (pending / investigating / resolved / rejected).
- **Galeri** lintas cafe.
- **🎟️ Kelola Voucher** — buat/edit/nonaktifkan/hapus voucher diskon.
- **📜 Activity Logs** — audit trail seluruh aktivitas user (filter by user/action).

---

## 🛠️ Teknologi

- **Backend:** PHP 8.3, Laravel 11
- **Frontend:** Blade Templates + Vanilla CSS + Tailwind via CDN (khusus panel admin & vendor), FontAwesome 6
- **Database:** SQLite (default) / MySQL — dukungan penuh
- **Auth:** Laravel Auth + custom `RoleMiddleware`

---

## 🚀 Cara Instalasi

### 1. Clone & install dependencies
```bash
composer install
```

### 2. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```
Secara default akan pakai **SQLite** (file `database/database.sqlite` otomatis dibuat). Tidak perlu setup apa-apa.

> **Kalau mau pakai MySQL:** edit `.env` → ubah `DB_CONNECTION=mysql` + isi `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. Buat database-nya dulu di MySQL.

### 3. Migrasi & seeding

**Opsi A — Data minimal (default):**
```bash
php artisan migrate:fresh --seed
```
Seeder otomatis membuat akun demo + 1 cafe contoh + 47 menu + 6 meja + galeri + 1 transaksi contoh.

**Opsi B — Data lengkap (7 cafe, banyak user, banyak transaksi):**
```bash
# Cara 1: pakai shortcut script
./scripts/fresh-seed.sh

# Cara 2: pakai env flag
SEED_FULL_DATA=true php artisan migrate:fresh --seed

# Cara 3: tambah data tanpa reset
php artisan db:seed --class=ManyDataSeeder --force
```
Akan menambahkan: 6 cafe tambahan, 6 vendor, 6 karyawan, 15 customer, ~45 menu per cafe, 60+ transaksi historis, 24 booking.

### 4. Jalankan server
```bash
php artisan serve
```
Buka **http://127.0.0.1:8000**

---

## 🔑 Akun Demo (dari Seeder)

| Role     | Email              | Password |
|----------|--------------------|----------|
| Admin    | admin@cafe.test    | password |
| Vendor   | vendor@cafe.test   | password |
| Karyawan | karyawan@cafe.test | password |
| User     | user@cafe.test     | password |

**Akun tambahan (dari ManyDataSeeder):**
- Vendor: `vendor2@cafe.test` s/d `vendor7@cafe.test`
- Karyawan: `karyawan2@cafe.test` s/d `karyawan7@cafe.test`
- Customer: `user2@cafe.test` s/d `user16@cafe.test`

---

## 📁 Struktur Direktori Penting

```
app/
├── Http/Controllers/            ← 10 controller
├── Http/Middleware/RoleMiddleware.php
└── Models/{Cafe,Report,User}.php

database/
├── migrations/                  ← 18 migration
└── seeders/
    ├── DatabaseSeeder.php       ← Entry point (default: DemoSeeder, optional: +ManyDataSeeder)
    ├── DemoSeeder.php           ← 4 akun demo + 1 cafe contoh
    ├── MenuSeeder.php           ← Generate 47 menu (4 kategori) per cafe
    └── ManyDataSeeder.php       ← Tambah 6 cafe + banyak user/transaksi/booking

docs/                            ← 📘 Dokumentasi project
├── STRUKTUR.md                  ← Peta direktori detail
├── API.md                       ← Daftar route endpoint
└── CHANGELOG.md                 ← Riwayat perubahan

scripts/                         ← 🛠️ Helper CLI scripts
├── seed-banyak.sh               ← Shortcut: tambah banyak data
└── fresh-seed.sh                ← Shortcut: migrate fresh + seed lengkap

resources/views/
├── admin/, auth/, cafe/, karyawan/, profil/, user/, vendor/
└── welcome.blade.php

routes/web.php                   ← Semua route (publik, auth, role-based)
```

📘 Dokumentasi lengkap: baca `docs/STRUKTUR.md`, `docs/API.md`, `docs/CHANGELOG.md`.

---

## 🗄️ Skema Database (singkat)

**Tabel Inti:**
- `users` — id, name, email, password, **role** (`admin|user|vendor|karyawan`), **status** (`active|suspended`)
- `cafe` — id (UUID), vendor_id, nama, alamat, foto, jam_operasional, **status** (`pending|approved|rejected`), **is_open**, **avg_rating**, **total_reviews**
- `menu` — id (UUID), cafe_id, nama_menu, kategori, harga, gambar, **status** (`tersedia|habis`)
- `cafe_table` — id (UUID), cafe_id, no_table, max_person
- `booking` — id (UUID), cafe_id, table_id, cust_id, tgl, num_person, catatan, **status**
- `transaksi` — id (UUID), order_code, cafe_id, cust_id, channel_pembayaran (`cash|qris`), **voucher_id**, **diskon**, tgl, **status**, total_harga, waktu_pembayaran
- `transaksi_detail` — transaksi_id, menu_id, jumlah, harga_saat_transaksi
- `gallery` — id (UUID), cafe_id, gambar, nama_ruangan, lantai
- `reports` — pelapor_id, terlapor_id, terlapor_cafe_id, tipe, kategori_laporan, deskripsi, status

**Tabel Fitur Baru:**
- `reviews` — user_id, cafe_id, rating (1-5), komentar, is_anonymous
- `favorites` — user_id, cafe_id (unique combo)
- `vouchers` — cafe_id (nullable), kode (unique), nama, tipe (persen/nominal), nilai, min_transaksi, max_diskon, kuota, terpakai, berlaku_dari/hingga, is_active
- `voucher_usage` — voucher_id, user_id, transaksi_id, nilai_diskon
- `notifications` — user_id, tipe, judul, pesan, icon, warna, link, is_read
- `activity_logs` — user_id, action, subject_type, subject_id, description, ip_address, user_agent

---

---

## 📄 Lisensi

Open-source untuk tujuan tugas / portofolio, menggunakan Laravel di bawah **Lisensi MIT**.
---

## 📱 Akses dari HP

Aplikasi ini punya **3 cara** untuk diakses dari HP manapun yang terhubung internet:

### 🥇 PWA (Recommended) — Install ke Home Screen
Buka URL deployment + `/mobile.html` di HP, lalu "Add to Home Screen". Web app jadi icon ☕ di HP — bisa dibuka fullscreen seperti app native.

📖 **[Panduan lengkap PWA →](./PANDUAN_HP.md)**

### 📬 Postman Mobile (Untuk Developer / Test API)
Import file [`postman_collection.json`](./postman_collection.json) ke Postman Mobile (free di App Store / Play Store). Semua endpoint siap pakai dengan auto-fill token.

### 🌐 Web Biasa
Buka URL deployment di browser HP, Anda akan melihat landing page lengkap dengan semua fitur.

---

## 🔌 REST API (untuk Mobile App / Frontend)

24 endpoint REST API siap pakai untuk integrasi dengan mobile app atau frontend terpisah:

| Auth | Endpoint |
|---|---|
| 🔓 | `POST /api/auth/login` → dapat Bearer token |
| 🔓 | `POST /api/auth/register` |
| 🔓 | `GET /api/cafes` (public listing, filter & pagination) |
| 🔒 | `POST /api/orders` (cart → checkout) |
| 🔒 | `POST /api/bookings` (reservasi meja) |
| 🔒 | `POST /api/favorites` (tambah ke favorit) |
| 🔒 | `GET /api/notifications` |
| dst... |

📖 **[Dokumentasi API lengkap →](./docs/API.md)**

### Quick test
```bash
TOKEN=$(curl -s -X POST https://<your-app>.up.railway.app/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@cafe.test","password":"password","device_name":"test"}' \
  | python3 -c "import sys,json; print(json.load(sys.stdin)['token'])")

curl -H "Authorization: Bearer $TOKEN" \
  https://<your-app>.up.railway.app/api/cafes
```

---

## ☁️ Deployment

🚀 **[Panduan deploy ke Railway →](./DEPLOYMENT.md)** — gratis, auto-deploy dari GitHub, HTTPS otomatis

After deploy: web app + API aktif di URL yang sama, tinggal install sebagai PWA dari HP.


## 💻 Local Development (Tanpa Hosting)

```bash
# 1. Clone & install
git clone https://github.com/AzrielAq/azriel-kafe.git
cd azriel-kafe
composer install
cp .env.example .env
php artisan key:generate

# 2. Setup DB & seed
touch database/database.sqlite
php artisan migrate:fresh --seed

# 3. Run server
php artisan serve --host=0.0.0.0 --port=8000
```

Akses:
- **Web:** http://127.0.0.1:8000
- **API:** http://127.0.0.1:8000/api
- **Mobile PWA:** http://127.0.0.1:8000/mobile.html
- **Dari HP (satu WiFi):** http://IP_LAPTOP:8000/mobile.html

Akun demo: `user@cafe.test` / `password` (lihat tabel di atas).
