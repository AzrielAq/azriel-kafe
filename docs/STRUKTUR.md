# 📁 Struktur Direktori

Dokumentasi struktur folder project **JakBar Cafe Hub** agar mudah dinavigasi.

```
SistemPemesananCafe-main/
│
├── 📂 app/                          # Kode utama aplikasi (MVC Laravel)
│   ├── Console/Commands/            # Artisan commands (cron auto-complete order)
│   ├── Http/
│   │   ├── Controllers/             # 10 controller (Admin, Auth, Booking, Cart, Order, Vendor, dll)
│   │   └── Middleware/              # RoleMiddleware (cek role user)
│   ├── Models/                      # Eloquent Model: User, Cafe, Report
│   └── Providers/                   # Service provider
│
├── 📂 bootstrap/                    # Bootstrap Laravel (app.php + cache)
│   └── cache/                       # Cache config package
│
├── 📂 config/                       # Konfigurasi Laravel
│   ├── app.php, auth.php, database.php, session.php, dll.
│
├── 📂 database/
│   ├── migrations/                  # 18 migration (schema builder)
│   ├── seeders/                     # Database seeder (data awal)
│   │   ├── DatabaseSeeder.php       # Entry point seeder
│   │   ├── DemoSeeder.php           # Akun demo + 1 cafe contoh
│   │   ├── MenuSeeder.php           # Generate menu 4 kategori per cafe
│   │   └── ManyDataSeeder.php       # Generate banyak data tambahan (cafe, user, transaksi)
│   └── database.sqlite              # Database SQLite default
│
├── 📂 docs/                         # 📘 Dokumentasi project
│   ├── STRUKTUR.md                  # File ini — peta direktori
│   ├── API.md                       # Daftar endpoint route
│   └── CHANGELOG.md                 # Riwayat perubahan
│
├── 📂 public/                       # Entry point web (index.php) + asset publik
│   ├── index.php
│   └── .htaccess
│
├── 📂 resources/
│   ├── css/                         # File CSS (saat ini kosong, pakai CDN)
│   ├── js/                          # File JS (app.js, bootstrap.js)
│   └── views/                       # Blade templates
│       ├── admin/                   # Dashboard admin (cafe, menu, user, transaksi, laporan)
│       ├── auth/                    # Login, Register, Forgot/Reset Password
│       ├── cafe/                    # Halaman detail cafe publik
│       ├── karyawan/                # Dashboard karyawan (pesanan masuk)
│       ├── profil/                  # Profil customer
│       ├── user/                    # Cart, Checkout, QRIS, Orders, Order Detail
│       ├── vendor/                  # Dashboard, Menu, Pesanan, Booking, Meja, Galeri, Profil
│       └── welcome.blade.php        # Landing page
│
├── 📂 routes/
│   ├── console.php                  # Closure console
│   └── web.php                      # Semua route web (publik + auth + role-based)
│
├── 📂 scripts/                      # 🛠️ Helper scripts CLI
│   └── seed-banyak.sh               # Shortcut jalankan ManyDataSeeder
│
├── 📂 storage/                      # Laravel storage (logs, cache, sessions, uploads)
│   ├── app/                         # File upload user
│   ├── framework/                   # Cache, sessions, views compiled
│   └── logs/                        # Log aplikasi (laravel.log)
│
├── 📂 tests/                        # PHPUnit test
│   ├── Feature/                     # Test fitur
│   └── Unit/                        # Test unit
│
├── 📂 vendor/                       # Composer dependencies (auto-generated)
│
├── .editorconfig                    # Konfigurasi editor (indent, charset)
├── .env / .env.example              # Konfigurasi environment
├── .gitattributes                   # Aturan git (LF endings, binary detection)
├── artisan                          # Laravel CLI entry point
├── composer.json / composer.lock    # Dependency PHP
├── package.json / package-lock.json # Dependency JS
├── phpunit.xml                      # Konfigurasi PHPUnit
├── README.md                        # Dokumentasi utama
└── vite.config.js                   # Konfigurasi Vite
```

## 🎯 Cara Cepat Menemukan File

| Mau cari apa?                            | Lokasi                              |
|------------------------------------------|-------------------------------------|
| Logic login / register                   | `app/Http/Controllers/AuthController.php` |
| Halaman dashboard admin                  | `resources/views/admin/`            |
| Halaman dashboard vendor                 | `resources/views/vendor/`           |
| Halaman customer (cart, checkout, dll)   | `resources/views/user/`             |
| Daftar route (URL endpoint)              | `routes/web.php`                    |
| Skema tabel database                     | `database/migrations/`              |
| Data awal (4 akun demo)                  | `database/seeders/DemoSeeder.php`   |
| Tambah banyak data (cafe, transaksi)     | `database/seeders/ManyDataSeeder.php` |
| Konfigurasi database                     | `config/database.php` + `.env`      |
| Konfigurasi environment                  | `.env`                              |

## 📦 Alur Data Singkat

```
Browser → routes/web.php → Middleware (RoleMiddleware)
   → Controller (app/Http/Controllers/)
   → Model (app/Models/)
   → Database (database/database.sqlite)
   → View (resources/views/*.blade.php)
   → Browser
```