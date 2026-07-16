<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Helpers\ActivityLogger;
use App\Helpers\NotificationHelper;

/**
 * Controller khusus untuk role 'karyawan'.
 *
 * Hak akses karyawan:
 * - Lihat pesanan masuk cafe tempat mereka bekerja
 * - Update status pesanan (Diproses → Siap Diambil)
 * - Tampilkan QRIS untuk konfirmasi pembayaran
 * - Lihat statistik penjualan sederhana
 *
 * Batasan:
 * - Tidak bisa edit profil cafe
 * - Tidak bisa manage menu
 * - Tidak bisa manage meja/booking
 * - Hanya akses cafe tempat mereka terikat (cafe_id di users)
 */
class KaryawanController extends Controller
{
    /**
     * Helper: ambil data cafe tempat karyawan bekerja.
     * Kembalikan null + abort 403 jika karyawan tidak terikat ke cafe manapun.
     */
    protected function getCafeForKaryawan()
    {
        $user = Auth::user();
        if ($user->role !== 'karyawan' || empty($user->cafe_id)) {
            abort(403, 'Anda belum terikat pada cafe manapun. Hubungi admin/vendor.');
        }
        $cafe = DB::table('cafe')->where('id', $user->cafe_id)->where('status', 'approved')->first();
        if (! $cafe) {
            abort(404, 'Cafe tidak ditemukan atau belum disetujui.');
        }
        return $cafe;
    }

    /**
     * Dashboard karyawan: ringkasan pesanan & aksi cepat.
     */
    public function dashboard()
    {
        $cafe  = $this->getCafeForKaryawan();
        $today = now()->toDateString();

        // Statistik pesanan hari ini
        $stats = [
            'pesanan_baru'    => DB::table('transaksi')->where('cafe_id', $cafe->id)->where('status', 'Masuk')->count(),
            'siap_diproses'   => DB::table('transaksi')->where('cafe_id', $cafe->id)->where('status', 'Dibayar')->count(),
            'sedang_diproses' => DB::table('transaksi')->where('cafe_id', $cafe->id)->where('status', 'Diproses')->count(),
            'siap_diambil'    => DB::table('transaksi')->where('cafe_id', $cafe->id)->where('status', 'Siap Diambil')->count(),
            'selesai_hari_ini'=> DB::table('transaksi')->where('cafe_id', $cafe->id)->where('status', 'Selesai')->whereDate('updated_at', $today)->count(),
            'pendapatan_hari_ini' => DB::table('transaksi')->where('cafe_id', $cafe->id)->where('status', 'Selesai')->whereDate('updated_at', $today)->sum('total_harga'),
        ];

        // Pesanan terbaru yang perlu ditangani (status Masuk, Dibayar, Diproses)
        $pesananAktif = DB::table('transaksi')
            ->join('users', 'transaksi.cust_id', '=', 'users.id')
            ->select('transaksi.*', 'users.name as nama_pelanggan', 'users.email as email_pelanggan')
            ->where('transaksi.cafe_id', $cafe->id)
            ->whereIn('transaksi.status', ['Masuk', 'Dibayar', 'Diproses'])
            ->orderBy('transaksi.tgl', 'desc')
            ->limit(10)
            ->get();

        return view('karyawan.dashboard', compact('cafe', 'stats', 'pesananAktif'));
    }

    /**
     * Daftar semua pesanan untuk cafe karyawan.
     */
    public function pesananIndex(Request $request)
    {
        $cafe = $this->getCafeForKaryawan();

        $query = DB::table('transaksi')
            ->join('users', 'transaksi.cust_id', '=', 'users.id')
            ->select('transaksi.*', 'users.name as nama_pelanggan', 'users.email as email_pelanggan')
            ->where('transaksi.cafe_id', $cafe->id);

        // Filter status
        if ($status = $request->query('status')) {
            $query->where('transaksi.status', $status);
        }

        $pesanan = $query->orderBy('transaksi.tgl', 'desc')->paginate(20)->withQueryString();

        return view('karyawan.pesanan.index', compact('cafe', 'pesanan'));
    }

