<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VendorController extends Controller
{
    private function getCafe()
    {
        return DB::table('cafe')->where('vendor_id', Auth::id())->first();
    }

    // ==========================================
    // 0. SETUP CAFE
    // ==========================================
    public function setup()
    {
        $cafe = $this->getCafe();
        if ($cafe) {
            return redirect()->route('vendor.dashboard');
        }
        return view('vendor.setup');
    }

    public function storeSetup(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'deskripsi'  => 'nullable|string',
            'alamat'     => 'nullable|string',
            'galeri'     => 'nullable|string',
            'fasilitas'  => 'nullable|string',
        ]);

        $cafe = $this->getCafe();
        if ($cafe) {
            return redirect()->route('vendor.dashboard');
        }

        DB::table('cafe')->insert([
            'id'         => Str::uuid()->toString(),
            'vendor_id'  => Auth::id(),
            'nama'       => $request->nama,
            'deskripsi'  => $request->deskripsi,
            'alamat'     => $request->alamat,
            'galeri'     => $request->galeri,
            'fasilitas'  => $request->fasilitas,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('vendor.dashboard')->with('success', 'Cafe berhasil dibuat! Selamat datang.');
    }


    // ==========================================
    // 1. DASHBOARD
    // ==========================================
    public function index()
    {
        $cafe = $this->getCafe();
        if (!$cafe) {
            return redirect()->route('vendor.setup');
        }

        $totalPesanan    = DB::table('transaksi')->where('cafe_id', $cafe->id)->count();
        $pesananBaru     = DB::table('transaksi')->where('cafe_id', $cafe->id)->where('status', 'Masuk')->count();
        $pesananDibayar  = DB::table('transaksi')->where('cafe_id', $cafe->id)->where('status', 'Dibayar')->count();
        $totalMenu       = DB::table('menu')->where('cafe_id', $cafe->id)->count();

        return view('vendor.dashboard', compact('cafe', 'totalPesanan', 'pesananBaru', 'pesananDibayar', 'totalMenu'));
    }

    // ==========================================
    // 2. MANAJEMEN MENU (CRUD)
    // ==========================================
    public function menuIndex()
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $menus = DB::table('menu')->where('cafe_id', $cafe->id)->orderBy('created_at', 'desc')->get();
        return view('vendor.menu.index', compact('menus'));
    }

    public function storeMenu(Request $request)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $request->validate([
            'nama_menu'  => 'required|string|max:100|min:2',
            'kategori'   => 'required|in:makanan_berat,dessert,kopi,non_kopi',
            'harga'      => 'required|numeric|min:1000|max:9999999',
            'deskripsi'  => 'nullable|string|max:500',
            'gambar'     => 'nullable|url|max:500',
            'status'     => 'required|in:tersedia,habis',
        ], [
            'nama_menu.min'  => 'Nama menu minimal 2 karakter.',
            'nama_menu.max'  => 'Nama menu maksimal 100 karakter.',
            'kategori.in'    => 'Kategori tidak valid. Pilih: makanan_berat, dessert, kopi, atau non_kopi.',
            'harga.min'      => 'Harga minimal Rp 1.000.',
            'harga.max'      => 'Harga terlalu besar.',
            'deskripsi.max'  => 'Deskripsi maksimal 500 karakter.',
        ]);

        // Cek duplikat nama menu di cafe yang sama
        $exists = DB::table('menu')
            ->where('cafe_id', $cafe->id)
            ->where('nama_menu', $request->nama_menu)
            ->exists();
        if ($exists) {
            return back()->withErrors(['nama_menu' => 'Menu dengan nama yang sama sudah ada.'])->withInput();
        }

        DB::table('menu')->insert([
            'id'         => Str::uuid()->toString(),
            'cafe_id'    => $cafe->id,
            'nama_menu'  => trim($request->nama_menu),
            'kategori'   => $request->kategori,
            'harga'      => $request->harga,
            'deskripsi'  => $request->deskripsi,
            'gambar'     => $request->gambar,
            'status'     => $request->status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $kategoriLabel = $this->getKategoriLabel($request->kategori);
        return redirect()->route('vendor.menu.index')
            ->with('success', "Menu '{$request->nama_menu}' berhasil ditambahkan ke kategori {$kategoriLabel}!");
    }

    public function updateMenu(Request $request, $id)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $request->validate([
            'nama_menu'  => 'required|string|max:100|min:2',
            'kategori'   => 'required|in:makanan_berat,dessert,kopi,non_kopi',
            'harga'      => 'required|numeric|min:1000|max:9999999',
            'deskripsi'  => 'nullable|string|max:500',
            'gambar'     => 'nullable|url|max:500',
            'status'     => 'required|in:tersedia,habis',
        ], [
            'kategori.in' => 'Kategori tidak valid.',
            'harga.min'   => 'Harga minimal Rp 1.000.',
        ]);

        // Cek duplikat (exclude menu ini sendiri)
        $exists = DB::table('menu')
            ->where('cafe_id', $cafe->id)
            ->where('nama_menu', $request->nama_menu)
            ->where('id', '!=', $id)
            ->exists();
        if ($exists) {
            return back()->withErrors(['nama_menu' => 'Menu dengan nama yang sama sudah ada.'])->withInput();
        }

        DB::table('menu')->where('id', $id)->where('cafe_id', $cafe->id)->update([
            'nama_menu'  => trim($request->nama_menu),
            'kategori'   => $request->kategori,
            'harga'      => $request->harga,
            'deskripsi'  => $request->deskripsi,
            'gambar'     => $request->gambar,
            'status'     => $request->status,
            'updated_at' => now(),
        ]);

        return redirect()->route('vendor.menu.index')->with('success', 'Data menu berhasil diperbarui!');
    }

    /**
     * Mapping kategori → label Indonesia.
     */
    public static function getKategoriLabel(string $kategori): string
    {
        return match ($kategori) {
            'makanan_berat' => 'Makanan Berat',
            'dessert'       => 'Dessert',
            'kopi'          => 'Minuman Kopi',
            'non_kopi'      => 'Minuman Non-Kopi',
            default         => ucfirst($kategori),
        };
    }

    /**
     * Mapping kategori → icon FontAwesome.
     */
    public static function getKategoriIcon(string $kategori): string
    {
        return match ($kategori) {
            'makanan_berat' => 'fa-utensils',
            'dessert'       => 'fa-ice-cream',
            'kopi'          => 'fa-mug-hot',
            'non_kopi'      => 'fa-glass-water',
            default         => 'fa-circle',
        };
    }

    /**
     * Mapping kategori → warna badge.
     */
    public static function getKategoriColor(string $kategori): array
    {
        return match ($kategori) {
            'makanan_berat' => ['bg' => 'rgba(232,147,90,0.12)',  'text' => '#E8935A'], // terracotta
            'dessert'       => ['bg' => 'rgba(232,121,149,0.12)', 'text' => '#E87999'], // pink
            'kopi'          => ['bg' => 'rgba(122,90,72,0.12)',    'text' => '#7A5A48'], // brown
            'non_kopi'      => ['bg' => 'rgba(124,138,92,0.12)',   'text' => '#7C8A5C'], // sage
            default         => ['bg' => 'rgba(42,33,25,0.08)',     'text' => '#7A6355'],
        };
    }

    public function destroyMenu($id)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        try {
            DB::table('menu')->where('id', $id)->where('cafe_id', $cafe->id)->delete();
            return redirect()->route('vendor.menu.index')->with('success', 'Menu berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == "23000") {
                return redirect()->route('vendor.menu.index')->with('error', 'Gagal! Menu ini tidak bisa dihapus karena sudah ada di riwayat pesanan.');
            }
            return redirect()->route('vendor.menu.index')->with('error', 'Terjadi kesalahan saat menghapus menu.');
        }
    }

    // ==========================================
    // 3. MANAJEMEN PESANAN
    // ==========================================
    public function pesananIndex()
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $pesanan = DB::table('transaksi')
            ->join('users', 'transaksi.cust_id', '=', 'users.id')
            ->select('transaksi.*', 'users.name as nama_pelanggan', 'users.email as email_pelanggan')
            ->where('transaksi.cafe_id', $cafe->id)
            ->orderBy('transaksi.tgl', 'desc')
            ->get();

        return view('vendor.pesanan.index', compact('pesanan'));
    }

    public function pesananDetail($id)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $transaksi = DB::table('transaksi')
            ->join('users', 'transaksi.cust_id', '=', 'users.id')
            ->select('transaksi.*', 'users.name as nama_pelanggan', 'users.email as email_pelanggan')
            ->where('transaksi.id', $id)
            ->where('transaksi.cafe_id', $cafe->id)
            ->first();

        if (!$transaksi) {
            return redirect()->route('vendor.pesanan.index')->with('error', 'Pesanan tidak ditemukan.');
        }

        $detail = DB::table('transaksi_detail')
            ->join('menu', 'transaksi_detail.menu_id', '=', 'menu.id')
            ->select('transaksi_detail.*', 'menu.nama_menu')
            ->where('transaksi_detail.transaksi_id', $id)
            ->get();

        return view('vendor.pesanan.detail', compact('transaksi', 'detail'));
    }

    public function updatePesananStatus(Request $request, $id)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $validated = $request->validate([
            'status' => 'required|in:Masuk,Dibayar,Diproses,Siap Diambil,Selesai,Komplain',
        ], [
            'status.in' => 'Status tidak valid. Pilih: Masuk, Dibayar, Diproses, Siap Diambil, Selesai, atau Komplain.',
        ]);

        // Ambil data pesanan lama untuk notifikasi
        $transaksi = DB::table('transaksi')->where('id', $id)->where('cafe_id', $cafe->id)->first();
        if (!$transaksi) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }
        $oldStatus = $transaksi->status;
        $newStatus = $validated['status'];

        $updateData = [
            'status'     => $newStatus,
            'updated_at' => now(),
        ];

        // Pembayaran tunai dikonfirmasi oleh vendor; simpan waktu bayarnya.
        if ($newStatus === 'Dibayar' && empty($transaksi->waktu_pembayaran)) {
            $updateData['waktu_pembayaran'] = now();
        }

        DB::table('transaksi')->where('id', $id)->where('cafe_id', $cafe->id)->update($updateData);

        // Log activity
        \App\Helpers\ActivityLogger::log(
            'update_order_status',
            'App\Models\Transaksi',
            $id,
            'Status ' . $transaksi->order_code . ': ' . $oldStatus . ' → ' . $newStatus
        );

        // Kirim notifikasi ke customer hanya jika status berubah
        if ($oldStatus !== $newStatus) {
            \App\Helpers\NotificationHelper::orderStatusChanged(
                $transaksi->cust_id,
                $transaksi->order_code,
                $newStatus,
                $id
            );
        }

        return redirect()->back()->with('success', 'Status pesanan berhasil diubah menjadi "' . $newStatus . '"!');
    }

    // Vendor tampilkan QRIS => user akan melakukan "scan" dan mengupdate status
    public function tampilkanQris($id)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $transaksi = DB::table('transaksi')->where('id', $id)->where('cafe_id', $cafe->id)->first();
        if (!$transaksi) abort(404);

        return view('vendor.pesanan.qris', compact('transaksi'));
    }

    // ==========================================
    // 3A. MANAJEMEN BOOKING
    // ==========================================
    public function bookingIndex()
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $bookings = DB::table('booking')
            ->join('users', 'booking.cust_id', '=', 'users.id')
            ->join('cafe_table', 'booking.table_id', '=', 'cafe_table.id')
            ->select('booking.*', 'users.name as nama_pelanggan', 'users.email as email_pelanggan', 'cafe_table.no_table', 'cafe_table.max_person')
            ->where('booking.cafe_id', $cafe->id)
            ->orderBy('booking.tgl', 'desc')
            ->get();

        return view('vendor.booking.index', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $booking = DB::table('booking')->where('id', $id)->where('cafe_id', $cafe->id)->first();
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking tidak ditemukan.');
        }

        DB::table('booking')->where('id', $id)->where('cafe_id', $cafe->id)->update([
            'status'     => $request->status,
            'updated_at' => now(),
        ]);

        // Log activity
        \App\Helpers\ActivityLogger::log(
            'update_booking_status',
            'App\Models\Booking',
            $id,
            'Status booking #' . substr($id, 0, 8) . ': ' . $request->status
        );

        // Kirim notifikasi ke customer
        \App\Helpers\NotificationHelper::bookingStatusChanged(
            $booking->cust_id,
            $request->status,
            $id,
            $cafe->nama
        );

        return redirect()->back()->with('success', 'Status booking berhasil diubah menjadi "' . $request->status . '"!');
    }

    // ==========================================
    // 4. MANAJEMEN PROFIL CAFE
    // ==========================================
    public function profilIndex()
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        return view('vendor.profil.index', compact('cafe'));
    }

    public function updateProfil(Request $request)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $request->validate([
            'nama'            => 'required|string|max:255',
            'no_telp'         => 'nullable|string|max:20',
            'alamat'          => 'nullable|string',
            'deskripsi'       => 'nullable|string',
            'foto_profil'     => 'nullable|url|max:500',
            'jam_operasional' => 'nullable|string',
        ]);

        $data = [
            'nama'            => $request->nama,
            'no_telp'         => $request->no_telp,
            'alamat'          => $request->alamat,
            'deskripsi'       => $request->deskripsi,
            'foto_profil'     => $request->foto_profil,
            'jam_operasional' => $request->jam_operasional,
            'updated_at'      => now(),
        ];

        DB::table('cafe')->where('id', $cafe->id)->update($data);

        return redirect()->route('vendor.profil.index')->with('success', 'Profil Cafe berhasil diperbarui!');
    }

    // ==========================================
    // 5. GALERI & INFO CAFE
    // ==========================================
    public function galeriIndex()
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $galeri = DB::table('gallery')->where('cafe_id', $cafe->id)->orderBy('created_at', 'desc')->get();

        return view('vendor.galeri.index', compact('cafe', 'galeri'));
    }

    public function updateFasilitas(Request $request)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $request->validate([
            'fasilitas'  => 'nullable|string',
        ]);

        DB::table('cafe')->where('id', $cafe->id)->update([
            'fasilitas'  => $request->fasilitas,
            'updated_at' => now(),
        ]);

        return redirect()->route('vendor.galeri.index')->with('success', 'Fasilitas Cafe berhasil disimpan!');
    }

    public function storeGaleri(Request $request)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $request->validate([
            'gambar' => 'required|url|max:500',
            'nama_ruangan' => 'nullable|string|max:100',
            'lantai' => 'nullable|integer',
        ]);

        DB::table('gallery')->insert([
            'id' => Str::uuid()->toString(),
            'cafe_id' => $cafe->id,
            'gambar' => $request->gambar,
            'nama_ruangan' => $request->nama_ruangan,
            'lantai' => $request->lantai,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('vendor.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan!');
    }

    public function destroyGaleri($id)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        DB::table('gallery')->where('id', $id)->where('cafe_id', $cafe->id)->delete();

        return redirect()->route('vendor.galeri.index')->with('success', 'Foto galeri berhasil dihapus!');
    }

    // ==========================================
    // 6. TOGGLE STATUS & KELOLA MEJA
    // ==========================================
    public function toggleStatus()
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        DB::table('cafe')->where('id', $cafe->id)->update([
            'is_open' => !$cafe->is_open,
            'updated_at' => now(),
        ]);

        $status = !$cafe->is_open ? 'BUKA' : 'TUTUP';
        return redirect()->back()->with('success', "Status cafe sekarang: $status.");
    }

    public function mejaIndex()
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $meja = DB::table('cafe_table')->where('cafe_id', $cafe->id)->orderBy('no_table', 'asc')->get();
        return view('vendor.meja.index', compact('meja', 'cafe'));
    }

    public function mejaStore(Request $request)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $request->validate([
            'no_table' => 'required|string|max:50',
            'max_person' => 'required|integer|min:1',
        ]);

        // Check if table number exists
        $exists = DB::table('cafe_table')->where('cafe_id', $cafe->id)->where('no_table', $request->no_table)->exists();
        if ($exists) {
            return redirect()->back()->with('error', 'Nomor meja sudah ada!');
        }

        DB::table('cafe_table')->insert([
            'id' => Str::uuid()->toString(),
            'cafe_id' => $cafe->id,
            'no_table' => $request->no_table,
            'max_person' => $request->max_person,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('vendor.meja.index')->with('success', 'Meja baru berhasil ditambahkan!');
    }

    public function mejaUpdate(Request $request, $id)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        $request->validate([
            'no_table' => 'required|string|max:50',
            'max_person' => 'required|integer|min:1',
        ]);

        // Check uniqueness excluding current ID
        $exists = DB::table('cafe_table')
            ->where('cafe_id', $cafe->id)
            ->where('no_table', $request->no_table)
            ->where('id', '!=', $id)
            ->exists();
            
        if ($exists) {
            return redirect()->back()->with('error', 'Nomor meja sudah digunakan!');
        }

        DB::table('cafe_table')->where('id', $id)->where('cafe_id', $cafe->id)->update([
            'no_table' => $request->no_table,
            'max_person' => $request->max_person,
            'updated_at' => now(),
        ]);

        return redirect()->route('vendor.meja.index')->with('success', 'Data meja berhasil diperbarui!');
    }

    public function mejaDestroy($id)
    {
        $cafe = $this->getCafe();
        if (!$cafe) return redirect()->route('vendor.setup');

        try {
            DB::table('cafe_table')->where('id', $id)->where('cafe_id', $cafe->id)->delete();
            return redirect()->route('vendor.meja.index')->with('success', 'Meja berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('vendor.meja.index')->with('error', 'Meja tidak dapat dihapus (mungkin sudah ada riwayat pesanan/booking pada meja ini).');
        }
    }
}