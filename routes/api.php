<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CafeController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\VoucherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API Routes — JakBar Cafe Hub
|--------------------------------------------------------------------------
|
| Prefix: /api/*
| Auth: Bearer token (Sanctum)
| Format response: JSON
|
| HP/mobile client cukup:
|   1. POST /api/auth/login → dapat token
|   2. Pakai token di header: Authorization: Bearer <token>
|
*/

// ============================================================
// PUBLIC ENDPOINTS (tanpa token)
// ============================================================

Route::get('/health', function () {
    return response()->json([
        'status'  => 'ok',
        'service' => 'JakBar Cafe Hub API',
        'version' => '1.0.0',
        'time'    => now()->toIso8601String(),
    ]);
});

// Auth
Route::prefix('auth')->group(function () {
    Route::post('/login',    [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Cafe public listing
Route::prefix('cafes')->group(function () {
    Route::get('/',         [CafeController::class, 'index']);
    Route::get('/tags',     [CafeController::class, 'tags']);
    Route::get('/{id}',         [CafeController::class, 'show']);
    Route::get('/{id}/menu',    [CafeController::class, 'menu']);
    Route::get('/{id}/reviews', [CafeController::class, 'reviews']);
    Route::get('/{id}/gallery', [CafeController::class, 'gallery']);
    Route::get('/{id}/tables',  [CafeController::class, 'tables']);
});

// Voucher (validation bisa tanpa token, untuk test di cart page)
Route::prefix('vouchers')->group(function () {
    Route::get('/',             [VoucherController::class, 'index']);
    Route::post('/validate',    [VoucherController::class, 'validate']);
});

// ============================================================
// PROTECTED ENDPOINTS (perlu token Sanctum)
// ============================================================

Route::middleware('auth:sanctum')->group(function () {

    // Auth management
    Route::prefix('auth')->group(function () {
        Route::post('/logout',     [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);
        Route::post('/refresh',    [AuthController::class, 'refresh']);
        Route::get('/me',          [AuthController::class, 'me']);
    });

    // Bookings
    Route::prefix('bookings')->group(function () {
        Route::get('/',                  [BookingController::class, 'index']);
        Route::post('/',                 [BookingController::class, 'store']);
        Route::get('/{id}',              [BookingController::class, 'show']);
        Route::post('/{id}/cancel',      [BookingController::class, 'cancel']);
    });

    // Orders
    Route::prefix('orders')->group(function () {
        Route::get('/',                  [OrderController::class, 'index']);
        Route::post('/',                 [OrderController::class, 'store']);
        Route::get('/{id}',              [OrderController::class, 'show']);
        Route::post('/{id}/pay',         [OrderController::class, 'pay']);
        Route::post('/{id}/confirm',     [OrderController::class, 'confirm']);
    });

    // Profile
    Route::get('/favorites',                  [ProfileController::class, 'favoritesIndex']);
    Route::post('/favorites',                 [ProfileController::class, 'favoritesStore']);
    Route::delete('/favorites/{cafeId}',      [ProfileController::class, 'favoritesDestroy']);

    // Notifications
    Route::get('/notifications',                  [ProfileController::class, 'notificationsIndex']);
    Route::post('/notifications/{id}/read',       [ProfileController::class, 'notificationMarkRead']);
    Route::post('/notifications/read-all',        [ProfileController::class, 'notificationMarkAllRead']);

    // Reviews
    Route::post('/reviews',        [ProfileController::class, 'reviewStore']);
    Route::delete('/reviews/{id}', [ProfileController::class, 'reviewDestroy']);

    // Activity logs
    Route::get('/activity-logs', [ProfileController::class, 'activityLogs']);
});
