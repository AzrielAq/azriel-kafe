<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Standarisasi 4 kategori menu:
     *   - makanan_berat : Makanan Berat (nasi, mie, roti berat)
     *   - dessert       : Dessert / Makanan Manis
     *   - kopi          : Minuman Kopi
     *   - non_kopi      : Minuman Non-Kopi (teh, jus, soda, dll)
     */
    public function up(): void
    {
        // 1. Normalisasi data lama → kategori baru
        // "Minuman" lama akan dibagi menjadi kopi/non_kopi berdasarkan nama menu
        $menus = DB::table('menu')->where('kategori', 'Minuman')->get();
        foreach ($menus as $m) {
            $nama = strtolower($m->nama_menu);
            // Deteksi kopi
            $isCoffee = str_contains($nama, 'kopi') || str_contains($nama, 'coffee')
                || str_contains($nama, 'latte') || str_contains($nama, 'cappuccino')
                || str_contains($nama, 'espresso') || str_contains($nama, 'americano')
                || str_contains($nama, 'macchiato') || str_contains($nama, 'mocha');
            DB::table('menu')->where('id', $m->id)->update([
                'kategori' => $isCoffee ? 'kopi' : 'non_kopi',
            ]);
        }

        // "Makanan" lama yang manis-manis → dessert
        $makanan = DB::table('menu')->where('kategori', 'Makanan')->get();
        foreach ($makanan as $m) {
            $nama = strtolower($m->nama_menu);
            $isDessert = str_contains($nama, 'croissant') || str_contains($nama, 'roti')
                || str_contains($nama, 'cake') || str_contains($nama, 'kue')
                || str_contains($nama, 'donat') || str_contains($nama, 'brownies')
                || str_contains($nama, 'pudding') || str_contains($nama, 'pancake')
                || str_contains($nama, 'waffle') || str_contains($nama, 'cookie');
            DB::table('menu')->where('id', $m->id)->update([
                'kategori' => $isDessert ? 'dessert' : 'makanan_berat',
            ]);
        }

        // 2. Menu yang kategorinya masih null/kosong → default ke non_kopi
        DB::table('menu')
            ->whereNull('kategori')
            ->orWhere('kategori', '')
            ->update(['kategori' => 'non_kopi']);

        // 3. Sanitasi kategori yang tidak valid
        $validKategori = ['makanan_berat', 'dessert', 'kopi', 'non_kopi'];
        $invalid = DB::table('menu')
            ->whereNotIn('kategori', $validKategori)
            ->get();
        foreach ($invalid as $m) {
            DB::table('menu')->where('id', $m->id)->update(['kategori' => 'non_kopi']);
        }
    }

    public function down(): void
    {
        // Tidak perlu rollback data, migration ini hanya menormalkan data
    }
};