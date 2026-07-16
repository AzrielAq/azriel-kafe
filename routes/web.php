<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController as AdminCtrl;

// Homepage — dengan search & filter
Route::get('/', function (Illuminate\Http\Request $request) {
    $query = DB::table('cafe')->where('status', 'approved');

    // Search by nama/deskripsi/alamat
    if ($search = trim((string) $request->query('q', ''))) {
        $like = '%' . $search . '%';
        $query->where(function ($q) use ($like) {
            $q->where('nama', 'like', $like)
              ->orWhere('deskripsi', 'like', $like)
              ->orWhere('alamat', 'like', $like);
        });
    }

    // Filter buka/tutup
    if ($request->query('status') === 'open') {
        $query->where('is_open', 1);
    } elseif ($request->query('status') === 'closed') {
        $query->where('is_open', 0);
    }

    // Sort
    $sort = $request->query('sort', 'default');
    switch ($sort) {
        case 'name_asc':
            $query->orderBy('nama', 'asc');
            break;
        case 'name_desc':
            $query->orderBy('nama', 'desc');
            break;
        case 'newest':
            $query->orderBy('created_at', 'desc');
            break;
        default:
            $query->orderBy('nama', 'asc');
    }

    $cafes = $query->get();

    return view('welcome', compact('cafes'));
})->name('home');

