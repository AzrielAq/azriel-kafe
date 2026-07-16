<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * REST API: Voucher
 * -----------------
 * - List voucher aktif (filter cafe_id opsional)
 * - Validasi kode voucher (untuk dipakai di checkout)
 */
class VoucherController extends Controller
{
    /**
     * GET /api/vouchers
     * Query: cafe_id (optional, null = global voucher)
     */
    public function index(Request $request): JsonResponse
    {
        $query = DB::table('vouchers')
            ->where('is_active', true)
            ->whereDate('berlaku_dari', '<=', today())
            ->whereDate('berlaku_hingga', '>=', today())
            ->where(function ($q) {
                $q->whereNull('kuota')->orWhereColumn('terpakai', '<', 'kuota');
            })
            ->orderByDesc('created_at');

        if ($request->has('cafe_id')) {
            $cafeId = $request->input('cafe_id');
            $query->where(function ($q) use ($cafeId) {
                $q->whereNull('cafe_id')->orWhere('cafe_id', $cafeId);
            });
        }

        return response()->json(['data' => $query->get()]);
    }

    /**
     * POST /api/vouchers/validate
     * Body: { kode, cafe_id, total_transaksi }
     * Returns: voucher info + nilai diskon yang akan diaplikasikan.
     */
    public function validate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode'             => 'required|string|max:50',
            'cafe_id'          => 'required|string|exists:cafe,id',
            'total_transaksi'  => 'required|integer|min:1',
        ]);

        $voucher = DB::table('vouchers')
            ->where('kode', $validated['kode'])
            ->where('is_active', true)
            ->where(function ($q) use ($validated) {
                $q->whereNull('cafe_id')->orWhere('cafe_id', $validated['cafe_id']);
            })
            ->whereDate('berlaku_dari', '<=', today())
            ->whereDate('berlaku_hingga', '>=', today())
            ->first();

        if (! $voucher) {
            return response()->json([
                'valid'   => false,
                'message' => 'Kode voucher tidak valid atau sudah kedaluwarsa.',
            ], 422);
        }

        if ($voucher->kuota && $voucher->terpakai >= $voucher->kuota) {
            return response()->json([
                'valid'   => false,
                'message' => 'Kuota voucher sudah habis.',
            ], 422);
        }

        if ($validated['total_transaksi'] < $voucher->min_transaksi) {
            return response()->json([
                'valid'   => false,
                'message' => 'Minimum transaksi: Rp ' . number_format($voucher->min_transaksi, 0, ',', '.'),
            ], 422);
        }

        $diskon = $voucher->tipe === 'persen'
            ? min(intval($validated['total_transaksi'] * $voucher->nilai / 100), $voucher->max_diskon ?? PHP_INT_MAX)
            : intval($voucher->nilai);

        $totalAkhir = max(0, $validated['total_transaksi'] - $diskon);

        return response()->json([
            'valid' => true,
            'data'  => [
                'kode'              => $voucher->kode,
                'nama'              => $voucher->nama,
                'tipe'              => $voucher->tipe,
                'nilai'             => $voucher->nilai,
                'diskon_yang_didapat'=> $diskon,
                'total_setelah_diskon'=> $totalAkhir,
                'berlaku_hingga'    => $voucher->berlaku_hingga,
            ],
        ]);
    }
}
