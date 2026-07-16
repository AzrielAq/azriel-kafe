# 🚀 Panduan Deployment ke Railway.app

Panduan lengkap untuk deploy aplikasi ini ke Railway sehingga bisa dibuka dari HP manapun.

## Kenapa Railway?

- ✅ Gratis $5 credit/bulan (cukup untuk demo/tugas)
- ✅ Auto-detect Laravel + PHP 8.2
- ✅ MySQL gratis (500 MB)
- ✅ HTTPS otomatis, custom domain support
- ✅ Auto-deploy dari GitHub setiap push

## Prasyarat

1. **Akun GitHub** (yang sudah punya repo `azriel-kafe` ini)
2. **Akun Railway.app** — daftar dengan GitHub OAuth
3. **Kartu kredit** untuk verifikasi Railway (TIDAK akan di-charge, kecuali Anda upgrade plan)

---

## Langkah 1: Daftar Railway

1. Buka **https://railway.app/new**
2. Klik **Login with GitHub**
3. Pilih akun GitHub Anda (**AzrielAq**) yang punya repo `azriel-kafe`
4. Setujui permission Railway untuk akses repo

> Railway akan minta verifikasi kartu kredit (free trial Rp 0). Masukkan kartu apa saja — debit BCA / Mandiri / Jenius / dll. **TIDAK ADA CHARGE.**

## Langkah 2: Buat Project Baru

1. Klik **+ New Project**
2. Pilih **Deploy from GitHub Repo**
3. Pilih repo **AzrielAq/azriel-kafe**
4. Klik **Deploy Now**
5. Railway akan mulai build. **TUNGGU sampai selesai** (~3-5 menit)

⚠️ Build pertama akan **GAGAL** karena env vars belum diset. Itu normal.

## Langkah 3: Tambah MySQL Database

1. Di project Railway, klik **+ New → Database → MySQL**
2. Tunggu sampai MySQL service ready
3. Klik tab **Variables** di MySQL service
4. Anda akan lihat: `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, `MYSQLPASSWORD`

## Langkah 4: Set Environment Variables di Web Service

Klik **Web Service** (yang deploy dari GitHub). Pilih tab **Variables**, lalu klik **+ New Variable** atau **Raw Editor**, paste ini:

```env
APP_NAME=JakBar Cafe Hub
APP_ENV=production
APP_KEY=base64:LWDnkaX2GHaSeAkkIUCUmXTxgXOZl02Awhzn680GUhE=
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta
APP_URL=https://azriel-kafe.up.railway.app
APP_MAINTENANCE_DRIVER=file
BCRYPT_ROUNDS=12
LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=info

# Database (mode MySQL)
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}

# Storage
SESSION_DRIVER=file
SESSION_LIFETIME=120
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
CACHE_STORE=file

# Mail
MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@jakbarcafe.test
MAIL_FROM_NAME=JakBar Cafe Hub

# Railway auto-inject
RAILWAY_ENVIRONMENT_NAME=production
```

> **Penting:**
> - Ganti `${{MySQL.MYSQLHOST}}` dst dengan nilai dari tab Variables MySQL service Anda
> - Atau pakai reference: klik **Variable Reference** untuk auto-insert

## Langkah 5: Generate Domain

1. Di Web Service, pilih tab **Settings** → **Networking**
2. Klik **Generate Domain**
3. Anda akan dapat URL seperti: `https://azriel-kafe.up.railway.app`
4. Copy URL ini, lalu update env var `APP_URL` dengan URL tersebut
5. Railway auto-redeploy

## Langkah 6: Jalankan Migration & Seeding

1. Di Web Service, klik tab **Settings** → **Deploy**
2. Setelah build sukses, klik tab **Shell** (aktifkan kalau belum)
3. Jalankan command ini satu per satu:

```bash
php artisan migrate --force
php artisan db:seed --class=DemoSeeder --force
```

Atau kalau mau banyak data:

```bash
php artisan migrate:fresh --seed
```

## Langkah 7: Akses dari HP 📱

Buka URL Railway Anda dari HP/browser. Test login:

