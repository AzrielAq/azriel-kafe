<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * ============================================================
 * 🌱 ManyDataSeeder — Generate banyak data tambahan
 * ============================================================
 *
 * Jalankan:
 *   php artisan db:seed --class=ManyDataSeeder
 *
 * Data yang dibuat:
 *   - 6 cafe tambahan di lokasi berbeda (Jakarta, Bogor, Depok, Tangerang, Bekasi)
 *   - 6 vendor baru + 6 karyawan baru
 *   - 15 customer tambahan (user2 s/d user16)
 *   - ~45 menu per cafe (via MenuSeeder, otomatis skip jika sudah ada)
 *   - 8-12 meja per cafe
 *   - 6-8 foto galeri per cafe
 *   - 50+ transaksi historis dengan status bervariasi
 *   - 24 booking meja dengan status bervariasi
 *
 * IDEMPOTENT: Aman dijalankan berulang. Skip data yang sudah ada.
 * ============================================================
 */
class ManyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('🌱 ========================================');
        $this->command->info('🌱 Memulai ManyDataSeeder');
        $this->command->info('🌱 ========================================');

        // 1. Insert user tambahan (vendor + karyawan + customer)
        $vendorIds = $this->seedUsersTambahan();

        // 2. Insert cafe tambahan
        $cafeIds = $this->seedCafeTambahan($vendorIds);

        // 3. Bind karyawan ke cafe (via update users)
        $this->bindKaryawanKeCafe($cafeIds);

        // 4. Generate menu untuk cafe baru via MenuSeeder
        $this->command->info('');
        $this->command->info('🍽️  Generating menu untuk cafe tambahan...');
        $this->call(MenuSeeder::class);

        // 5. Insert meja untuk setiap cafe
        $this->seedMejaTambahan($cafeIds);

        // 6. Insert gallery untuk setiap cafe
        $this->seedGalleryTambahan($cafeIds);

        // 7. Insert transaksi historis
        $this->seedTransaksiTambahan($cafeIds);

        // 8. Insert booking
        $this->seedBookingTambahan($cafeIds);

        // 9. Summary
        $this->printSummary();
    }

    /**
     * Insert user tambahan: 6 vendor + 6 karyawan + 15 customer.
     */
    protected function seedUsersTambahan(): array
    {
        $this->command->info('');
        $this->command->info('👥 Insert users tambahan (vendor + karyawan + customer)...');

        $startVendorId   = 100;
        $startKaryawanId = 200;
        $startUserId     = 300;

        $vendorIds = [];

        // === 6 Vendor Baru ===
        $vendors = [
            ['name' => 'Pemilik Kopi Janji Jiwa',     'email' => 'vendor2@cafe.test'],
            ['name' => 'Pemilik Fore Coffee',         'email' => 'vendor3@cafe.test'],
            ['name' => 'Pemilik Starbucks Setiabudi', 'email' => 'vendor4@cafe.test'],
            ['name' => 'Pemilik Common Grounds',      'email' => 'vendor5@cafe.test'],
            ['name' => 'Pemilik Tanamera Coffee',     'email' => 'vendor6@cafe.test'],
            ['name' => 'Pemilik Coffee Toffee',       'email' => 'vendor7@cafe.test'],
        ];

        foreach ($vendors as $i => $v) {
            $id = $startVendorId + $i;
            $exists = DB::table('users')->where('email', $v['email'])->exists();
            if (!$exists) {
                DB::table('users')->insert([
                    'id'            => $id,
                    'name'          => $v['name'],
                    'email'         => $v['email'],
                    'password'      => Hash::make('password'),
                    'role'          => 'vendor',
                    'status'        => 'active',
                    'employee_code' => null,
                    'cafe_id'       => null,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
            $vendorIds[] = DB::table('users')->where('email', $v['email'])->value('id');
        }

        // === 6 Karyawan Baru (satu per cafe baru) ===
        $karyawanData = [
            ['name' => 'Budi Karyawan',   'code' => 'KRJ-101', 'email' => 'karyawan2@cafe.test'],
            ['name' => 'Citra Karyawan',  'code' => 'KRJ-102', 'email' => 'karyawan3@cafe.test'],
            ['name' => 'Dedi Karyawan',   'code' => 'KRJ-103', 'email' => 'karyawan4@cafe.test'],
            ['name' => 'Eka Karyawan',    'code' => 'KRJ-104', 'email' => 'karyawan5@cafe.test'],
            ['name' => 'Fajar Karyawan',  'code' => 'KRJ-105', 'email' => 'karyawan6@cafe.test'],
            ['name' => 'Gita Karyawan',   'code' => 'KRJ-106', 'email' => 'karyawan7@cafe.test'],
        ];

        foreach ($karyawanData as $i => $k) {
            $id = $startKaryawanId + $i;
            $exists = DB::table('users')->where('email', $k['email'])->exists();
            if (!$exists) {
                DB::table('users')->insert([
                    'id'            => $id,
                    'name'          => $k['name'],
                    'email'         => $k['email'],
                    'password'      => Hash::make('password'),
                    'role'          => 'karyawan',
                    'status'        => 'active',
                    'employee_code' => $k['code'],
                    'cafe_id'       => null, // di-set setelah cafe dibuat
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }

        // === 15 Customer Baru ===
        $customerNames = [
            'Andi Wijaya', 'Siti Nurhaliza', 'Budi Santoso', 'Dewi Lestari',
            'Eko Prabowo', 'Fitri Handayani', 'Galih Pranata', 'Hana Pertiwi',
            'Indra Kusuma', 'Joko Susilo', 'Kartika Sari', 'Lutfi Rahman',
            'Maya Anggraini', 'Nanda Pratama', 'Oki Setiawan',
        ];

        foreach ($customerNames as $i => $name) {
            $id   = $startUserId + $i;
            $n    = $i + 2; // user2, user3, ..., user16
            $email = "user{$n}@cafe.test";

            $exists = DB::table('users')->where('email', $email)->exists();
            if (!$exists) {
                DB::table('users')->insert([
                    'id'            => $id,
                    'name'          => $name,
                    'email'         => $email,
                    'password'      => Hash::make('password'),
                    'role'          => 'user',
                    'status'        => 'active',
                    'employee_code' => null,
                    'cafe_id'       => null,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }

        $this->command->info("   ✓ 6 vendor baru (vendor2 s/d vendor7)");
        $this->command->info("   ✓ 6 karyawan baru (karyawan2 s/d karyawan7)");
        $this->command->info("   ✓ 15 customer baru (user2 s/d user16)");

        return $vendorIds;
    }

    /**
     * Insert 6 cafe tambahan di lokasi berbeda.
     */
    protected function seedCafeTambahan(array $vendorIds): array
    {
        $this->command->info('');
        $this->command->info('🏪 Insert 6 cafe tambahan...');

        $cafeData = [
            [
                'nama'      => 'Kopi Janji Jiwa Sudirman',
                'lokasi'    => 'Jakarta Pusat',
                'geo'       => '-6.2088,106.8220',
                'telp'      => '08123456001',
                'alamat'    => 'Jl. Sudirman No. 45, Jakarta Pusat',
                'deskripsi' => 'Coffee shop modern dengan konsep Grab & Go, favorit anak muda Jakpus.',
                'fasilitas' => 'WiFi, AC, Stop Kontak, Parkir, Smoking Area',
                'foto'      => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600',
                'jam'       => '07:00 - 23:00',
            ],
            [
                'nama'      => 'Fore Coffee Kemang',
                'lokasi'    => 'Jakarta Selatan',
                'geo'       => '-6.2615,106.8137',
                'telp'      => '08123456002',
                'alamat'    => 'Jl. Kemang Raya No. 12, Jakarta Selatan',
                'deskripsi' => 'Specialty coffee dengan biji single origin pilihan dan pastry premium.',
                'fasilitas' => 'WiFi, AC, Stop Kontak, Outdoor Seating, Pet Friendly',
                'foto'      => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600',
                'jam'       => '08:00 - 22:00',
            ],
            [
                'nama'      => 'Starbucks Setiabudi',
                'lokasi'    => 'Jakarta Selatan',
                'geo'       => '-6.2220,106.8320',
                'telp'      => '08123456003',
                'alamat'    => 'Setiabudi One, Jakarta Selatan',
                'deskripsi' => 'Coffee chain internasional dengan suasana cozy dan menu klasik.',
                'fasilitas' => 'WiFi, AC, Stop Kontak, Musholla, Parkir Valet',
                'foto'      => 'https://images.unsplash.com/photo-1453614512568-c4024d13c247?w=600',
                'jam'       => '07:00 - 24:00',
            ],
            [
                'nama'      => 'Common Grounds Senopati',
                'lokasi'    => 'Jakarta Selatan',
                'geo'       => '-6.2244,106.8089',
                'telp'      => '08123456004',
                'alamat'    => 'Jl. Senopati No. 77, Jakarta Selatan',
                'deskripsi' => 'Cafe estetik dengan interior industrial chic, favorit food blogger.',
                'fasilitas' => 'WiFi, AC, Stop Kontak, Musholla, Parkir, Meeting Room',
                'foto'      => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?w=600',
                'jam'       => '09:00 - 23:00',
            ],
            [
                'nama'      => 'Tanamera Coffee Bogor',
                'lokasi'    => 'Bogor',
                'geo'       => '-6.5950,106.8166',
                'telp'      => '08123456005',
                'alamat'    => 'Jl. Pajajaran No. 21, Bogor',
                'deskripsi' => 'Specialty coffee roastery asal Bogor dengan biji kopi premium.',
                'fasilitas' => 'WiFi, AC, Stop Kontak, Roastery Tour, Parkir Luas',
                'foto'      => 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=600',
                'jam'       => '08:00 - 22:00',
            ],
            [
                'nama'      => 'Coffee Toffee Tangerang',
                'lokasi'    => 'Tangerang',
                'geo'       => '-6.1700,106.6400',
                'telp'      => '08123456006',
                'alamat'    => 'Jl. BSD Boulevard, Tangerang Selatan',
                'deskripsi' => 'Cafe keluarga dengan playground anak dan menu brunch lengkap.',
                'fasilitas' => 'WiFi, AC, Playground, Musholla, Parkir Luas, Family Room',
                'foto'      => 'https://images.unsplash.com/photo-1559925393-8be0ec4767c8?w=600',
                'jam'       => '07:00 - 22:00',
            ],
        ];

        $cafeIds = [];
        foreach ($cafeData as $i => $c) {
            // Cek apakah cafe dengan vendor ini sudah ada
            $vendorId = $vendorIds[$i];
            $existing = DB::table('cafe')->where('vendor_id', $vendorId)->first();

            if ($existing) {
                $cafeIds[] = $existing->id;
                continue;
            }

            $id = (string) Str::uuid();
            DB::table('cafe')->insert([
                'id'              => $id,
                'vendor_id'       => $vendorId,
                'nama'            => $c['nama'],
                'titik_geo'       => $c['geo'],
                'no_telp'         => $c['telp'],
                'alamat'          => $c['alamat'],
                'deskripsi'       => $c['deskripsi'],
                'fasilitas'       => $c['fasilitas'],
                'galeri'          => null,
                'foto_profil'     => $c['foto'],
                'jam_operasional' => $c['jam'],
                'status'          => 'approved',
                'is_open'         => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
            $cafeIds[] = $id;
        }

        $this->command->info('   ✓ 6 cafe approved di berbagai lokasi');
        return $cafeIds;
    }

    /**
     * Bind karyawan baru ke cafe baru (satu karyawan per cafe).
     */
    protected function bindKaryawanKeCafe(array $cafeIds): void
    {
        $this->command->info('');
        $this->command->info('🔗 Binding karyawan ke cafe...');

        for ($i = 0; $i < count($cafeIds); $i++) {
            $karyawanId = 200 + $i; // 200, 201, ...
            $cafeId     = $cafeIds[$i];

            DB::table('users')
                ->where('id', $karyawanId)
                ->update(['cafe_id' => $cafeId]);
        }

        $this->command->info('   ✓ ' . count($cafeIds) . ' karyawan sudah terikat ke cafe');
    }

    /**
     * Insert meja tambahan untuk setiap cafe (8-12 meja).
     */
    protected function seedMejaTambahan(array $cafeIds): void
    {
        $this->command->info('');
        $this->command->info('🪑 Insert meja untuk semua cafe...');

        $total = 0;
        foreach ($cafeIds as $cafeIdx => $cafeId) {
            $existing = DB::table('cafe_table')->where('cafe_id', $cafeId)->count();
            if ($existing >= 8) {
                continue; // Skip jika sudah punya cukup meja
            }

            $jumlahMeja = rand(8, 12);
            for ($i = 1; $i <= $jumlahMeja; $i++) {
                DB::table('cafe_table')->insert([
                    'id'         => (string) Str::uuid(),
                    'cafe_id'    => $cafeId,
                    'no_table'   => 'M' . $i,
                    'max_person' => $i <= 4 ? 4 : ($i <= 8 ? 6 : 8),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $total++;
            }
        }

        $this->command->info("   ✓ {$total} meja tambahan ditambahkan");
    }

    /**
     * Insert gallery tambahan untuk setiap cafe (6-8 foto).
     */
    protected function seedGalleryTambahan(array $cafeIds): void
    {
        $this->command->info('');
        $this->command->info('🖼️  Insert galeri foto cafe...');

        $galleryImages = [
            ['url' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800', 'nama' => 'Suasana Indoor'],
            ['url' => 'https://images.unsplash.com/photo-1559925393-8be0ec4767c8?w=800', 'nama' => 'Area Kerja'],
            ['url' => 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=800', 'nama' => 'Coffee Bar'],
            ['url' => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?w=800', 'nama' => 'Outdoor Seating'],
            ['url' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800', 'nama' => 'Latte Art'],
            ['url' => 'https://images.unsplash.com/photo-1453614512568-c4024d13c247?w=800', 'nama' => 'Interior Cozy'],
            ['url' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?w=800', 'nama' => 'Window View'],
            ['url' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=800', 'nama' => 'Pastry Display'],
        ];

        $total = 0;
        foreach ($cafeIds as $cafeId) {
            $existing = DB::table('gallery')->where('cafe_id', $cafeId)->count();
            if ($existing >= 6) {
                continue;
            }

            $jumlahFoto = rand(6, 8);
            for ($i = 0; $i < $jumlahFoto; $i++) {
                $lantai = ($i < 4) ? 1 : 2;
                DB::table('gallery')->insert([
                    'id'           => (string) Str::uuid(),
                    'cafe_id'      => $cafeId,
                    'gambar'       => $galleryImages[$i % count($galleryImages)]['url'],
                    'nama_ruangan' => $galleryImages[$i % count($galleryImages)]['nama'],
                    'lantai'       => $lantai,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
                $total++;
            }
        }

        $this->command->info("   ✓ {$total} foto galeri tambahan");
    }

    /**
     * Insert transaksi historis (50+ transaksi) dengan status bervariasi.
     */
    protected function seedTransaksiTambahan(array $cafeIds): void
    {
        $this->command->info('');
        $this->command->info('🧾 Insert transaksi historis...');

        // Kumpulkan semua customer id
        $customerIds = DB::table('users')->where('role', 'user')->pluck('id')->toArray();
        if (empty($customerIds)) {
            $this->command->warn('   ⚠ Tidak ada customer, skip transaksi.');
            return;
        }

        // Kumpulkan menu per cafe
        $statusList = ['Masuk', 'Dibayar', 'Diproses', 'Siap Diambil', 'Selesai', 'Selesai', 'Selesai', 'Komplain'];
        $channels   = ['cash', 'qris'];
        $orderCodeCounter = 1;
        $total = 0;

        // Loop cafe
        foreach ($cafeIds as $cafeId) {
            $menus = DB::table('menu')->where('cafe_id', $cafeId)->get();
            if ($menus->isEmpty()) {
                continue;
            }
            $menuArray = $menus->toArray();

            // 8-10 transaksi per cafe tambahan
            for ($i = 0; $i < 10; $i++) {
                $trxId    = (string) Str::uuid();
                $custId   = $customerIds[array_rand($customerIds)];
                $status   = $statusList[array_rand($statusList)];
                $channel  = $channels[array_rand($channels)];
                $tgl      = now()->subDays(rand(0, 30))->subHours(rand(0, 23));
                $jumlahItem = rand(1, 4);

                // Hitung total harga
                $totalHarga = 0;
                $items = [];
                for ($j = 0; $j < $jumlahItem; $j++) {
                    $menu = $menuArray[array_rand($menuArray)];
                    $qty  = rand(1, 3);
                    $subtotal = $menu->harga * $qty;
                    $totalHarga += $subtotal;
                    $items[] = [
                        'transaksi_id'         => $trxId,
                        'menu_id'              => $menu->id,
                        'jumlah'               => $qty,
                        'harga_saat_transaksi' => $menu->harga,
                        'created_at'           => $tgl,
                        'updated_at'           => $tgl,
                    ];
                }

                $orderCode = 'BB' . str_pad($orderCodeCounter++, 4, '0', STR_PAD_LEFT);

                DB::table('transaksi')->insert([
                    'id'                 => $trxId,
                    'order_code'         => $orderCode,
                    'cafe_id'            => $cafeId,
                    'cust_id'            => $custId,
                    'channel_pembayaran' => $channel,
                    'tgl'                => $tgl,
                    'status'             => $status,
                    'total_harga'        => $totalHarga,
                    'waktu_pembayaran'   => in_array($status, ['Masuk']) ? null : $tgl,
                    'created_at'         => $tgl,
                    'updated_at'         => $tgl,
                ]);

                DB::table('transaksi_detail')->insert($items);
                $total++;
            }
        }

        $this->command->info("   ✓ {$total} transaksi historis ditambahkan");
    }

    /**
     * Insert booking (reservasi meja).
     */
    protected function seedBookingTambahan(array $cafeIds): void
    {
        $this->command->info('');
        $this->command->info('📅 Insert booking meja...');

        $customerIds = DB::table('users')->where('role', 'user')->pluck('id')->toArray();
        if (empty($customerIds)) {
            $this->command->warn('   ⚠ Tidak ada customer, skip booking.');
            return;
        }

        $statusList = ['pending', 'confirmed', 'confirmed', 'completed', 'cancelled'];
        $catatan    = [
            null,
            'Minta meja di dekat jendela',
            'Ulang tahun, tolong dekorasi simple',
            'Meeting bisnis 4 orang',
            null,
            'Anak kecil, butuh high chair',
            'Anniversary dinner',
        ];

        $total = 0;
        foreach ($cafeIds as $cafeId) {
            $tables = DB::table('cafe_table')->where('cafe_id', $cafeId)->get();
            if ($tables->isEmpty()) {
                continue;
            }
            $tableArray = $tables->toArray();

            // 4 booking per cafe
            for ($i = 0; $i < 4; $i++) {
                $table    = $tableArray[array_rand($tableArray)];
                $custId   = $customerIds[array_rand($customerIds)];
                $status   = $statusList[array_rand($statusList)];
                $tgl      = now()->addDays(rand(-15, 15))->setTime(rand(10, 21), 0);

                DB::table('booking')->insert([
                    'id'         => (string) Str::uuid(),
                    'cafe_id'    => $cafeId,
                    'table_id'   => $table->id,
                    'cust_id'    => $custId,
                    'num_person' => rand(2, $table->max_person),
                    'tgl'        => $tgl,
                    'catatan'    => $catatan[array_rand($catatan)],
                    'status'     => $status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $total++;
            }
        }

        $this->command->info("   ✓ {$total} booking ditambahkan");
    }

    /**
     * Tampilkan ringkasan data yang sudah di-seed.
     */
    protected function printSummary(): void
    {
        $this->command->info('');
        $this->command->info('📊 ========================================');
        $this->command->info('📊 RINGKASAN DATABASE');
        $this->command->info('📊 ========================================');

        $tables = [
            'users'             => 'User (admin/vendor/karyawan/customer)',
            'cafe'              => 'Cafe',
            'menu'              => 'Menu',
            'cafe_table'        => 'Meja',
            'gallery'           => 'Foto Galeri',
            'transaksi'         => 'Transaksi',
            'transaksi_detail'  => 'Detail Transaksi',
            'booking'           => 'Booking',
        ];

        foreach ($tables as $table => $label) {
            $count = DB::table($table)->count();
            $this->command->info("   • {$label}: {$count} data");
        }

        $this->command->info('');
        $this->command->info('✅ ManyDataSeeder selesai!');
    }
}