    /**
     * Detail satu pesanan.
     */
    public function pesananDetail($id)
    {
        $cafe = $this->getCafeForKaryawan();

        $transaksi = DB::table('transaksi')
            ->join('users', 'transaksi.cust_id', '=', 'users.id')
            ->select('transaksi.*', 'users.name as nama_pelanggan', 'users.email as email_pelanggan')
            ->where('transaksi.id', $id)
            ->where('transaksi.cafe_id', $cafe->id)
            ->first();

        if (! $transaksi) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        $detail = DB::table('transaksi_detail')
            ->join('menu', 'transaksi_detail.menu_id', '=', 'menu.id')
            ->select('transaksi_detail.*', 'menu.nama_menu', 'menu.gambar')
            ->where('transaksi_detail.transaksi_id', $id)
            ->get();

        return view('karyawan.pesanan.detail', compact('cafe', 'transaksi', 'detail'));
    }

    /**
     * Update status pesanan oleh karyawan.
     *
     * Alur yang diizinkan:
     * - Masuk      → Dibayar     (setelah scan QRIS sukses / pembayaran cash diterima)
     * - Dibayar    → Diproses    (setelah karyawan mulai proses)
     * - Diproses   → Siap Diambil (setelah pesanan siap)
     */
    public function updatePesananStatus(Request $request, $id)
    {
        $cafe = $this->getCafeForKaryawan();

        $validated = $request->validate([
            'status' => 'required|in:Dibayar,Diproses,Siap Diambil',
        ], [
            'status.in' => 'Status tidak valid. Karyawan hanya dapat mengubah ke: Dibayar, Diproses, atau Siap Diambil.',
        ]);

        $transaksi = DB::table('transaksi')
            ->where('id', $id)
            ->where('cafe_id', $cafe->id)
            ->first();

        if (! $transaksi) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        // Validasi alur status
        $allowed = [
            'Masuk'        => ['Dibayar'],
            'Dibayar'      => ['Diproses'],
            'Diproses'     => ['Siap Diambil'],
        ];

        if (! isset($allowed[$transaksi->status]) || ! in_array($validated['status'], $allowed[$transaksi->status], true)) {
            return back()->with('error', "Tidak bisa mengubah status dari '{$transaksi->status}' ke '{$validated['status']}'. Silakan ikuti alur yang benar.");
        }

        $updateData = [
            'status'     => $validated['status'],
            'updated_at' => now(),
        ];

        if ($validated['status'] === 'Dibayar' && empty($transaksi->waktu_pembayaran)) {
            $updateData['waktu_pembayaran'] = now();
        }

        DB::table('transaksi')->where('id', $id)->update($updateData);

        ActivityLogger::log(
            'update_order_status',
            'App\\Models\\Transaksi',
            $id,
            'Status ' . $transaksi->order_code . ': ' . $transaksi->status . ' → ' . $validated['status']
        );

        if ($transaksi->status !== $validated['status']) {
            NotificationHelper::orderStatusChanged(
                $transaksi->cust_id,
                $transaksi->order_code,
                $validated['status'],
                $id
            );
        }

        return back()->with('success', "Status pesanan berhasil diubah menjadi '{$validated['status']}'.");
    }

    /**
     * Tampilkan QRIS untuk konfirmasi pembayaran (sama dengan vendor).
     */
    public function tampilkanQris($id)
    {
        $cafe = $this->getCafeForKaryawan();

        $transaksi = DB::table('transaksi')
            ->where('id', $id)
            ->where('cafe_id', $cafe->id)
            ->first();

        if (! $transaksi || $transaksi->channel_pembayaran !== 'qris') {
            abort(404, 'QRIS tidak tersedia untuk pesanan ini.');
        }

        $detail = DB::table('transaksi_detail')
            ->join('menu', 'transaksi_detail.menu_id', '=', 'menu.id')
            ->select('transaksi_detail.*', 'menu.nama_menu')
            ->where('transaksi_detail.transaksi_id', $id)
            ->get();

        return view('karyawan.pesanan.qris', compact('cafe', 'transaksi', 'detail'));
    }
}