| Role | Email | Password |
|---|---|---|
| Admin | admin@cafe.test | password |
| Vendor | vendor@cafe.test | password |
| Karyawan | karyawan@cafe.test | password |
| User | user@cafe.test | password |

🎉 Selesai! Aplikasi bisa diakses dari HP/manapun yang terhubung internet.

---

## ⚙️ Catatan Tambahan

### Auto Deploy

Setiap kali Anda push ke GitHub `main` branch, Railway **otomatis redeploy**. Contoh:

```bash
git add -A
git commit -m "Fitur baru"
git push origin main
```

Tunggu ~2 menit, deploy otomatis selesai.

### Custom Domain (Opsional, Berbayar)

Railway cuma kasih subdomain `*.up.railway.app`. Kalau mau domain sendiri seperti `kafe.azriel.my.id`:

1. Beli domain di Namecheap / Niagahoster / dll (Rp 100-200k/tahun)
2. Di Railway **Settings → Networking → Custom Domain**, tambah domain Anda
3. Ikuti instruksi DNS yang muncul

### Storage Persistent (Opsional)

Kalau Anda mau upload foto cafe/menu yang **persistent** (tidak hilang saat restart):
- Railway free tier punya **ephemeral filesystem** (data hilang tiap restart)
- Untuk production beneran, butuh upgrade ke plan berbayar + Volume mount
- Untuk demo/tugas, file di `public/storage` sudah cukup

### File-file Deployment

- `Procfile` — command untuk web + release
- `nixpacks.toml` — config build (PHP 8.2 + extensions)
- `railway.json` — config Railway (build settings)

---

## 🆘 Troubleshooting

### Build gagal / "no composer.lock"
- Repo harus ada `composer.lock`. Cek `git push` pertama sukses upload semuanya.

### App error 500
- Buka tab **Deployments** → klik deployment yang error → lihat logs
- Biasanya: APP_KEY kosong → cek Variables
- Atau: DB_HOST salah → cek MySQL service sudah running

### Database error "Connection refused"
- Pastikan MySQL service sudah **running** (bukan Stopped)
- Cek env var `DB_HOST` dll sudah benar

### Symlink error
- `php artisan storage:link` harus sukses di release command
- Kalau masih gagal, manual jalankan di Shell: `php artisan storage:link`

---

Untuk pertanyaan lebih lanjut, lihat dokumentasi resmi: https://docs.railway.app

---

## 📡 API Endpoints (Mobile / HP / Frontend)

Setelah deploy, web & API hidup di URL yang sama. Akses REST API dari HP pakai Bearer Token.

**Base URL:** `https://<your-app>.up.railway.app/api`

### Quick test dari Postman / browser

```bash
# 1. Login
TOKEN=$(curl -s -X POST https://<your-app>.up.railway.app/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@cafe.test","password":"password","device_name":"hp-demo"}' \
  | python3 -c "import sys,json; print(json.load(sys.stdin)['token'])")

# 2. Pakai token
curl -H "Authorization: Bearer $TOKEN" https://<your-app>.up.railway.app/api/cafes
```

### Contoh Test dari HP dengan Postman Mobile

1. Buka Postman di HP
2. New Request → POST
3. URL: `https://<your-app>.up.railway.app/api/auth/login`
4. Tab Body → JSON:
   ```json
   {"email":"user@cafe.test","password":"password","device_name":"Xiaomi Redmi"}
   ```
5. Send → akan dapat `token` di response
6. Pakai token di header `Authorization: Bearer <token>` untuk endpoint lain

### Endpoint Populer

| Endpoint | Method | Fungsi |
|---|---|---|
| `/api/health` | GET | Cek API hidup |
| `/api/auth/login` | POST | Login & dapat token |
| `/api/cafes` | GET | List cafe |
| `/api/cafes/{id}/menu` | GET | Menu cafe |
| `/api/orders` | GET/POST | Lihat/buat order |
| `/api/bookings` | GET/POST | Lihat/buat booking |
| `/api/favorites` | GET/POST | Favorit cafe |
| `/api/vouchers/validate` | POST | Validasi kode voucher |

📖 **Dokumentasi lengkap:** [`docs/API.md`](./docs/API.md)
