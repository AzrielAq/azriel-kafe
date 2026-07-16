<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // USERS — admin, vendor, karyawan, pelanggan
        // ============================================================
        $adminId    = 1;
        $vendorId   = 2;
        $userId     = 3;
        $karyawanId = 4;

        DB::table('users')->insert([
            [
                'id'            => $adminId,
                'name'          => 'Admin JakBar Cafe Hub',
                'email'         => 'admin@cafe.test',
                'password'      => Hash::make('password'),
                'role'          => 'admin',
                'status'        => 'active',
                'employee_code' => null,
                'cafe_id'       => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'id'            => $vendorId,
                'name'          => 'Pemilik Kopi Kenangan',
                'email'         => 'vendor@cafe.test',
                'password'      => Hash::make('password'),
                'role'          => 'vendor',
                'status'        => 'active',
                'employee_code' => null,
                'cafe_id'       => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'id'            => $karyawanId,
                'name'          => 'Andi Karyawan',
                'email'         => 'karyawan@cafe.test',
                'password'      => Hash::make('password'),
                'role'          => 'karyawan',
                'status'        => 'active',
                'employee_code' => 'KRJ-001',
                // cafe_id akan di-set setelah cafe dibuat
                'cafe_id'       => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'id'            => $userId,
                'name'          => 'Pelanggan Demo',
                'email'         => 'user@cafe.test',
                'password'      => Hash::make('password'),
                'role'          => 'user',
                'status'        => 'active',
                'employee_code' => null,
                'cafe_id'       => null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);

        // ============================================================
        // CAFE
        // ============================================================
        $cafeId = (string) Str::uuid();
        DB::table('cafe')->insert([
            'id'              => $cafeId,
            'vendor_id'       => $vendorId,
            'nama'            => 'Kopi Kenangan Barat',
            'titik_geo'       => '-6.2,106.8',
            'no_telp'         => '08123456789',
            'alamat'          => 'Jl. Sudirman No. 1, Jakarta',
            'deskripsi'       => 'Coffee shop cozy dengan WiFi kencang, menu lengkap dari kopi specialty hingga dessert premium.',
            'fasilitas'       => 'WiFi, AC, Stop Kontak, Musholla, Parkir',
            'galeri'          => null,
            'foto_profil'     => 'https://images.unsplash.com/photo-1453614512568-c4024d13c247?w=600',
            'jam_operasional' => '08:00 - 22:00',
            'status'          => 'approved',
            'is_open'         => 1,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        // Bind karyawan ke cafe
        DB::table('users')->where('id', $karyawanId)->update(['cafe_id' => $cafeId]);

        // ============================================================
        // MENU — panggil MenuSeeder agar 4 kategori terisi penuh
        // ============================================================
        $this->call(MenuSeeder::class);

        // Ambil id menu untuk sample transaksi
        $menuIds = DB::table('menu')->where('cafe_id', $cafeId)->orderBy('kategori')->orderBy('nama_menu')->pluck('id')->toArray();
        $kopiId      = DB::table('menu')->where('cafe_id', $cafeId)->where('kategori', 'kopi')->first()->id;
        $makananId   = DB::table('menu')->where('cafe_id', $cafeId)->where('kategori', 'makanan_berat')->first()->id;
        $dessertId   = DB::table('menu')->where('cafe_id', $cafeId)->where('kategori', 'dessert')->first()->id;

        // ============================================================
        // CAFE TABLES (meja)
        // ============================================================
        for ($i = 1; $i <= 6; $i++) {
            DB::table('cafe_table')->insert([
                'id'         => (string) Str::uuid(),
                'cafe_id'    => $cafeId,
                'no_table'   => 'M' . $i,
                'max_person' => $i <= 3 ? 4 : ($i <= 5 ? 6 : 8),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ============================================================
        // GALLERY
        // ============================================================
        $gallery = [
            ['url' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800', 'nama' => 'Suasana Indoor'],
            ['url' => 'https://images.unsplash.com/photo-1559925393-8be0ec4767c8?w=800', 'nama' => 'Area Kerja'],
            ['url' => 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=800', 'nama' => 'Coffee Bar'],
            ['url' => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?w=800', 'nama' => 'Outdoor'],
        ];
        foreach ($gallery as $i => $g) {
            DB::table('gallery')->insert([
                'id'           => (string) Str::uuid(),
                'cafe_id'      => $cafeId,
                'gambar'       => $g['url'],
                'nama_ruangan' => $g['nama'],
                'lantai'       => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        // ============================================================
        // SAMPLE TRANSAKSI
        // ============================================================
        $trxId = (string) Str::uuid();
        DB::table('transaksi')->insert([
            'id'                 => $trxId,
            'order_code'         => 'AA01',
            'cafe_id'            => $cafeId,
            'cust_id'            => $userId,
            'channel_pembayaran' => 'cash',
            'tgl'                => now(),
            'status'             => 'Diproses',
            'total_harga'        => 47000,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        DB::table('transaksi_detail')->insert([
            [
                'transaksi_id'         => $trxId,
                'menu_id'              => $kopiId,
                'jumlah'               => 1,
                'harga_saat_transaksi' => 22000,
                'created_at'           => now(),
                'updated_at'           => now(),
            ],
            [
                'transaksi_id'         => $trxId,
                'menu_id'              => $makananId,
                'jumlah'               => 1,
                'harga_saat_transaksi' => 28000,
                'created_at'           => now(),
                'updated_at'           => now(),
            ],
        ]);
    }
}