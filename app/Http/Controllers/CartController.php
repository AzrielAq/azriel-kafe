<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /** Qty maksimal per item (anti-spam) */
    protected const MAX_QTY_PER_ITEM = 99;

    /** Qty minimal per item */
    protected const MIN_QTY_PER_ITEM = 1;

    /**
     * Validasi UUID sederhana.
     */
    protected function isValidUuid(string $value): bool
    {
        return (bool) preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $value);
    }

    /**
     * Validasi user boleh melakukan operasi cart.
     * Hanya user dengan role 'user' yang boleh.
     */
    protected function ensureCustomer(): void
    {
        if (! Auth::check()) {
            abort(redirect()->route('login'));
        }
        if (Auth::user()->role !== 'user') {
            abort(403, 'Hanya pelanggan yang dapat memesan.');
        }
        if (Auth::user()->status === 'suspended') {
            Auth::logout();
            abort(redirect()->route('login')->withErrors(['email' => 'Akun Anda disuspend.']));
        }
    }

    /**
     * Tampilkan halaman keranjang.
     */
    public function index($cafe_id)
    {
        $this->ensureCustomer();

        if (! $this->isValidUuid($cafe_id)) {
            abort(404);
        }

        $cafe = DB::table('cafe')->where('id', $cafe_id)->where('status', 'approved')->first();
        if (! $cafe) abort(404);

        $cart  = session()->get("cart.{$cafe_id}", []);
        $menus = DB::table('menu')->where('cafe_id', $cafe_id)->where('status', 'tersedia')->get();

        return view('user.cart', compact('cart', 'menus', 'cafe'));
    }

    /**
     * Tambah item ke keranjang.
     *
     * PERBAIKAN:
     * - Hanya user biasa yang boleh add.
     * - Validasi UUID cafe_id dan menu_id.
     * - Validasi qty minimal 1 & maksimal 99.
     * - Validasi menu milik cafe yang dimaksud.
     * - Validasi cafe buka.
     */
    public function add(Request $request, $cafe_id)
    {
        $this->ensureCustomer();

        if (! $this->isValidUuid($cafe_id)) {
            abort(404);
        }

        $request->validate([
            'menu_id' => 'required|string|size:36',
            'jumlah'  => 'nullable|integer|min:' . self::MIN_QTY_PER_ITEM . '|max:' . self::MAX_QTY_PER_ITEM,
        ], [
            'menu_id.required' => 'Menu tidak valid.',
            'menu_id.size'     => 'ID menu tidak valid.',
            'jumlah.min'       => 'Jumlah minimal ' . self::MIN_QTY_PER_ITEM . '.',
            'jumlah.max'       => 'Jumlah maksimal ' . self::MAX_QTY_PER_ITEM . ' per item.',
        ]);

        $menuId = $request->menu_id;
        $qty    = (int) ($request->jumlah ?? 1);

        // PERBAIKAN: Cek menu milik cafe yang dimaksud
        $menu = DB::table('menu')
            ->where('id', $menuId)
            ->where('cafe_id', $cafe_id)
            ->first();

        if (! $menu) {
            return back()->with('error', 'Menu tidak ditemukan di cafe ini.');
        }
        if (($menu->status ?? 'tersedia') !== 'tersedia') {
            return back()->with('error', '"' . $menu->nama_menu . '" sedang tidak tersedia.');
        }

        // Cek cafe buka
        $cafe = DB::table('cafe')->where('id', $cafe_id)->first();
        if (! $cafe) {
            return back()->with('error', 'Cafe tidak ditemukan.');
        }
        if (empty($cafe->is_open)) {
            return back()->with('error', 'Cafe sedang tutup. Tidak dapat memesan.');
        }
        if ($cafe->status !== 'approved') {
            return back()->with('error', 'Cafe belum disetujui.');
        }

        $cart = session()->get("cart.{$cafe_id}", []);

        if (isset($cart[$menuId])) {
            $newQty = $cart[$menuId]['jumlah'] + $qty;
            if ($newQty > self::MAX_QTY_PER_ITEM) {
                return back()->with('error', 'Jumlah "' . $menu->nama_menu . '" tidak boleh lebih dari ' . self::MAX_QTY_PER_ITEM . '.');
            }
            $cart[$menuId]['jumlah'] = $newQty;
        } else {
            $cart[$menuId] = [
                'menu_id'   => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'harga'     => (float) $menu->harga,
                'jumlah'    => $qty,
            ];
        }

        session()->put("cart.{$cafe_id}", $cart);

        // Redirect kembali ke cafe detail dengan flag agar JS bisa show toast
        $totalInCart = array_sum(array_column($cart, 'jumlah'));
        return redirect()->to(route('cafe.detail', $cafe_id) . '?added=1&msg=' . urlencode('"' . $menu->nama_menu . '" ditambahkan! (' . $totalInCart . ' item di keranjang)'));
    }

    /**
     * Update jumlah item di keranjang.
     */
    public function update(Request $request, $cafe_id, $menuId)
    {
        $this->ensureCustomer();

        if (! $this->isValidUuid($cafe_id) || ! $this->isValidUuid($menuId)) {
            abort(404);
        }

        $request->validate([
            'jumlah' => 'required|integer|min:0|max:' . self::MAX_QTY_PER_ITEM,
        ], [
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer'  => 'Jumlah harus berupa angka.',
            'jumlah.min'      => 'Jumlah minimal 0.',
            'jumlah.max'      => 'Jumlah maksimal ' . self::MAX_QTY_PER_ITEM . '.',
        ]);

        $cart = session()->get("cart.{$cafe_id}", []);
        if (! isset($cart[$menuId])) {
            return back()->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $qty = (int) $request->jumlah;

        if ($qty <= 0) {
            unset($cart[$menuId]);
            session()->put("cart.{$cafe_id}", $cart);
            return back()->with('success', 'Item dihapus dari keranjang.');
        }

        $cart[$menuId]['jumlah'] = $qty;
        session()->put("cart.{$cafe_id}", $cart);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    /**
     * Hapus item dari keranjang.
     */
    public function remove($cafe_id, $menuId)
    {
        $this->ensureCustomer();

        if (! $this->isValidUuid($cafe_id) || ! $this->isValidUuid($menuId)) {
            abort(404);
        }

        $cart = session()->get("cart.{$cafe_id}", []);
        if (isset($cart[$menuId])) {
            unset($cart[$menuId]);
            session()->put("cart.{$cafe_id}", $cart);
        }
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    /**
     * Kosongkan seluruh keranjang cafe.
     */
    public function clear($cafe_id)
    {
        $this->ensureCustomer();

        if (! $this->isValidUuid($cafe_id)) {
            abort(404);
        }

        session()->forget("cart.{$cafe_id}");
        return back()->with('success', 'Keranjang dikosongkan.');
    }

    /**
     * Tampilkan halaman checkout.
     */
    public function checkout($cafe_id)
    {
        $this->ensureCustomer();

        if (! $this->isValidUuid($cafe_id)) {
            abort(404);
        }

        $cafe = DB::table('cafe')->where('id', $cafe_id)->where('status', 'approved')->first();
        if (! $cafe) abort(404);

        if (empty($cafe->is_open)) {
            return redirect()->route('cafe.detail', ['identifier' => $cafe->id])
                ->with('error', 'Cafe sedang tutup. Tidak dapat melakukan checkout.');
        }

        $cart = session()->get("cart.{$cafe_id}", []);
        if (empty($cart)) {
            return redirect()->route('cart.index', ['cafe_id' => $cafe_id])
                ->with('error', 'Keranjang kosong!');
        }

        // PERBAIKAN: Hitung ulang total dari DB untuk mencegah manipulasi
        $menuIds = collect($cart)->pluck('menu_id')->all();
        $menus   = DB::table('menu')
            ->whereIn('id', $menuIds)
            ->where('cafe_id', $cafe_id)
            ->where('status', 'tersedia')
            ->get()
            ->keyBy('id');

        $validCart = [];
        $total     = 0.0;

        foreach ($cart as $item) {
            $menu = $menus[$item['menu_id']] ?? null;
            $qty  = (int) ($item['jumlah'] ?? 0);

            if (! $menu || $qty < self::MIN_QTY_PER_ITEM || $qty > self::MAX_QTY_PER_ITEM) {
                continue;
            }

            // Rebuild the cart from database values so the checkout summary
            // cannot show stale names/prices from the session.
            $validCart[$menu->id] = [
                'menu_id'   => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'harga'     => (float) $menu->harga,
                'jumlah'    => $qty,
            ];
            $total += (float) $menu->harga * $qty;
        }

        if (empty($validCart)) {
            session()->forget("cart.{$cafe_id}");
            return redirect()->route('cart.index', ['cafe_id' => $cafe_id])
                ->with('error', 'Semua item di keranjang sudah tidak tersedia. Silakan pilih menu lain.');
        }

        // Update cart with the normalized items before rendering checkout.
        session()->put("cart.{$cafe_id}", $validCart);

        return view('user.checkout', [
            'cart'  => $validCart,
            'total' => $total,
            'cafe'  => $cafe,
        ]);
    }
}