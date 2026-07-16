# 🌐 Daftar Route / Endpoint

Semua route didefinisikan di `routes/web.php`.

## 🌍 Publik (Tanpa Login)

| Method | URI                       | Controller@Method              | Keterangan                     |
|--------|---------------------------|--------------------------------|--------------------------------|
| GET    | `/`                       | `welcome`                      | Landing page + daftar cafe     |
| GET    | `/cafe/{id}`              | `VendorController@showPublic`  | Detail cafe publik             |
| GET    | `/login`                  | `AuthController@showLogin`     | Form login                     |
| POST   | `/login`                  | `AuthController@login`         | Proses login                   |
| GET    | `/register`               | `AuthController@showRegister`  | Form register                  |
| POST   | `/register`               | `AuthController@register`      | Proses register                |
| GET    | `/forgot-password`        | `PasswordResetController@...`  | Form lupa password             |
| GET    | `/reset-password/{token}` | `PasswordResetController@...`  | Form reset password            |
| POST   | `/logout`                 | `AuthController@logout`        | Logout                         |

## 👤 Customer (Role: `user`)

| Method | URI                          | Controller@Method       | Keterangan              |
|--------|------------------------------|-------------------------|-------------------------|
| GET    | `/cart`                      | `CartController@index`  | Lihat keranjang         |
| POST   | `/cart/add`                  | `CartController@add`    | Tambah ke keranjang     |
| POST   | `/cart/update`               | `CartController@update` | Update jumlah           |
| POST   | `/cart/remove`               | `CartController@remove` | Hapus item              |
| GET    | `/checkout`                  | `OrderController@...`   | Halaman checkout        |
| POST   | `/checkout/process`          | `OrderController@...`   | Proses checkout         |
| GET    | `/qris/{transaksi}`          | `OrderController@qris`  | Tampil QRIS             |
| POST   | `/order/confirm-cash`        | `OrderController@...`   | Konfirmasi bayar tunai  |
| GET    | `/orders`                    | `OrderController@index` | Daftar pesanan          |
| GET    | `/orders/{id}`               | `OrderController@show`  | Detail pesanan          |
| POST   | `/orders/{id}/complete`      | `OrderController@...`   | Selesaikan pesanan      |
| POST   | `/orders/{id}/complain`      | `OrderController@...`   | Buat komplain           |
| POST   | `/booking`                   | `BookingController@...` | Booking meja            |
| GET    | `/profil`                    | `ProfileController@...` | Profil customer         |
| POST   | `/profil/update`             | `ProfileController@...` | Update profil           |

## 🏪 Vendor (Role: `vendor`)

| Method | URI                          | Controller@Method        | Keterangan              |
|--------|------------------------------|--------------------------|-------------------------|
| GET    | `/vendor/setup`              | `VendorController@setup` | Setup cafe (first time) |
| POST   | `/vendor/setup`              | `VendorController@...`   | Simpan setup            |
| GET    | `/vendor/dashboard`          | `VendorController@...`   | Dashboard               |
| GET/POST| `/vendor/menu`              | `VendorController@menu`  | Kelola menu             |
| GET    | `/vendor/pesanan`            | `VendorController@...`   | Kelola pesanan          |
| POST   | `/vendor/pesanan/{id}/status`| `VendorController@...`   | Update status pesanan   |
| GET    | `/vendor/booking`            | `VendorController@...`   | Kelola booking          |
| GET    | `/vendor/meja`               | `VendorController@...`   | Kelola meja             |
| GET    | `/vendor/galeri`             | `VendorController@...`   | Kelola galeri           |
| GET    | `/vendor/profil`             | `VendorController@...`   | Edit profil cafe        |
| POST   | `/vendor/profil/update`      | `VendorController@...`   | Update profil           |
| POST   | `/vendor/toggle-open`        | `VendorController@...`   | Buka/tutup cafe         |

## 🔧 Admin (Role: `admin`)