// Auth Routes
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Lupa Password (HARUS publik — user yang lupa password belum login!)
Route::get('/lupa-password', [\App\Http\Controllers\PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/lupa-password', [\App\Http\Controllers\PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [\App\Http\Controllers\PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [\App\Http\Controllers\PasswordResetController::class, 'reset'])->name('password.update');

// API route for QRIS polling (authenticated and scoped to the transaction)
Route::get('/api/transaksi/{id}/status', function ($id) {
    if (! Auth::check()) {
        return response()->json(['message' => 'Unauthenticated.'], 401);
    }

    $transaksi = DB::table('transaksi')
        ->where('id', $id)
        ->first();

    if (! $transaksi) {
        return response()->json(['status' => 'not_found'], 404);
    }

    $user = Auth::user();
    $canView = match ($user->role) {
        'admin'    => true,
        'user'     => (int) $transaksi->cust_id === (int) $user->id,
        'vendor'   => DB::table('cafe')->where('id', $transaksi->cafe_id)->where('vendor_id', $user->id)->exists(),
        'karyawan' => (string) $user->cafe_id === (string) $transaksi->cafe_id,
        default    => false,
    };

    if (! $canView) {
        return response()->json(['message' => 'Forbidden.'], 403);
    }

    $transaksi = DB::table('transaksi')
        ->join('users', 'transaksi.cust_id', '=', 'users.id')
        ->select('transaksi.*', 'users.name as nama_pelanggan')
        ->where('transaksi.id', $id)
        ->first();

    $detail = DB::table('transaksi_detail')
        ->join('menu', 'transaksi_detail.menu_id', '=', 'menu.id')
        ->select('transaksi_detail.*', 'menu.nama_menu')
        ->where('transaksi_detail.transaksi_id', $id)
        ->get();

    $cafe = DB::table('cafe')->where('id', $transaksi->cafe_id)->first();

    return response()->json([
        'status'    => $transaksi->status,
        'transaksi' => $transaksi,
        'detail'    => $detail,
        'cafe'      => $cafe,
    ]);
});

// Profil & Cart & Order Routes (Auth required)
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profil.index');
    Route::put('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profil.password');

    // Favorit Cafe
    Route::post('/cafe/{cafeId}/favorite', [\App\Http\Controllers\FavoriteController::class, 'toggle'])->name('favorite.toggle');
    Route::get('/cafe/{cafeId}/favorite/check', [\App\Http\Controllers\FavoriteController::class, 'check'])->name('favorite.check');
    Route::get('/favorit', [\App\Http\Controllers\FavoriteController::class, 'index'])->name('favorit.index');

    // Review
    Route::post('/cafe/{cafeId}/review', [\App\Http\Controllers\ReviewController::class, 'store'])->name('review.store');
    Route::delete('/review/{id}', [\App\Http\Controllers\ReviewController::class, 'destroy'])->name('review.destroy');
    Route::get('/cafe/{cafeId}/reviews', [\App\Http\Controllers\ReviewController::class, 'getReviews'])->name('review.list');

    // Voucher (Customer)
    Route::post('/voucher/validate', [\App\Http\Controllers\VoucherController::class, 'validateVoucher'])->name('voucher.validate');

    // Notifikasi
    Route::get('/notifikasi', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/api/notifications/latest', [\App\Http\Controllers\NotificationController::class, 'latest'])->name('api.notifications.latest');
    Route::get('/api/notifications/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('api.notifications.unread');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::delete('/notifications/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Activity Log
    Route::get('/activity-log', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-log.index');
    Route::get('/api/activity-stats', [\App\Http\Controllers\ActivityLogController::class, 'stats'])->name('api.activity.stats');

    // Cart (Per Cafe)
    Route::prefix('cafe/{cafe_id}/keranjang')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('cart.index');
        Route::post('/tambah', [CartController::class, 'add'])->name('cart.add');
        Route::put('/{menuId}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/{menuId}', [CartController::class, 'remove'])->name('cart.remove');
        Route::delete('/', [CartController::class, 'clear'])->name('cart.clear');
        Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    });

    // Orders
    Route::post('/pesanan', [OrderController::class, 'store'])->name('order.store');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('order.index');
    Route::get('/pesanan/{id}', [OrderController::class, 'show'])->name('order.show');
    Route::get('/pesanan/{id}/qris', [OrderController::class, 'qris'])->name('order.qris');
    Route::post('/pesanan/{id}/scan-qr', [OrderController::class, 'scanQr'])->name('order.scan-qr');
    Route::post('/pesanan/{id}/konfirmasi-selesai', [OrderController::class, 'konfirmasiSelesai'])->name('order.konfirmasi-selesai');
    Route::post('/pesanan/{id}/komplain', [OrderController::class, 'komplain'])->name('order.komplain');

    // Booking / Reservasi
    Route::post('/cafe/{cafe_id}/booking', [BookingController::class, 'store'])->name('booking.store');
});

// Cafe Detail Routes (Public)
Route::get('/cafe/{identifier}', function (Illuminate\Http\Request $request, $identifier) {
    // Try by ID first
    $cafe = DB::table('cafe')->where('id', $identifier)->where('status', 'approved')->first();

    // Fallback to name search for legacy links like 'kopi-kenangan'
    if (!$cafe) {
        $name = str_replace('-', ' ', $identifier);
        $cafe = DB::table('cafe')->where('nama', 'like', "%{$name}%")->where('status', 'approved')->first();
    }

    if (!$cafe) {
        abort(404, 'Cafe tidak ditemukan');
    }

    // Query menu dengan search & filter kategori
    $menuQuery = DB::table('menu')->where('cafe_id', $cafe->id);

    // Show all menu (termasuk habis) untuk filter, tapi default sembunyikan habis
    $showAll = $request->query('show_all') === '1';

    if ($search = trim((string) $request->query('q', ''))) {
        $like = '%' . $search . '%';
        $menuQuery->where(function ($q) use ($like) {
            $q->where('nama_menu', 'like', $like)
              ->orWhere('deskripsi', 'like', $like);
        });
    }

    if ($kategori = $request->query('kategori')) {
        $menuQuery->where('kategori', $kategori);
    }

    if (! $showAll) {
        $menuQuery->where('status', 'tersedia');
    }

    // Sort
    $sort = $request->query('sort', 'default');
    switch ($sort) {
        case 'price_asc':  $menuQuery->orderBy('harga', 'asc'); break;
        case 'price_desc': $menuQuery->orderBy('harga', 'desc'); break;
        case 'name_asc':   $menuQuery->orderBy('nama_menu', 'asc'); break;
        default:           $menuQuery->orderBy('nama_menu', 'asc');
    }

    $menus = $menuQuery->get();

    // Distinct kategori untuk filter chip
    $kategoris = DB::table('menu')
        ->where('cafe_id', $cafe->id)
        ->whereNotNull('kategori')
        ->where('kategori', '!=', '')
        ->distinct()
        ->pluck('kategori');

    $tables = DB::table('cafe_table')->where('cafe_id', $cafe->id)->orderBy('no_table')->get();
    $galeri = DB::table('gallery')->where('cafe_id', $cafe->id)->orderBy('created_at', 'desc')->get();

    return view('cafe.detail', compact('cafe', 'menus', 'tables', 'galeri', 'kategoris'));
})->name('cafe.detail');

// Admin Routes (Protected)
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminCtrl::class, 'index'])->name('admin.admin-dashboard');
    Route::get('/cafe/{id}', [AdminCtrl::class, 'cafeDetail'])->name('admin.cafe.detail');
    Route::put('/cafe/{id}/approve', [AdminCtrl::class, 'approveCafe'])->name('admin.cafe.approve');
    Route::put('/cafe/{id}/reject', [AdminCtrl::class, 'rejectCafe'])->name('admin.cafe.reject');
    Route::put('/user/{id}/toggle-status', [AdminCtrl::class, 'toggleUserStatus'])->name('admin.user.toggle-status');
    Route::put('/report/{id}/update-status', [AdminCtrl::class, 'updateReportStatus'])->name('admin.report.update-status');

    // Voucher Management
    Route::get('/vouchers', [\App\Http\Controllers\VoucherController::class, 'adminIndex'])->name('admin.vouchers.index');
    Route::post('/vouchers', [\App\Http\Controllers\VoucherController::class, 'store'])->name('admin.vouchers.store');
    Route::put('/vouchers/{id}', [\App\Http\Controllers\VoucherController::class, 'update'])->name('admin.vouchers.update');
    Route::put('/vouchers/{id}/toggle', [\App\Http\Controllers\VoucherController::class, 'toggle'])->name('admin.vouchers.toggle');
    Route::delete('/vouchers/{id}', [\App\Http\Controllers\VoucherController::class, 'destroy'])->name('admin.vouchers.destroy');

    // Activity Logs (admin only)
    Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'adminIndex'])->name('admin.activity-logs');
});

