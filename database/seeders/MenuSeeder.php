<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Seeder khusus menu untuk mengisi cafe dengan banyak variasi
 * menu pada 4 kategori: makanan_berat, dessert, kopi, non_kopi.
 *
 * Jalankan: php artisan db:seed --class=MenuSeeder
 */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $cafes = DB::table('cafe')->where('status', 'approved')->get();

        if ($cafes->isEmpty()) {
            $this->command?->warn('Tidak ada cafe approved. Jalankan DemoSeeder dulu.');
            return;
        }

        foreach ($cafes as $cafe) {
            // Hapus menu lama cafe ini untuk idempotent
            DB::table('menu')->where('cafe_id', $cafe->id)->delete();

            $this->seedMenuForCafe($cafe->id, $cafe->nama);
        }
    }

    /**
     * Seed 4 kategori menu untuk satu cafe.
     */
    protected function seedMenuForCafe(string $cafeId, string $cafeName): void
    {
        $menuData = [
            // ============================================================
            // MAKANAN BERAT
            // ============================================================
            'makanan_berat' => [
                ['nama' => 'Nasi Goreng Spesial',     'harga' => 28000, 'deskripsi' => 'Nasi goreng dengan telur, ayam, dan sayuran segar.'],
                ['nama' => 'Nasi Ayam Geprek',         'harga' => 30000, 'deskripsi' => 'Ayam geprek pedas dengan nasi hangat dan lalapan.'],
                ['nama' => 'Mie Goreng Jawa',          'harga' => 25000, 'deskripsi' => 'Mie goreng dengan bumbu Jawa yang kaya rempah.'],
                ['nama' => 'Indomie Telur Kornet',     'harga' => 18000, 'deskripsi' => 'Indomie rebus dengan telur, kornet, dan sayuran.'],
                ['nama' => 'Spaghetti Bolognese',      'harga' => 35000, 'deskripsi' => 'Spaghetti dengan saus bolognese daging sapi cincang.'],
                ['nama' => 'Nasi Uduk Komplit',        'harga' => 22000, 'deskripsi' => 'Nasi uduk dengan ayam goreng, tempe, dan sambal.'],
                ['nama' => 'Bakmi Godhog Spesial',     'harga' => 28000, 'deskripsi' => 'Bakmi kuah dengan topping ayam, bakso, dan pangsit.'],
                ['nama' => 'Nasi Lemak Ayam Goreng',   'harga' => 32000, 'deskripsi' => 'Nasi lemak dengan ayam goreng, sambal, dan timun.'],
                ['nama' => 'Roti Bakar Telur Sosis',   'harga' => 20000, 'deskripsi' => 'Roti bakar tebal dengan telur, sosis, dan keju leleh.'],
                ['nama' => 'Rice Bowl Beef Teriyaki',  'harga' => 38000, 'deskripsi' => 'Nasi dengan daging sapi saus teriyaki dan sayuran panggang.'],
            ],

            // ============================================================
            // DESSERT
            // ============================================================
            'dessert' => [
                ['nama' => 'Croissant Coklat',         'harga' => 22000, 'deskripsi' => 'Croissant renyah dengan isian coklat premium.'],
                ['nama' => 'Croissant Almond',         'harga' => 24000, 'deskripsi' => 'Croissant dengan topping almond dan gula halus.'],
                ['nama' => 'Roti Bakar Coklat Keju',   'harga' => 18000, 'deskripsi' => 'Roti bakar tebal dengan meses coklat dan keju cheddar.'],
                ['nama' => 'Roti Bakar Srikaya',       'harga' => 16000, 'deskripsi' => 'Roti bakar dengan selai srikaya pandan wangi.'],
                ['nama' => 'Pudding Caramel',          'harga' => 15000, 'deskripsi' => 'Pudding lembut dengan saus karamel manis.'],
                ['nama' => 'Pancake Madu',             'harga' => 25000, 'deskripsi' => 'Pancake tebal dengan madu murni dan buah segar.'],
                ['nama' => 'Waffle Belgium',           'harga' => 28000, 'deskripsi' => 'Waffle Belgia renyah dengan es krim vanilla dan stroberi.'],
                ['nama' => 'Brownies Coklat',          'harga' => 18000, 'deskripsi' => 'Brownies fudgy dengan lelehan dark chocolate.'],
                ['nama' => 'Donat Gula',               'harga' => 12000, 'deskripsi' => 'Donat lembut dengan taburan gula halus.'],
                ['nama' => 'Cheesecake Slice',         'harga' => 26000, 'deskripsi' => 'Potongan cheesecake New York dengan stroberi segar.'],
                ['nama' => 'Tiramisu Cup',             'harga' => 22000, 'deskripsi' => 'Tiramisu Italia dalam cup dengan taburan kakao.'],
                ['nama' => 'Cookies Coklat Chip',      'harga' => 14000, 'deskripsi' => 'Cookies renyah dengan chip coklat premium (isi 3 pcs).'],
            ],

            // ============================================================
            // KOPI
            // ============================================================
            'kopi' => [
                ['nama' => 'Kopi Susu Gula Aren',      'harga' => 22000, 'deskripsi' => 'Espresso dengan susu segar dan gula aren cair.'],
                ['nama' => 'Es Kopi Tubruk',            'harga' => 15000, 'deskripsi' => 'Kopi tubruk traditional diseduh dengan air panas/es.'],
                ['nama' => 'Cappuccino',               'harga' => 26000, 'deskripsi' => 'Espresso dengan susu steamed dan foam creamy.'],
                ['nama' => 'Cafe Latte',               'harga' => 25000, 'deskripsi' => 'Espresso dengan susu steamed, rasa creamy ringan.'],
                ['nama' => 'Americano',                'harga' => 20000, 'deskripsi' => 'Espresso shot dengan air panas, rasa kopi kuat.'],
                ['nama' => 'Espresso Single',          'harga' => 18000, 'deskripsi' => 'Single shot espresso murni, untuk penikmat kopi sejati.'],
                ['nama' => 'Caramel Macchiato',        'harga' => 29000, 'deskripsi' => 'Espresso dengan susu, vanilla, dan saus karamel.'],
                ['nama' => 'Mocha Latte',              'harga' => 28000, 'deskripsi' => 'Perpaduan espresso, susu, dan coklat premium.'],
                ['nama' => 'Affogato',                 'harga' => 30000, 'deskripsi' => 'Espresso panas dituang di atas es krim vanilla.'],
                ['nama' => 'Cold Brew',                'harga' => 24000, 'deskripsi' => 'Kopi diseduh dingin 12 jam, rasa smooth dan rendah asam.'],
                ['nama' => 'Vietnamese Drip Coffee',   'harga' => 23000, 'deskripsi' => 'Kopi Vietnam dengan susu kental manis.'],
                ['nama' => 'Kopi Luwak (Special)',     'harga' => 55000, 'deskripsi' => 'Kopi premium dengan cita rasa unik dan aroma khas.'],
            ],

            // ============================================================
            // NON KOPI
            // ============================================================
            'non_kopi' => [
                ['nama' => 'Es Teh Manis',             'harga' => 8000,  'deskripsi' => 'Teh tubruk dingin dengan gula pasir.'],
                ['nama' => 'Es Teh Lemon',             'harga' => 12000, 'deskripsi' => 'Teh dengan perasan lemon segar dan sedikit madu.'],
                ['nama' => 'Teh Tarik',                'harga' => 15000, 'deskripsi' => 'Teh susu dengan teknik tarik khas Malaysia.'],
                ['nama' => 'Thai Tea',                 'harga' => 18000, 'deskripsi' => 'Teh Thailand dengan susu evaporasi dan gula aren.'],
                ['nama' => 'Matcha Latte',             'harga' => 25000, 'deskripsi' => 'Bubuk matcha premium dengan susu steamed.'],
                ['nama' => 'Chocolate Milk',           'harga' => 18000, 'deskripsi' => 'Coklat susu creamy dengan topping whipped cream.'],
                ['nama' => 'Jus Alpukat',              'harga' => 20000, 'deskripsi' => 'Jus alpukat segar dengan susu coklat.'],
                ['nama' => 'Jus Mangga',               'harga' => 18000, 'deskripsi' => 'Jus mangga harum manis tanpa tambahan gula.'],
                ['nama' => 'Jus Strawberry',           'harga' => 22000, 'deskripsi' => 'Jus strawberry segar dengan yoghurt.'],
                ['nama' => 'Lemon Squash',             'harga' => 16000, 'deskripsi' => 'Perasan lemon dengan soda dan sirup vanilla.'],
                ['nama' => 'Milo Dinosaurus',          'harga' => 15000, 'deskripsi' => 'Es Milo dengan tambahan Milo bubuk di atasnya.'],
                ['nama' => 'Air Mineral',              'harga' => 5000,  'deskripsi' => 'Air mineral botol 600ml.'],
                ['nama' => 'Soda Gembira',             'harga' => 14000, 'deskripsi' => 'Soda dengan susu dan sirup cocopandan.'],
            ],
        ];

        // Daftar gambar default per kategori untuk konsistensi visual
        $defaultImages = [
            'makanan_berat' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=500',
            'dessert'       => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=500',
            'kopi'          => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500',
            'non_kopi'      => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=500',
        ];

        $now = now();

        foreach ($menuData as $kategori => $items) {
            foreach ($items as $item) {
                DB::table('menu')->insert([
                    'id'         => (string) Str::uuid(),
                    'cafe_id'    => $cafeId,
                    'nama_menu'  => $item['nama'],
                    'kategori'   => $kategori,
                    'harga'      => $item['harga'],
                    'deskripsi'  => $item['deskripsi'],
                    'gambar'     => $defaultImages[$kategori],
                    'status'     => 'tersedia',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $total = collect($menuData)->sum(fn($i) => count($i));
        $this->command?->info("✓ Cafe '{$cafeName}': {$total} menu ditambahkan ({$total} total).");
    }
}