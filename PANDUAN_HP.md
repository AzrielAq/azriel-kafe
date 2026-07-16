# 📱 Panduan Akses dari HP

Ada **3 cara** untuk mengakses JakBar Cafe Hub dari HP:

---

## ✅ Cara 1: PWA (Progressive Web App) — RECOMMENDED ⭐

PWA = website yang bisa di-**install** ke home screen HP, jalan seperti app native. Bisa dibuka offline.

### Langkah-Langkah

**Setelah deploy ke Railway selesai** (atau setelah web live di server manapun):

1. **Buka URL** Railway Anda dari HP, contoh:
   ```
   https://azriel-kafe.up.railway.app/mobile.html
   ```
   (Catatan: ada `/mobile.html` di akhir URL)

2. **Login** pakai salah satu akun demo:
   - Email: `user@cafe.test`
   - Password: `password`

3. **Install ke Home Screen**:

   ### 📱 Android (Chrome / Edge):
   - Tap **⋮ menu** (titik 3 kanan atas)
   - Pilih **"Add to Home Screen"** atau **"Install App"**
   - Beri nama: `JakBar Cafe`
   - Tap **Install**
   - Icon ☕ akan muncul di home screen

   ### 🍎 iPhone (Safari):
   - Tap tombol **Share** (kotak dengan panah ke atas)
   - Scroll ke bawah → **"Add to Home Screen"**
   - Beri nama: `JakBar Cafe`
   - Tap **Add**
   - Icon ☕ akan muncul di home screen

4. **Buka dari icon home screen** — jalan seperti app native (fullscreen, tanpa address bar).

### Fitur Mobile App
- ✅ Login / register
- ✅ Lihat cafe + menu + reviews + gallery
- ✅ Tambah cafe ke favorit ❤️
- ✅ Booking meja
- ✅ Pesan menu (cart, voucher, payment cash/QRIS)
- ✅ Notifikasi real-time
- ✅ Lihat pesanan & booking history
- ✅ Mobile-optimized (touch-friendly, bottom nav, smooth animations)

---

## ✅ Cara 2: Postman Mobile (Untuk Test API)

Cocok untuk developer / testing API dari HP.

### Langkah-Langkah

1. **Download Postman** dari App Store / Play Store (gratis)

2. **Import Collection**:
   - Buka Postman → tab **Workspaces** → **Import**
   - Pilih file `postman_collection.json` dari repo ini
   - (Atau copy dari https://github.com/AzrielAq/azriel-kafe/blob/main/postman_collection.json)
   - Klik **Import**

3. **Set API URL**:
   - Di collection imported, klik tab **Variables**
   - Set `base_url` ke URL Railway Anda (mis. `https://azriel-kafe.up.railway.app/api`)
   - Save

4. **Login**:
   - Buka folder **"🏥 Public"** → **"Login (User)"**
   - Klik **Send**
   - Di tab **Tests** sudah ada script otomatis untuk simpan token
   - Token akan tersimpan di variable `{{token}}` ✅

5. **Test endpoint lain**:
   - Folder **"📅 Bookings"**, **"🛒 Orders"**, dll — tinggal klik Send
   - Pakai Bearer token otomatis dari collection Auth

### Menjalankan Request

Setiap request bisa dil:
- **Save** → tersimpan untuk dipakai lagi
- **Send** → kirim ke server
- Lihat response JSON di tab **Body** (Pretty)

---

## ✅ Cara 3: Browser Biasa

1. Buka URL Railway Anda di Chrome/Safari HP:
   ```
   https://azriel-kafe.up.railway.app
   ```

2. Anda akan melihat landing page lengkap JakBar Cafe Hub:
   - Browse cafe
   - Login
   - Order dari web (Laravel Blade views)

3. Atau buka mobile PWA:
   ```
   https://azriel-kafe.up.railway.app/mobile.html
   ```

---

## 🔐 Akun Demo

| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@cafe.test` | `password` |
| **Vendor** | `vendor@cafe.test` | `password` |
| **Karyawan** | `karyawan@cafe.test` | `password` |
| **User** | `user@cafe.test` | `password` |

(Password di-hash pakai bcrypt. Database sudah ter-seed dengan akun-akun ini.)

---

## 📲 Konfigurasi API URL

Secara default PWA mobile akan konek ke:
```
https://azriel-kafe.up.railway.app/api
```

Untuk ganti URL API (misal ke localhost untuk development di laptop):
1. Buka mobile.html di browser
2. Login screen → klik **"⚙️ Pengaturan API"** → masukkan URL baru → Save
3. Atau buka Profile → **⚙️ Pengaturan** → ganti API URL

---

## 🚀 Setelah Deployment

Login dengan akun demo → mulai jelajah cafe → tambah favorit → booking meja → pesan menu.

**Tips:**
- Login state disimpan di `localStorage` — tetap login meskipun restart HP
- Cart juga persistent
- Token Sanctum expired setelah 30 hari, refresh via `/api/auth/refresh`

---

## ❓ Troubleshooting

### PWA gak bisa di-install
- Pastikan buka URL `/mobile.html` (bukan root)
- Chrome Android butuh HTTPS (Railway sudah HTTPS otomatis)
- iOS Safari butuh dari Safari (bukan Chrome iOS)

### API tidak respond
- Cek koneksi internet
- Pastikan Railway service running (cek dashboard Railway)
- Pastikan env vars (APP_KEY, DB_*) sudah benar

### Login failed terus
- Cek URL API benar
- Cek akun demo: `user@cafe.test` / `password`
- Cek di Postman dulu apakah API hidup

### File cookie/storage bersih
- Tap icon home screen → uninstall → install ulang

Butuh bantuan? Buka issue di GitHub repo!
