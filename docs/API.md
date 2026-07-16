# 📡 REST API Documentation — JakBar Cafe Hub

API publik yang bisa diakses dari HP, mobile app, Postman, atau frontend JavaScript manapun.

**Base URL (production):** `https://azriel-kafe.up.railway.app/api`  
**Base URL (dev lokal):** `http://127.0.0.1:8000/api`

**Format:** JSON  
**Autentikasi:** Bearer Token (Laravel Sanctum, expired 30 hari)

---

## 🚀 Quick Start

### 1. Login → dapat token

```bash
curl -X POST https://azriel-kafe.up.railway.app/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@cafe.test","password":"password","device_name":"My Phone"}'
```

Response:
```json
{
  "message": "Login berhasil.",
  "token": "1|abc123def456...",
  "token_type": "Bearer",
  "expires_at": "2026-08-16T04:09:23+07:00",
  "user": {
    "id": 3,
    "name": "Pelanggan Demo",
    "email": "user@cafe.test",
    "role": "user"
  }
}
```

### 2. Pakai token di header

```bash
curl https://azriel-kafe.up.railway.app/api/auth/me \
  -H "Authorization: Bearer 1|abc123def456..."
```

---

## 📚 Daftar Endpoint

### 🟢 PUBLIC (tanpa token)

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/health` | Cek status API |
| POST | `/api/auth/login` | Login, return token |
| POST | `/api/auth/register` | Daftar akun baru, return token |
| GET | `/api/cafes` | List cafe (approved), bisa filter `q`, `kategori`, `sort`, `per_page`, `page` |
| GET | `/api/cafes/tags` | List semua tag/fasilitas (untuk filter) |
| GET | `/api/cafes/{id}` | Detail cafe |
| GET | `/api/cafes/{id}/menu` | Menu cafe (grouped by kategori) |
| GET | `/api/cafes/{id}/reviews` | Review cafe |
| GET | `/api/cafes/{id}/gallery` | Foto ruangan |
| GET | `/api/cafes/{id}/tables` | Daftar meja (untuk booking) |
| GET | `/api/vouchers` | List voucher aktif |
| POST | `/api/vouchers/validate` | Validasi kode voucher |

### 🔒 PROTECTED (perlu token `Authorization: Bearer <token>`)

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/auth/me` | Profil user yang sedang login |
| POST | `/api/auth/logout` | Logout & revoke token saat ini |
| POST | `/api/auth/logout-all` | Logout dari semua device |
| POST | `/api/auth/refresh` | Generate token baru (ganti yang lama) |
| GET | `/api/bookings` | List booking user (filter `status`, paginasi) |
| POST | `/api/bookings` | Buat booking baru |
| GET | `/api/bookings/{id}` | Detail booking |
| POST | `/api/bookings/{id}/cancel` | Batalkan booking |
| GET | `/api/orders` | List order user (filter `status`, paginasi) |
| POST | `/api/orders` | Buat order dari items |
| GET | `/api/orders/{id}` | Detail order + list items |
| POST | `/api/orders/{id}/pay` | Konfirmasi pembayaran |
| POST | `/api/orders/{id}/confirm` | Konfirmasi pesanan selesai |
| GET | `/api/favorites` | List cafe favorit |
| POST | `/api/favorites` | Tambah cafe ke favorit |
| DELETE | `/api/favorites/{cafe_id}` | Hapus dari favorit |
| GET | `/api/notifications` | Notifikasi user (filter `unread_only`) |
| POST | `/api/notifications/{id}/read` | Tandai dibaca |
| POST | `/api/notifications/read-all` | Tandai semua dibaca |
| POST | `/api/reviews` | Submit review ke cafe |
| DELETE | `/api/reviews/{id}` | Hapus review sendiri |
| GET | `/api/activity-logs` | Log aktivitas user sendiri |

---

## 📝 Contoh Penggunaan

### Login & Authorization
```bash
TOKEN=$(curl -s -X POST https://azriel-kafe.up.railway.app/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@cafe.test","password":"password","device_name":"Xiaomi Redmi"}' \
  | jq -r '.token')

echo "$TOKEN"
# Output: 1|abc123def456...
```

### List Cafe dengan Filter
```bash
curl "https://azriel-kafe.up.railway.app/api/cafes?q=kopi&sort=rating&per_page=10" \
  -H "Authorization: Bearer $TOKEN"
```

Filter `kategori` (tag fasilitas) bisa multi-value:
```bash
curl "https://azriel-kafe.up.railway.app/api/cafes?kategori=WiFi,AC"
```

### Buat Order dengan Multi Menu
```bash
curl -X POST https://azriel-kafe.up.railway.app/api/orders \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "cafe_id": "6c6560d3-e0d0-4799-ae7b-7c803d1a4eb9",
    "items": [
      {"menu_id": "menu-uuid-1", "jumlah": 2},
      {"menu_id": "menu-uuid-2", "jumlah": 1}
    ],
    "channel_pembayaran": "qris",
    "voucher_code": "DISKON10"
  }'
```

Response (201):
```json
{
  "message": "Order berhasil dibuat.",
  "order_code": "ORD-CF83DD57",
  "data": {
    "id": "c9e6976e-8c80-4c45-928a-52f4d8b37d23",
    "total_harga": 36000,
    "status": "Masuk",
    "items": [...]
  }
}
```

### Validasi Voucher
```bash
curl -X POST https://azriel-kafe.up.railway.app/api/vouchers/validate \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "kode": "DISKON10",
    "cafe_id": "6c6560d3-...",
    "total_transaksi": 50000
  }'
```

### Submit Review
```bash
curl -X POST https://azriel-kafe.up.railway.app/api/reviews \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "cafe_id": "6c6560d3-...",
    "rating": 5,
    "komentar": "Pelayanan sangat ramah, kopi enak!",
    "is_anonymous": false
  }'
```

---

## ❌ Error Responses

API pakai HTTP status code standar:

| Status | Meaning |
|---|---|
| 200 | Sukses |
| 201 | Resource dibuat |
| 422 | Validation error |
| 401 | Token tidak ada / invalid |
| 403 | Akun suspended / forbidden |
| 404 | Resource tidak ditemukan |
| 429 | Rate limited (terlalu banyak request) |
| 500 | Server error |

Format error:
```json
{
  "message": "Email atau password salah.",
  "errors": {
    "email": ["Email atau password salah."]
  }
}
```

---

## 🔐 Security & Rate Limit

- **Token Lifetime:** 30 hari (refresh dengan `/api/auth/refresh`)
- **Login Rate Limit:** 5 percobaan / menit / IP+email
- **Register Rate Limit:** 3 registrasi / 10 menit / IP
- **HTTPS Required:** di production, semua endpoint wajib via HTTPS
- **CORS:** Enabled (configure sesuai frontend yang Anda pakai)

---

## 🧪 Test dari HP

Cara paling gampang test API dari HP tanpa perlu mobile app:

### Opsi 1: Pakai Postman Mobile (iOS/Android)
1. Download Postman dari App Store / Play Store
2. New Request → masukkan URL + header `Authorization: Bearer <token>`
3. Send → lihat response JSON

### Opsi 2: Pakai browser
```javascript
// Di console browser
fetch('https://azriel-kafe.up.railway.app/api/cafes')
  .then(r => r.json())
  .then(console.log)
```

### Opsi 3: REST Client / Insomnia
Download gratis di desktop.

### Opsi 4: Frontend SPA
Anda bisa pakai API ini dari React Native, Flutter, Vue, React, dll — cukup fetch ke endpoint dengan Bearer token.