// Vendor Routes (Protected)
Route::middleware(['auth', 'active', 'role:vendor'])->prefix('vendor')->group(function () {
    Route::get('/setup', [VendorController::class, 'setup'])->name('vendor.setup');
    Route::post('/setup', [VendorController::class, 'storeSetup'])->name('vendor.setup.store');
    Route::get('/dashboard', [VendorController::class, 'index'])->name('vendor.dashboard');

    // Menu
    Route::get('/menu', [VendorController::class, 'menuIndex'])->name('vendor.menu.index');
    Route::post('/menu', [VendorController::class, 'storeMenu'])->name('vendor.menu.store');
    Route::put('/menu/{id}', [VendorController::class, 'updateMenu'])->name('vendor.menu.update');
    Route::delete('/menu/{id}', [VendorController::class, 'destroyMenu'])->name('vendor.menu.destroy');

    // Pesanan
    Route::get('/pesanan', [VendorController::class, 'pesananIndex'])->name('vendor.pesanan.index');
    Route::get('/pesanan/{id}', [VendorController::class, 'pesananDetail'])->name('vendor.pesanan.detail');
    Route::put('/pesanan/{id}/status', [VendorController::class, 'updatePesananStatus'])->name('vendor.pesanan.update-status');
    Route::get('/pesanan/{id}/qris', [VendorController::class, 'tampilkanQris'])->name('vendor.pesanan.qris');

    // Booking
    Route::get('/booking', [VendorController::class, 'bookingIndex'])->name('vendor.booking.index');
    Route::put('/booking/{id}/status', [VendorController::class, 'updateBookingStatus'])->name('vendor.booking.update-status');

    // Profil
    Route::get('/profil', [VendorController::class, 'profilIndex'])->name('vendor.profil.index');
    Route::put('/profil', [VendorController::class, 'updateProfil'])->name('vendor.profil.update');

    // Galeri
    Route::get('/galeri', [VendorController::class, 'galeriIndex'])->name('vendor.galeri.index');
    Route::put('/galeri/fasilitas', [VendorController::class, 'updateFasilitas'])->name('vendor.galeri.fasilitas');
    Route::post('/galeri', [VendorController::class, 'storeGaleri'])->name('vendor.galeri.store');
    Route::delete('/galeri/{id}', [VendorController::class, 'destroyGaleri'])->name('vendor.galeri.destroy');

    // Toggle Status Buka/Tutup
    Route::post('/cafe/toggle-status', [VendorController::class, 'toggleStatus'])->name('vendor.cafe.toggle-status');

    // Manajemen Meja
    Route::get('/meja', [VendorController::class, 'mejaIndex'])->name('vendor.meja.index');
    Route::post('/meja', [VendorController::class, 'mejaStore'])->name('vendor.meja.store');
    Route::put('/meja/{id}', [VendorController::class, 'mejaUpdate'])->name('vendor.meja.update');
    Route::delete('/meja/{id}', [VendorController::class, 'mejaDestroy'])->name('vendor.meja.destroy');
});

// Karyawan Routes (Protected) — role: karyawan
Route::middleware(['auth', 'active', 'role:karyawan'])->prefix('karyawan')->group(function () {
    Route::get('/', [\App\Http\Controllers\KaryawanController::class, 'dashboard'])->name('karyawan.dashboard');

    // Pesanan
    Route::get('/pesanan', [\App\Http\Controllers\KaryawanController::class, 'pesananIndex'])->name('karyawan.pesanan.index');
    Route::get('/pesanan/{id}', [\App\Http\Controllers\KaryawanController::class, 'pesananDetail'])->name('karyawan.pesanan.detail');
    Route::put('/pesanan/{id}/status', [\App\Http\Controllers\KaryawanController::class, 'updatePesananStatus'])->name('karyawan.pesanan.update-status');
    Route::get('/pesanan/{id}/qris', [\App\Http\Controllers\KaryawanController::class, 'tampilkanQris'])->name('karyawan.pesanan.qris');
});