<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Voucher;
use App\Models\VoucherUsage;
use App\Helpers\ActivityLogger;

class VoucherController extends Controller
{
    /**
     * Validasi & apply voucher di checkout (return JSON).
     */
    public function validateVoucher(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Silakan login.'], 401);
        }

        $request->validate([
            'kode'    => 'required|string|max:30',
            'cafe_id' => 'required|string|size:36',
            'subtotal'=> 'required|numeric|min:0',
        ]);

        $voucher = Voucher::where('kode', strtoupper(trim($request->kode)))->first();

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Kode voucher tidak ditemukan.',
            ]);
        }

        // Cek cafe_id (jika voucher spesifik cafe)
        if ($voucher->cafe_id && $voucher->cafe_id !== $request->cafe_id) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher ini tidak berlaku untuk cafe ini.',
            ]);
        }

        // Cek usability
        if (!$voucher->isUsable()) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher sudah tidak berlaku (expired atau kuota habis).',
            ]);
        }

        // Cek minimum transaksi
        $subtotal = (float) $request->subtotal;
        if ($subtotal < $voucher->min_transaksi) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum transaksi Rp ' . number_format($voucher->min_transaksi, 0, ',', '.') . ' untuk voucher ini.',
            ]);
        }

        // Cek apakah user sudah pernah pakai voucher ini
        $usedCount = VoucherUsage::where('voucher_id', $voucher->id)
            ->where('user_id', Auth::id())
            ->count();

        if ($usedCount >= 1) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah pernah menggunakan voucher ini.',
            ]);
        }

        // Hitung diskon
        $diskon = $voucher->calculateDiscount($subtotal);

        return response()->json([
            'success'      => true,
            'voucher'      => [
                'id'    => $voucher->id,
                'kode'  => $voucher->kode,
                'nama'  => $voucher->nama,
                'tipe'  => $voucher->tipe,
                'nilai' => (float) $voucher->nilai,
            ],
            'diskon'       => $diskon,
            'total_setelah_diskon' => $subtotal - $diskon,
            'message'      => 'Voucher berhasil diterapkan! Potongan Rp ' . number_format($diskon, 0, ',', '.') . '.',
        ]);
    }

    // ==========================================
    // ADMIN: Kelola Voucher
    // ==========================================

    /**
     * List semua voucher (admin).
     */
    public function adminIndex(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $query = Voucher::query();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        if ($request->query('status') === 'active') {
            $query->where('is_active', true);
        } elseif ($request->query('status') === 'inactive') {
            $query->where('is_active', false);
        }

        $vouchers = $query->orderBy('created_at', 'desc')->paginate(20);
        $editVoucher = $request->filled('edit')
            ? Voucher::findOrFail((int) $request->query('edit'))
            : null;

        return view('admin.vouchers', compact('vouchers', 'editVoucher'));
    }

    /**
     * Create voucher baru (admin).
     */
    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->merge([
            'kode' => strtoupper(trim((string) $request->input('kode', ''))),
        ]);

        $validated = $request->validate([
            'kode'           => 'required|string|max:30|unique:vouchers,kode',
            'nama'           => 'required|string|max:100',
            'tipe'           => 'required|in:persen,nominal',
            'nilai'          => 'required|numeric|min:1',
            'min_transaksi'  => 'nullable|numeric|min:0',
            'max_diskon'     => 'nullable|numeric|min:0',
            'kuota'          => 'nullable|integer|min:0',
            'berlaku_dari'   => 'nullable|date',
            'berlaku_hingga' => 'nullable|date|after_or_equal:berlaku_dari',
            'cafe_id'        => 'nullable|string|size:36|exists:cafe,id',
            'is_active'      => 'nullable|boolean',
        ], [
            'kode.unique'           => 'Kode voucher sudah digunakan.',
            'nilai.required'        => 'Nilai diskon wajib diisi.',
            'berlaku_hingga.after_or_equal' => 'Tanggal berakhir harus setelah tanggal mulai.',
        ]);

        $validated['kode'] = strtoupper(trim($validated['kode']));
        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['kuota'] = $validated['kuota'] ?? 0;

        // Validasi: jika tipe persen, max_diskon recommended
        if ($validated['tipe'] === 'persen' && $validated['nilai'] > 100) {
            return back()->withErrors(['nilai' => 'Persentase diskon tidak boleh lebih dari 100.'])->withInput();
        }

        Voucher::create($validated);
        ActivityLogger::log('create_voucher', Voucher::class, null, 'Buat voucher: ' . $validated['kode']);

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil dibuat!');
    }

    /**
     * Update voucher yang sudah ada.
     */
    public function update(Request $request, int $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->merge([
            'kode' => strtoupper(trim((string) $request->input('kode', ''))),
        ]);

        $validated = $request->validate([
            'kode'           => ['required', 'string', 'max:30', Rule::unique('vouchers', 'kode')->ignore($id)],
            'nama'           => 'required|string|max:100',
            'tipe'           => 'required|in:persen,nominal',
            'nilai'          => 'required|numeric|min:1',
            'min_transaksi'  => 'nullable|numeric|min:0',
            'max_diskon'     => 'nullable|numeric|min:0',
            'kuota'          => 'nullable|integer|min:0',
            'berlaku_dari'   => 'nullable|date',
            'berlaku_hingga' => 'nullable|date|after_or_equal:berlaku_dari',
            'cafe_id'        => 'nullable|string|size:36|exists:cafe,id',
            'is_active'      => 'nullable|boolean',
        ], [
            'kode.unique' => 'Kode voucher sudah digunakan.',
            'berlaku_hingga.after_or_equal' => 'Tanggal berakhir harus setelah tanggal mulai.',
        ]);

        if ($validated['tipe'] === 'persen' && $validated['nilai'] > 100) {
            return back()->withErrors(['nilai' => 'Persentase diskon tidak boleh lebih dari 100.'])->withInput();
        }

        $voucher = Voucher::findOrFail($id);
        $validated['is_active'] = $validated['is_active'] ?? $voucher->is_active;
        $validated['kuota'] = $validated['kuota'] ?? $voucher->kuota;
        $voucher->update($validated);

        ActivityLogger::log('update_voucher', Voucher::class, (string) $id, 'Perbarui voucher: ' . $validated['kode']);

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil diperbarui!');
    }

    /**
     * Toggle aktif/nonaktif voucher.
     */
    public function toggle(int $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $voucher = Voucher::find($id);
        if (!$voucher) abort(404);

        $voucher->update(['is_active' => !$voucher->is_active]);
        ActivityLogger::log('toggle_voucher', Voucher::class, $id);

        return back()->with('success', 'Status voucher diperbarui.');
    }

    /**
     * Hapus voucher.
     */
    public function destroy(int $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $voucher = Voucher::find($id);
        if (!$voucher) abort(404);

        // Cek apakah sudah pernah dipakai
        $usedCount = VoucherUsage::where('voucher_id', $id)->count();
        if ($usedCount > 0) {
            return back()->with('error', 'Voucher tidak bisa dihapus karena sudah pernah digunakan.');
        }

        $voucher->delete();
        ActivityLogger::log('delete_voucher', Voucher::class, $id);

        return back()->with('success', 'Voucher berhasil dihapus.');
    }
}