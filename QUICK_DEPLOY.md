# 🚀 Quick Deploy — Web Bisa Diakses dari Data Seluler HP

Semua config sudah siap. Anda tinggal **KLIK 1 LINK** di bawah, login, dan web langsung live URL publik yang bisa dibuka dari **data seluler HP sendiri** (gak perlu satu WiFi dengan laptop).

---

## ⚡ PALING CEPAT — Render.com (Recommended)

**Waktu:** 10 menit. **Butuh:** Akun GitHub saja. **Tanpa kartu kredit.**

### Klik link ini → otomatis deploy dari repo Anda:

👉 **https://render.com/deploy?repo=https://github.com/AzrielAq/azriel-kafe**

### Step-by-step:

1. **Klik link di atas** → browser akan ke render.com
2. Klik **"Sign up with GitHub"** → Authorize Render
3. Setelah login, klik **"Apply"** di blueprint preview
4. Pilih plan **"Free"** (gak perlu kartu kredit)
5. Klik **"Create Web Service"**
6. Tunggu 5-10 menit build selesai
7. URL publik akan muncul seperti:
   ```
   https://azriel-kafe.onrender.com
   ```

8. **Buka dari HP (data seluler, gak perlu WiFi lokal):**
   ```
   https://azriel-kafe.onrender.com/mobile.html
   ```

9. Login dengan `user@cafe.test` / `password`

✅ **Selesai!** Web bisa diakses dari mana saja.

### Penting tentang Free Tier:
- ⏰ Service "tidur" 15 menit setelah tidak ada akses
- 🔄 Cold start ~30 detik saat dibuka lagi (butuh loading sebentar)
- 💾 Data SQLite akan di-reset ke seeder setiap restart
- Ini **100% gratis** dan **gak perlu kartu kredit sama sekali**

---

## 🏆 Railway.app (Paling Stabil, Free $5/bulan)

**Waktu:** 15 menit. **Butuh:** Kartu kredit (verifikasi saja, **tidak akan di-charge** kalau $5 free belum habis).

### Klik link ini → otomatis deploy:

👉 **https://railway.app/new?template=https://github.com/AzrielAq/azriel-kafe**

### Step-by-step:

1. Klik link → ke railway.app
2. Login pakai **GitHub** (akun `AzrielAq`)
3. Pilih repo `azriel-kafe` → klik **Deploy Now**
4. Setelah build, klik web service → tab **Variables**
5. Isi env vars (lihat `DEPLOYMENT.md` untuk daftar lengkap)
6. Tab **Settings** → **Generate Domain** → dapat URL publik
7. Buka URL dari HP data seluler:
   ```
   https://azriel-kafe-production.up.railway.app/mobile.html
   ```

✅ **Selesai!** Web live di URL publik, gak pernah tidur.

---

## ⚡ Gitpod (Instant Demo dalam 30 Detik)

**Waktu:** 30 detik. **Butuh:** Login GitHub OAuth.

👉 **https://gitpod.io/#https://github.com/AzrielAq/azriel-kafe**

Akan auto-install PHP, composer, migrate database, dan kasih public URL untuk testing.

⚠️ Session 30 menit idle lalu close. Cuma demo cepat.

---

## 🐳 Docker (VPS / Hosting Sendiri)

Kalau Anda punya VPS (DigitalOcean, Vultr, Hetzner, dll) atau support Docker:

```bash
git clone https://github.com/AzrielAq/azriel-kafe.git
cd azriel-kafe
docker compose up -d
```

Server jalan di `http://YOUR_SERVER_IP:8000`.

Atau di platform Docker lain (Koyeb, Fly.io, Adaptable.io):
- Pakai Dockerfile yang sudah saya siapkan
- Tinggal connect ke repo GitHub

---

## 🔧 Konfigurasi yang Sudah Saya Siapkan

Di repo ini ada **SEMUA** file yang dibutuhkan:

| File | Fungsi |
|---|---|
| `Procfile` | Untuk Railway / Heroku |
| `nixpacks.toml` | Untuk Railway Nixpacks detection |
| `railway.json` | Railway deployment schema |
| `render.yaml` | Render.com blueprint (1-klik deploy) |
| `.gitpod.yml` + `.gitpod.Dockerfile` | Gitpod instant cloud IDE |
| `Dockerfile` + `.dockerignore` | Docker deployment |
| `docker-compose.yml` | Local Docker testing |

---

## ❓ FAQ

**Q: Kenapa gak sekalian deploy sendiri?**
A: Saya tidak bisa sign up akun cloud hosting atas nama Anda karena butuh verifikasi email & kartu kredit ke akun Anda. Tapi semua config sudah siap 100% — tinggal 1 klik + klik tombol.

**Q: Mana yang paling cepet?**
A: Gitpod (30 detik). Tapi session-nya cuma sementara. Untuk live permanen, Render atau Railway.

**Q: Mana yang paling gratis?**
A: Render.com — 100% gratis tanpa kartu kredit selamanya.

**Q: Mana yang paling stabil?**
A: Railway — gak ada cold start, database persistent (kalau pakai PostgreSQL).

**Q: Kalau saya mau pakai Render?**
A: Klik link https://render.com/deploy?repo=https://github.com/AzrielAq/azriel-kafe → login GitHub → klik Apply → tunggu 10 menit → URL publik jadi. Selesai!

---

## 🎯 Rekomendasi Saya

| Tujuan | Pakai |
|---|---|
| **Mau live URL publik gratis TANPA kartu kredit** | 🥇 **Render.com** |
| **Mau paling stabil, gak pernah tidur** | 🏆 **Railway.app** |
| **Mau demo dalam 30 detik** | ⚡ **Gitpod** |
| **Mau kontrol penuh di VPS sendiri** | 🐳 **Dockerfile + VPS** |

Pilih salah satu & klik link di atas. Butuh bantuan tiap step, kasih tahu saya! 🚀
