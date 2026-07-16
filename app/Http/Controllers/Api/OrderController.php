<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * REST API: Order / Transaksi
 * ---------------------------
 * - User liat order sendiri
 * - User buat order dari cart
 * - User lihat detail order
 */
class OrderController extends Controller
{
    /**
     * GET /api/orders
     * Query: status (Masuk|Dibayar|Diproses|Siap Diambil|Selesai|Batal), per_page
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) min((int) $request->input('per_page', 15), 50);

        $query = DB::table('transaksi')
            ->where('transaksi.cust_id', $user->id)
            ->leftJoin('cafe', 'cafe.id', '=', 'transaksi.cafe_id')
            ->select(
                'transaksi.*',
                'cafe.nama as cafe_nama',
                'cafe.foto_profil as cafe_foto',
                'cafe.alamat as cafe_alamat'
            )
            ->orderByDesc('transaksi.tgl');

        if ($status = $request->input('status')) {
            $query->where('transaksi.status', $status);
        }

        $items = $query->paginate($perPage);

        return response()->json([
            'data' => $items->items(),
            'meta' => [
                'current_page' => $items->currentPage(),
                'last_page'    => $items->lastPage(),
                'per_page'     => $items->perPage(),
                'total'        => $items->total(),
            ],
        ]);
    }

    /**
     * POST /api/orders
     * Body: {
     *   cafe_id, items: [{menu_id, jumlah}], channel_pembayaran (cash|qris),
     *   voucher_code?, catatan?
     * }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'cafe_id'             => 'required|string|exists:cafe,id',
            'items'               => 'required|array|min:1',
            'items.*.menu_id'     => 'required|string|exists:menu,id',
            'items.*.jumlah'      => 'required|integer|min:1|max:50',
            'channel_pembayaran'  => 'required|in:cash,qris',
            'voucher_code'        => 'nullable|string|max:50',
            'catatan'             => 'nullable|string|max:500',
        ]);

        $user = $request->user();

        // Validasi cafe open
        $cafe = DB::table('cafe')->where('id', $validated['cafe_id'])->where('status', 'approved')->first();
        if (! $cafe) {
            return response()->json(['message' => 'Cafe tidak ditemukan atau tidak aktif.'], 422);
        }

        // Hitung total & validasi menu
        $total = 0;
        $orderItems = [];
        foreach ($validated['items'] as $item) {
            $menu = DB::table('menu')
                ->where('id', $item['menu_id'])
                ->where('cafe_id', $validated['cafe_id'])
                ->where('status', 'tersedia')
                ->first();

            if (! $menu) {
                return response()->json([
                    'message' => "Menu {$item['menu_id']} tidak tersedia di cafe ini.",
                ], 422);
            }

            $subtotal = $menu->harga * $item['jumlah'];
            $total += $subtotal;

            $orderItems[] = [
                'menu_id'              => $menu->id,
                'nama_menu'            => $menu->nama_menu,
                'jumlah'               => $item['jumlah'],
                'harga_saat_transaksi' => $menu->harga,
                'subtotal'             => $subtotal,
            ];
        }

        // Validasi voucher (jika ada)
        $voucherId = null;
        $diskon    = 0;
        if (! empty($validated['voucher_code'])) {
            $voucher = DB::table('vouchers')
                ->where('kode', $validated['voucher_code'])
                ->where('is_active', true)
                ->where(function ($q) use ($validated) {
                    $q->whereNull('cafe_id')
                      ->orWhere('cafe_id', $validated['cafe_id']);
                })
                ->whereDate('berlaku_dari', '<=', today())
                ->whereDate('berlaku_hingga', '>=', today())
                ->first();

            if (! $voucher) {
                return response()->json([
                    'message' => 'Voucher tidak valid atau sudah kedaluwarsa.',
                ], 422);
            }

            if ($total < $voucher->min_transaksi) {
                return response()->json([
                    'message' => "Minimum transaksi untuk voucher ini: Rp " . number_format($voucher->min_transaksi, 0, ',', '.'),
                ], 422);
            }

            $diskon = $voucher->tipe === 'persen'
                ? min(intval($total * $voucher->nilai / 100), $voucher->max_diskon ?? PHP_INT_MAX)
                : intval($voucher->nilai);

            $voucherId = $voucher->id;
        }

        $totalAkhir = max(0, $total - $diskon);

        // Generate order code & id
        $orderCode = 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 8));
        $id = (string) \Illuminate\Support\Str::uuid();

        DB::transaction(function () use ($id, $orderCode, $validated, $user, $total, $diskon, $voucherId, $totalAkhir, $orderItems) {
            DB::table('transaksi')->insert([
                'id'                => $id,
                'order_code'        => $orderCode,
                'cafe_id'           => $validated['cafe_id'],
                'cust_id'           => $user->id,
                'channel_pembayaran'=> $validated['channel_pembayaran'],
                'voucher_id'        => $voucherId,
                'diskon'            => $diskon,
                'tgl'               => now(),
                'status'            => 'Masuk',
                'total_harga'       => $totalAkhir,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            foreach ($orderItems as $oi) {
                DB::table('transaksi_detail')->insert([
                    'transaksi_id'        => $id,
                    'menu_id'             => $oi['menu_id'],
                    'jumlah'              => $oi['jumlah'],
                    'harga_saat_transaksi'=> $oi['harga_saat_transaksi'],
                ]);
            }

            if ($voucherId) {
                DB::table('vouchers')->where('id', $voucherId)->increment('terpakai');
                DB::table('voucher_usage')->insert([
                    'voucher_id'   => $voucherId,
                    'user_id'      => $user->id,
                    'transaksi_id' => $id,
                    'nilai_diskon' => $diskon,
                ]);
            }
        });

        ActivityLogger::log($user->id, 'order_create', "Order baru: {$orderCode}, total=Rp " . number_format($totalAkhir, 0, ',', '.'));

        return response()->json([
            'message'    => 'Order berhasil dibuat.',
            'order_code' => $orderCode,
            'data'       => [
                'id'                => $id,
                'order_code'        => $orderCode,
                'total_harga'       => $totalAkhir,
                'channel_pembayaran'=> $validated['channel_pembayaran'],
                'status'            => 'Masuk',
                'items'             => $orderItems,
            ],
        ], 201);
    }

    /**
     * GET /api/orders/{id}
     * Detail order + items + status timeline.
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $order = DB::table('transaksi')
            ->where('transaksi.id', $id)
            ->where('transaksi.cust_id', $user->id)
            ->leftJoin('cafe', 'cafe.id', '=', 'transaksi.cafe_id')
            ->select('transaksi.*', 'cafe.nama as cafe_nama', 'cafe.alamat as cafe_alamat')
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Order tidak ditemukan.'], 404);
        }

        $items = DB::table('transaksi_detail')
            ->where('transaksi_id', $id)
            ->join('menu', 'menu.id', '=', 'transaksi_detail.menu_id')
            ->select('transaksi_detail.*', 'menu.nama_menu', 'menu.kategori', 'menu.gambar')
            ->get();

        return response()->json([
            'data' => [
                'order' => $order,
                'items' => $items,
            ],
        ]);
    }

    /**
     * POST /api/orders/{id}/pay
     * Tandai order sebagai Dibayar (simulasi cash/qris manual).
     */
    public function pay(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $order = DB::table('transaksi')
            ->where('id', $id)
            ->where('cust_id', $user->id)
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Order tidak ditemukan.'], 404);
        }

        if ($order->status !== 'Masuk') {
            return response()->json([
                'message' => "Order tidak bisa dibayar (status saat ini: {$order->status}).",
            ], 422);
        }

        DB::table('transaksi')->where('id', $id)->update([
            'status'            => 'Dibayar',
            'waktu_pembayaran'  => now(),
            'updated_at'        => now(),
        ]);

        return response()->json(['message' => 'Pembayaran berhasil dikonfirmasi.']);
    }

    /**
     * POST /api/orders/{id}/confirm
     * User konfirmasi pesanan sudah diterima (Masuk → Selesai oleh user).
     */
    public function confirm(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $order = DB::table('transaksi')
            ->where('id', $id)
            ->where('cust_id', $user->id)
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Order tidak ditemukan.'], 404);
        }

        if ($order->status !== 'Siap Diambil') {
            return response()->json([
                'message' => "Order belum siap (status: {$order->status}).",
            ], 422);
        }

        DB::table('transaksi')->where('id', $id)->update([
            'status'    => 'Selesai',
            'updated_at'=> now(),
        ]);

        return response()->json(['message' => 'Pesanan dikonfirmasi selesai. Terima kasih!']);
    }
}
