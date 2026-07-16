<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use App\Models\ActivityLog;

class ActivityLogger
{
    /**
     * Catat aktivitas user.
     */
    public static function log(
        string $action,
        ?string $subjectType = null,
        ?string $subjectId = null,
        ?string $description = null
    ): ?ActivityLog {
        $userId = Auth::id();

        return ActivityLog::create([
            'user_id'      => $userId,
            'action'       => $action,
            'subject_type' => $subjectType,
            'subject_id'   => $subjectId,
            'description'  => $description,
            'ip_address'   => Request::ip(),
            'user_agent'   => substr((string) Request::userAgent(), 0, 500),
        ]);
    }

    /**
     * Log login user.
     */
    public static function login(int $userId): void
    {
        ActivityLog::create([
            'user_id'      => $userId,
            'action'       => 'login',
            'description'  => 'User berhasil login',
            'ip_address'   => Request::ip(),
            'user_agent'   => substr((string) Request::userAgent(), 0, 500),
        ]);
    }

    /**
     * Log logout.
     */
    public static function logout(int $userId): void
    {
        ActivityLog::create([
            'user_id'      => $userId,
            'action'       => 'logout',
            'description'  => 'User logout',
            'ip_address'   => Request::ip(),
            'user_agent'   => substr((string) Request::userAgent(), 0, 500),
        ]);
    }

    /**
     * Mapping icon untuk activity.
     */
    public static function getActionIcon(string $action): string
    {
        return match ($action) {
            'login', 'logout'            => 'right-to-bracket',
            'register'                   => 'user-plus',
            'create_order'               => 'cart-plus',
            'update_order_status'        => 'pen-to-square',
            'cancel_order'               => 'ban',
            'create_booking'             => 'calendar-plus',
            'update_booking_status'      => 'calendar-check',
            'create_review'              => 'star',
            'add_favorite'               => 'heart',
            'remove_favorite'            => 'heart-crack',
            'use_voucher'                => 'tag',
            'create_complaint'           => 'triangle-exclamation',
            default                      => 'circle-dot',
        };
    }

    /**
     * Mapping warna badge untuk activity.
     */
    public static function getActionColor(string $action): string
    {
        return match ($action) {
            'login', 'register',
            'create_order', 'create_booking',
            'add_favorite', 'create_review' => 'success',
            'logout', 'update_order_status',
            'update_booking_status'         => 'primary',
            'cancel_order', 'remove_favorite'=> 'secondary',
            'create_complaint'               => 'danger',
            'use_voucher'                    => 'warning',
            default                          => 'primary',
        };
    }

    /**
     * Label Indonesia untuk action.
     */
    public static function getActionLabel(string $action): string
    {
        return match ($action) {
            'login'                  => 'Login',
            'logout'                 => 'Logout',
            'register'               => 'Registrasi',
            'create_order'           => 'Buat Pesanan',
            'update_order_status'    => 'Update Status Pesanan',
            'cancel_order'           => 'Batalkan Pesanan',
            'create_booking'         => 'Buat Booking',
            'update_booking_status'  => 'Update Status Booking',
            'create_review'          => 'Beri Review',
            'add_favorite'           => 'Tambah Favorit',
            'remove_favorite'        => 'Hapus Favorit',
            'use_voucher'            => 'Pakai Voucher',
            'create_complaint'       => 'Buat Komplain',
            default                  => ucfirst(str_replace('_', ' ', $action)),
        };
    }
}