| Method | URI                            | Controller@Method        | Keterangan            |
|--------|--------------------------------|--------------------------|------------------------|
| GET    | `/admin/dashboard`             | `AdminController@...`    | Dashboard analitik    |
| GET    | `/admin/cafes`                 | `AdminController@...`    | List semua cafe       |
| POST   | `/admin/cafes/{id}/approve`    | `AdminController@...`    | Approve cafe          |
| POST   | `/admin/cafes/{id}/reject`     | `AdminController@...`    | Reject cafe           |
| GET    | `/admin/menus`                 | `AdminController@...`    | List semua menu       |
| GET    | `/admin/users`                 | `AdminController@...`    | List semua user       |
| POST   | `/admin/users/{id}/suspend`    | `AdminController@...`    | Suspend user          |
| GET    | `/admin/bookings`              | `AdminController@...`    | List semua booking    |
| GET    | `/admin/transactions`          | `AdminController@...`    | List semua transaksi  |
| GET    | `/admin/reports`               | `AdminController@...`    | List komplain         |
| POST   | `/admin/reports/{id}/status`   | `AdminController@...`    | Update status laporan |
| GET    | `/admin/vouchers`              | `VoucherController@adminIndex` | List voucher     |
| POST   | `/admin/vouchers`              | `VoucherController@store`     | Buat voucher      |
| PUT    | `/admin/vouchers/{id}`         | `VoucherController@update`    | Edit voucher      |
| PUT    | `/admin/vouchers/{id}/toggle`  | `VoucherController@toggle`    | Aktif/nonaktifkan |
| DELETE | `/admin/vouchers/{id}`         | `VoucherController@destroy`   | Hapus voucher     |
| GET    | `/admin/activity-logs`         | `ActivityLogController@adminIndex` | Audit trail user |

---

## ⭐ Fitur Baru (Role: `user`)

### Review & Rating
| Method | URI                       | Controller@Method         | Keterangan                |
|--------|---------------------------|---------------------------|---------------------------|
| POST   | `/cafe/{id}/review`       | `ReviewController@store`  | Submit/update review      |
| DELETE | `/review/{id}`            | `ReviewController@destroy`| Hapus review sendiri      |
| GET    | `/cafe/{id}/reviews`      | `ReviewController@getReviews` | Get reviews (JSON/JSON) |

### Favorite
| Method | URI                       | Controller@Method         | Keterangan                |
|--------|---------------------------|---------------------------|---------------------------|
| POST   | `/cafe/{id}/favorite`     | `FavoriteController@toggle` | Toggle favorite (AJAX)  |
| GET    | `/cafe/{id}/favorite/check` | `FavoriteController@check` | Cek status favorite    |
| GET    | `/favorit`                | `FavoriteController@index`  | List cafe favorit       |

### Voucher (Customer)
| Method | URI                  | Controller@Method              | Keterangan                  |
|--------|----------------------|--------------------------------|-----------------------------|
| POST   | `/voucher/validate`  | `VoucherController@validateVoucher` | Cek & hitung diskon (AJAX) |

### Notifikasi
| Method | URI                              | Controller@Method               | Keterangan              |
|--------|----------------------------------|---------------------------------|-------------------------|
| GET    | `/notifikasi`                    | `NotificationController@index`  | Halaman daftar          |
| GET    | `/api/notifications/latest`      | `NotificationController@latest` | Get 10 terbaru (JSON)   |
| GET    | `/api/notifications/unread-count`| `NotificationController@unreadCount` | Badge counter       |
| POST   | `/notifications/{id}/read`       | `NotificationController@markRead`   | Tandai dibaca       |
| POST   | `/notifications/read-all`        | `NotificationController@markAllRead` | Tandai semua       |
| DELETE | `/notifications/{id}`            | `NotificationController@destroy`    | Hapus 1 notifikasi |

### Activity Log
| Method | URI                  | Controller@Method              | Keterangan              |
|--------|----------------------|--------------------------------|-------------------------|
| GET    | `/activity-log`      | `ActivityLogController@index`  | Log aktivitas sendiri  |
| GET    | `/api/activity-stats`| `ActivityLogController@stats`  | Statistik untuk chart  |