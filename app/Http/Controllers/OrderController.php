<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class OrderController extends Controller
{
    /**
     * PERBAIKAN: Validasi UUID sederhana (format 36 char hex+dash).
     * Cafe_id di DB adalah CHAR(36) UUID.
     */
    protected function isValidUuid(string $value): bool
    {
        return (bool) preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $value);
    }

    /**
     * Buat pesanan baru dari checkout.
     *
     * PERBAIKAN:
     * - Validasi role user (hanya 'user' yang boleh checkout).
     * - Validasi cafe exists, approved, dan is_open.
     * - Validasi setiap menu di cart masih tersedia & milik cafe tersebut.
     * - Validasi qty > 0 untuk setiap item.
     * - Hitung ulang total dari database (bukan dari session) untuk mencegah manipulasi harga.
     * - Wrap dalam DB transaction agar atomic.
     * - Generate order_code yang unik dan aman (tidak bentrok).
     */
    public function store(Request $request)
    {
        // Hanya user biasa (bukan vendor/admin) yang boleh buat pesanan
        if (! Auth::check() || Auth::user()->role !== 'user') {
            abort(403, 'Hanya pelanggan yang dapat membuat pesanan.');
        }

        $validated = $request->validate([
            'channel_pembayaran' => 'required|in:cash,qris',
            'cafe_id'            => 'required|string|size:36',
            'voucher_id'         => 'nullable|integer|exists:vouchers,id',
        ], [
            'channel_pembayaran.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'channel_pembayaran.in'       => 'Metode pembayaran tidak valid.',
            'cafe_id.required'            => 'Cafe tidak valid.',
            'voucher_id.exists'           => 'Voucher tidak valid.',
        ]);

        $cafe_id   = $validated['cafe_id'];
        $voucherId = $validated['voucher_id'] ?? null;

        // Validasi format UUID
        if (! $this->isValidUuid($cafe_id)) {
            return back()->with('error', 'ID cafe tidak valid.');
        }

        $cart = session()->get("cart.{$cafe_id}", []);
        if (empty($cart)) {
            return redirect()->route('cart.index', ['cafe_id' => $cafe_id])
                ->with('error', 'Keranjang kosong!');
        }

        // PERBAIKAN: Cek cafe exists, approved, dan buka
        $cafe = DB::table('cafe')->where('id', $cafe_id)->first();
        if (! $cafe) {
            return back()->with('error', 'Cafe tidak ditemukan.');
        }
        if ($cafe->status !== 'approved') {
            return back()->with('error', 'Cafe belum disetujui oleh admin.');
        }
        if (empty($cafe->is_open)) {
            return redirect()->route('cafe.detail', ['identifier' => $cafe->id])
                ->with('error', 'Cafe sedang tutup. Tidak dapat membuat pesanan.');
        }

        // PERBAIKAN: Validasi SEMUA item di cart, hitung ulang harga dari DB
        $menuIds = collect($cart)->pluck('menu_id')->all();
        $menus   = DB::table('menu')
            ->whereIn('id', $menuIds)
            ->where('cafe_id', $cafe_id) // pastikan menu milik cafe yang benar
            ->get()
            ->keyBy('id');

        $items   = [];
        $total   = 0;

        foreach ($cart as $key => $item) {
            $menu = $menus[$item['menu_id']] ?? null;

            // Menu dihapus / bukan milik cafe ini
            if (! $menu) {
                // Hapus item invalid dari cart
                unset($cart[$key]);
                session()->put("cart.{$cafe_id}", $cart);
                return back()->with('error', 'Salah satu menu di keranjang sudah tidak tersedia. Silakan periksa ulang.');
            }

            // Menu habis
            if (($menu->status ?? 'tersedia') !== 'tersedia') {
                unset($cart[$key]);
                session()->put("cart.{$cafe_id}", $cart);
                return back()->with('error', '"' . $menu->nama_menu . '" sedang tidak tersedia. Silakan hapus dari keranjang.');
            }

            // Qty minimal 1, maksimal 99 (anti-spam)
            $qty = (int) ($item['jumlah'] ?? 0);
            if ($qty < 1) {
                unset($cart[$key]);
                session()->put("cart.{$cafe_id}", $cart);
                continue;
            }
            if ($qty > 99) {
                return back()->with('error', 'Jumlah "' . $menu->nama_menu . '" tidak boleh lebih dari 99.');
            }

            // PERBAIKAN: Harga diambil dari database, BUKAN dari session
            $subtotal = (float) $menu->harga * $qty;
            $total   += $subtotal;

            $items[] = [
                'menu_id'             => $menu->id,
                'jumlah'              => $qty,
                'harga_saat_transaksi'=> (float) $menu->harga,
                'subtotal'            => $subtotal,
            ];
        }

        if (empty($items)) {
            return redirect()->route('cart.index', ['cafe_id' => $cafe_id])
                ->with('error', 'Keranjang kosong atau semua item tidak valid.');
        }

        // Apply voucher jika ada
        $diskon = 0;
        $voucher = null;
        if ($voucherId) {
            $voucher = \App\Models\Voucher::find($voucherId);
            if ($voucher && $voucher->isUsable()) {
                if ($voucher->cafe_id && $voucher->cafe_id !== $cafe_id) {
                    return back()->with('error', 'Voucher tidak berlaku untuk cafe ini.');
                }
                if ($total < $voucher->min_transaksi) {
                    return back()->with('error', 'Minimum transaksi untuk voucher ini: Rp ' . number_format($voucher->min_transaksi, 0, ',', '.'));
                }
                // Cek sudah pernah pakai
                $usedCount = \App\Models\VoucherUsage::where('voucher_id', $voucher->id)
                    ->where('user_id', Auth::id())
                    ->count();
                if ($usedCount >= 1) {
                    return back()->with('error', 'Anda sudah pernah menggunakan voucher ini.');
                }
                $diskon = $voucher->calculateDiscount($total);
            } else {
                return back()->with('error', 'Voucher sudah tidak berlaku.');
            }
        }

        $totalSetelahDiskon = $total - $diskon;

        // Generate order_code unik (loop sampai dapat yang belum dipakai)
        $orderCode = $this->generateUniqueOrderCode($cafe_id);

        $transaksiId = null;

        // PERBAIKAN: DB transaction untuk atomicity
        try {
            DB::transaction(function () use (&$transaksiId, $cafe, $orderCode, $validated, $total, $items, $voucher, $diskon, $totalSetelahDiskon) {
                $transaksiId = Str::uuid()->toString();

                DB::table('transaksi')->insert([
                    'id'                 => $transaksiId,
                    'order_code'         => $orderCode,
                    'cafe_id'            => $cafe->id,
                    'cust_id'            => Auth::id(),
                    'channel_pembayaran' => $validated['channel_pembayaran'],
                    'voucher_id'         => $voucher?->id,
                    'diskon'             => $diskon,
                    'tgl'                => now(),
                    'status'             => 'Masuk',
                    'total_harga'        => $totalSetelahDiskon, // total yang dibayar (setelah diskon)
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);

                // Bulk insert detail
                $now = now();
                $rows = array_map(fn ($i) => [
                    'transaksi_id'         => $transaksiId,
                    'menu_id'              => $i['menu_id'],
                    'jumlah'               => $i['jumlah'],
                    'harga_saat_transaksi' => $i['harga_saat_transaksi'],
                    'created_at'           => $now,
                    'updated_at'           => $now,
                ], $items);

                DB::table('transaksi_detail')->insert($rows);

                // Catat penggunaan voucher
                if ($voucher) {
                    \App\Models\VoucherUsage::create([
                        'voucher_id'    => $voucher->id,
                        'user_id'       => Auth::id(),
                        'transaksi_id'  => $transaksiId,
                        'nilai_diskon'  => $diskon,
                    ]);
                    // Increment terpakai
                    $voucher->increment('terpakai');
                }

                // Log activity
                \App\Helpers\ActivityLogger::log(
                    'create_order',
                    'App\Models\Transaksi',
                    $transaksiId,
                    'Pesanan ' . $orderCode . ' di ' . $cafe->nama . ' (Rp ' . number_format($totalSetelahDiskon, 0, ',', '.') . ')'
                );

                // Kirim notifikasi ke customer
                \App\Helpers\NotificationHelper::orderStatusChanged(
                    Auth::id(),
                    $orderCode,
                    'Masuk',
                    $transaksiId
                );
            });
        } catch (Throwable $e) {
            Log::error('Gagal membuat transaksi: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'cafe_id' => $cafe_id,
                'cart'    => $cart,
            ]);
            return back()->with('error', 'Terjadi kesalahan saat membuat pesanan. Silakan coba lagi.');
        }

        // Kosongkan keranjang HANYA setelah transaksi sukses
        session()->forget("cart.{$cafe_id}");

        if ($validated['channel_pembayaran'] === 'qris') {
            return redirect()->route('order.qris', $transaksiId)
                ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran QRIS.');
        }

        return redirect()->route('order.show', $transaksiId)
            ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran di kasir.');
    }

    /**
     * Generate order_code yang unik per cafe.
     * Format: XXNN (2 huruf random + 2 digit counter), max 100/c Cafe/hari ini.
     * Fallback ke UUID prefix jika bentrok berkepanjangan.
     */
    protected function generateUniqueOrderCode(string $cafeId): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ'; // tanpa I, O supaya tidak ambigu

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $prefix  = $chars[random_int(0, strlen($chars) - 1)] . $chars[random_int(0, strlen($chars) - 1)];
            $counter = DB::table('transaksi')->where('cafe_id', $cafeId)->count() + 1 + $attempt;
            $code    = $prefix . str_pad((string) min($counter, 99), 2, '0', STR_PAD_LEFT);

            $exists = DB::table('transaksi')->where('cafe_id', $cafeId)->where('order_code', $code)->exists();
            if (! $exists) {
                return $code;
            }
        }

        // Fallback absolut (sangat jarang): pakai 8 char pertama UUID
        return strtoupper(Str::random(8));
    }

    /**
     * Halaman Fake QRIS Scan.
     */
    public function qris($id)
    {
        if (! $this->isValidUuid($id)) {
            abort(404);
        }

        $transaksi = DB::table('transaksi')
            ->where('id', $id)
            ->where('cust_id', Auth::id())
            ->where('channel_pembayaran', 'qris')
            ->first();
        if (! $transaksi) abort(403, 'Akses tidak diizinkan.');

        $detail = DB::table('transaksi_detail')
            ->join('menu', 'transaksi_detail.menu_id', '=', 'menu.id')
            ->select('transaksi_detail.*', 'menu.nama_menu')
            ->where('transaksi_detail.transaksi_id', $id)
            ->get();

        return view('user.qris', compact('transaksi', 'detail'));
    }

    /**
     * Proses "Scan QR" → Update status Dibayar.
     * Hanya bisa dilakukan sekali (idempotent).
     */
    public function scanQr(Request $request, $id)
    {
        if (! $this->isValidUuid($id)) {
            return response()->json(['success' => false, 'message' => 'ID transaksi tidak valid.'], 400);
        }

        $transaksi = DB::table('transaksi')->where('id', $id)->where('cust_id', Auth::id())->first();

        if (! $transaksi) {
            return response()->json(['success' => false, 'message' => 'Transaksi tidak ditemukan.'], 404);
        }

        if ($transaksi->channel_pembayaran !== 'qris') {
            return response()->json(['success' => false, 'message' => 'Pesanan ini menggunakan pembayaran tunai.'], 422);
        }

        if ($transaksi->status === 'Dibayar') {
            return response()->json(['success' => false, 'message' => 'Transaksi sudah dibayar sebelumnya.']);
        }

        if ($transaksi->status !== 'Masuk') {
            return response()->json(['success' => false, 'message' => 'Transaksi tidak dalam status yang dapat dibayar.']);
        }

        // Update bersyarat agar dua request scan bersamaan tetap idempotent.
        $updated = DB::table('transaksi')
            ->where('id', $id)
            ->where('cust_id', Auth::id())
            ->where('status', 'Masuk')
            ->update([
                'status'           => 'Dibayar',
                'waktu_pembayaran' => now(),
                'updated_at'       => now(),
            ]);

        if ($updated === 0) {
            return response()->json(['success' => false, 'message' => 'Transaksi sudah diproses atau tidak dapat dibayar.'], 409);
        }

        \App\Helpers\ActivityLogger::log(
            'update_order_status',
            'App\\Models\\Transaksi',
            $id,
            'Pembayaran QRIS untuk pesanan ' . $transaksi->order_code . ' berhasil dikonfirmasi'
        );
        \App\Helpers\NotificationHelper::orderStatusChanged(
            Auth::id(),
            $transaksi->order_code,
            'Dibayar',
            $id
        );

        $detail = DB::table('transaksi_detail')
            ->join('menu', 'transaksi_detail.menu_id', '=', 'menu.id')
            ->select('transaksi_detail.*', 'menu.nama_menu')
            ->where('transaksi_detail.transaksi_id', $id)
            ->get();

        $transaksiUpdated = DB::table('transaksi')
            ->join('users', 'transaksi.cust_id', '=', 'users.id')
            ->select('transaksi.*', 'users.name as nama_pelanggan')
            ->where('transaksi.id', $id)
            ->first();

        $cafe = DB::table('cafe')->where('id', $transaksi->cafe_id)->first();

        return response()->json([
            'success'   => true,
            'message'   => 'Pembayaran berhasil!',
            'transaksi' => $transaksiUpdated,
            'detail'    => $detail,
            'cafe'      => $cafe,
        ]);
    }

    /**
     * Halaman Detail Pesanan User.
     */
    public function show($id)
    {
        if (! $this->isValidUuid($id)) {
            abort(404);
        }

        $transaksi = DB::table('transaksi')->where('id', $id)->where('cust_id', Auth::id())->first();
        if (! $transaksi) abort(403);

        $detail = DB::table('transaksi_detail')
            ->join('menu', 'transaksi_detail.menu_id', '=', 'menu.id')
            ->select('transaksi_detail.*', 'menu.nama_menu')
            ->where('transaksi_detail.transaksi_id', $id)
            ->get();

        return view('user.order-detail', compact('transaksi', 'detail'));
    }

    /**
     * Halaman Daftar Pesanan User.
     */
    public function index()
    {
        $pesanan = DB::table('transaksi')
            ->where('cust_id', Auth::id())
            ->orderBy('tgl', 'desc')
            ->paginate(20);

        return view('user.orders', ['pesanan' => $pesanan]);
    }

    /**
     * Konfirmasi Selesai oleh User (setelah pesanan siap diambil).
     */
    public function konfirmasiSelesai(Request $request, $id)
    {
        if (! $this->isValidUuid($id)) {
            abort(404);
        }

        $transaksi = DB::table('transaksi')->where('id', $id)->where('cust_id', Auth::id())->first();

        if (! $transaksi) {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        }
        if ($transaksi->status !== 'Siap Diambil') {
            return back()->with('error', 'Pesanan belum siap atau sudah dikonfirmasi sebelumnya.');
        }

        DB::table('transaksi')->where('id', $id)->update([
            'status'     => 'Selesai',
            'updated_at' => now(),
        ]);

        \App\Helpers\ActivityLogger::log(
            'update_order_status',
            'App\\Models\\Transaksi',
            $id,
            'Pelanggan mengonfirmasi pesanan ' . $transaksi->order_code . ' selesai'
        );
        \App\Helpers\NotificationHelper::orderStatusChanged(
            Auth::id(),
            $transaksi->order_code,
            'Selesai',
            $id
        );

        return back()->with('success', 'Terima kasih! Pesanan telah dikonfirmasi selesai.');
    }

    /**
     * Komplain Pesanan.
     */
    public function komplain(Request $request, $id)
    {
        if (! $this->isValidUuid($id)) {
            abort(404);
        }

        $validated = $request->validate([
            'komplain' => 'required|string|min:5|max:500',
        ], [
            'komplain.required' => 'Tuliskan keluhan Anda.',
            'komplain.min'      => 'Keluhan terlalu singkat (minimal 5 karakter).',
            'komplain.max'      => 'Keluhan terlalu panjang (maksimal 500 karakter).',
        ]);

        $transaksi = DB::table('transaksi')->where('id', $id)->where('cust_id', Auth::id())->first();
        if (! $transaksi) {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        }

        if (! in_array($transaksi->status, ['Diproses', 'Siap Diambil'], true)) {
            return back()->with('error', 'Pesanan tidak dapat dikomplain pada status ini.');
        }

        DB::table('transaksi')->where('id', $id)->update([
            'status'     => 'Komplain',
            'updated_at' => now(),
        ]);

        \App\Helpers\ActivityLogger::log(
            'create_complaint',
            'App\\Models\\Transaksi',
            $id,
            'Komplain pesanan ' . $transaksi->order_code . ': ' . $validated['komplain']
        );
        \App\Helpers\NotificationHelper::orderStatusChanged(
            Auth::id(),
            $transaksi->order_code,
            'Komplain',
            $id
        );

        return back()->with('success', 'Komplain berhasil dikirim. Tim kami akan segera menghubungi Anda.');
    }
}