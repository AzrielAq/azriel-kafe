<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class NotificationHelper
{
    /**
     * Kirim notifikasi ke user tertentu.
     */
    public static function send(
        int $userId,
        string $tipe,
        string $judul,
        string $pesan,
        string $icon = 'bell',
        string $warna = 'primary',
        ?string $link = null
    ): Notification {
        return Notification::create([
            'user_id' => $userId,
            'tipe'    => $tipe,
            'judul'   => $judul,
            'pesan'   => $pesan,
            'icon'    => $icon,
            'warna'   => $warna,
            'link'    => $link,
            'is_read' => false,
        ]);
    }

    /**
     * Notifikasi saat status pesanan berubah.
     */
    public static function orderStatusChanged(int $userId, string $orderCode, string $status, string $transaksiId): void
    {
        $config = [
            'Masuk'         => ['icon' => 'receipt',                'warna' => 'primary',  'judul' => 'Pesanan Diterima'],
            'Dibayar'       => ['icon' => 'money-bill-wave',        'warna' => 'info',     'judul' => 'Pembayaran Berhasil'],
            'Diproses'      => ['icon' => 'blender',                'warna' => 'warning',  'judul' => 'Pesanan Sedang Diproses'],
            'Siap Diambil'  => ['icon' => 'check-circle',           'warna' => 'success',  'judul' => 'Pesanan Siap Diambil!'],
            'Selesai'       => ['icon' => 'star',                   'warna' => 'success',  'judul' => 'Pesanan Selesai'],
            'Komplain'      => ['icon' => 'exclamation-triangle',   'warna' => 'danger',   'judul' => 'Komplain Diterima'],
        ];

        $info = $config[$status] ?? $config['Masuk'];

        $pesan = match ($status) {
            'Masuk'        => "Pesanan {$orderCode} telah kami terima dan menunggu pembayaran.",
            'Dibayar'      => "Pembayaran untuk pesanan {$orderCode} berhasil. Pesanan akan segera diproses.",
            'Diproses'     => "Pesanan {$orderCode} sedang dibuat oleh barista kami. Mohon ditunggu.",
            'Siap Diambil' => "Pesanan {$orderCode} sudah siap! Silakan diambil di counter.",
            'Selesai'      => "Pesanan {$orderCode} telah selesai. Terima kasih! Jangan lupa kasih rating ya.",
            'Komplain'     => "Komplain untuk pesanan {$orderCode} kami terima. Tim akan menghubungi Anda.",
            default        => "Status pesanan {$orderCode} berubah menjadi {$status}.",
        };

        self::send(
            $userId,
            'pesanan',
            $info['judul'],
            $pesan,
            $info['icon'],
            $info['warna'],
            route('order.show', $transaksiId)
        );
    }

    /**
     * Notifikasi booking untuk user.
     */
    public static function bookingStatusChanged(int $userId, string $status, string $bookingId, string $cafeName): void
    {
        $config = [
            'pending'   => ['icon' => 'clock',         'warna' => 'warning', 'judul' => 'Booking Menunggu Konfirmasi'],
            'confirmed' => ['icon' => 'check-circle',  'warna' => 'success', 'judul' => 'Booking Dikonfirmasi'],
            'completed' => ['icon' => 'star',          'warna' => 'success', 'judul' => 'Booking Selesai'],
            'cancelled' => ['icon' => 'times-circle',  'warna' => 'danger',  'judul' => 'Booking Dibatalkan'],
        ];

        $info = $config[$status] ?? $config['pending'];
        $pesan = "Booking Anda di {$cafeName}: " . ucfirst($status);

        self::send(
            $userId,
            'booking',
            $info['judul'],
            $pesan,
            $info['icon'],
            $info['warna'],
            '/profil#booking'
        );
    }

    /**
     * Hitung notifikasi belum dibaca.
     */
    public static function unreadCount(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }
}