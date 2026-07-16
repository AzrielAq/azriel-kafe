<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Voucher;
use App\Models\Review;
use App\Models\Favorite;
use App\Models\Notification;

/**
 * ============================================================
 * 🌟 FeatureSeeder — Sample data untuk fitur baru
 * ============================================================
 * - Voucher (promo diskon)
 * - Reviews & ratings
 * - Favorites (cafe favorit user)
 * - Notifications
 *
 * Jalankan: php artisan db:seed --class=FeatureSeeder
 * ============================================================
 */
class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('🌟 Memulai FeatureSeeder...');

        $this->seedVouchers();
        $this->seedReviews();
        $this->seedFavorites();
        $this->seedNotifications();
        $this->updateCafeRatings();

        $this->command->info('');
        $this->command->info('✅ FeatureSeeder selesai!');
    }

    /**
     * Seed voucher contoh (4 voucher).
     */
    protected function seedVouchers(): void
    {
        $this->command->info('');
        $this->command->info('🎟️  Insert vouchers...');

        $cafeIds = DB::table('cafe')->where('status', 'approved')->pluck('id')->toArray();

        $vouchers = [
            [
                'cafe_id'        => null, // berlaku untuk semua cafe
                'kode'           => 'WELCOME10',
                'nama'           => 'Diskon Selamat Datang 10%',
                'tipe'           => 'persen',
                'nilai'          => 10,
                'min_transaksi'  => 30000,
                'max_diskon'     => 15000,
                'kuota'          => 100,
                'berlaku_dari'   => now()->subDays(7),
                'berlaku_hingga' => now()->addMonths(3),
                'is_active'      => true,
            ],
            [
                'cafe_id'        => null,
                'kode'           => 'HEMAT20K',
                'nama'           => 'Potongan Langsung Rp 20.000',
                'tipe'           => 'nominal',
                'nilai'          => 20000,
                'min_transaksi'  => 100000,
                'max_diskon'     => null,
                'kuota'          => 50,
                'berlaku_dari'   => now()->subDays(3),
                'berlaku_hingga' => now()->addMonths(2),
                'is_active'      => true,
            ],
            [
                'cafe_id'        => $cafeIds[0] ?? null,
                'kode'           => 'KOPI25',
                'nama'           => 'Diskon 25% Menu Kopi',
                'tipe'           => 'persen',
                'nilai'          => 25,
                'min_transaksi'  => 25000,
                'max_diskon'     => 20000,
                'kuota'          => 30,
                'berlaku_dari'   => now(),
                'berlaku_hingga' => now()->addMonth(),
                'is_active'      => true,
            ],
            [
                'cafe_id'        => $cafeIds[1] ?? null,
                'kode'           => 'GRAND15',
                'nama'           => 'Promo Grand Opening 15%',
                'tipe'           => 'persen',
                'nilai'          => 15,
                'min_transaksi'  => 50000,
                'max_diskon'     => 25000,
                'kuota'          => 0, // unlimited
                'berlaku_dari'   => now()->subDays(14),
                'berlaku_hingga' => now()->addMonths(6),
                'is_active'      => true,
            ],
            [
                'cafe_id'        => null,
                'kode'           => 'WEEKEND50',
                'nama'           => 'Weekend Special 50K',
                'tipe'           => 'nominal',
                'nilai'          => 50000,
                'min_transaksi'  => 200000,
                'max_diskon'     => null,
                'kuota'          => 20,
                'berlaku_dari'   => now(),
                'berlaku_hingga' => now()->addMonths(2),
                'is_active'      => true,
            ],
        ];

        foreach ($vouchers as $v) {
            $exists = DB::table('vouchers')->where('kode', $v['kode'])->exists();
            if (!$exists) {
                $v['created_at'] = now();
                $v['updated_at'] = now();
                DB::table('vouchers')->insert($v);
            }
        }

        $this->command->info('   ✓ ' . count($vouchers) . ' voucher ditambahkan');
    }

    /**
     * Seed reviews dari customer.
     */
    protected function seedReviews(): void
    {
        $this->command->info('');
        $this->command->info('⭐ Insert reviews...');

        $customers = DB::table('users')->where('role', 'user')->pluck('id')->toArray();
        $cafes     = DB::table('cafe')->where('status', 'approved')->pluck('id')->toArray();

        if (empty($customers) || empty($cafes)) {
            $this->command->warn('   ⚠ Tidak ada customer atau cafe, skip reviews.');
            return;
        }

        $sampleReviews = [
            ['rating' => 5, 'komentar' => 'Tempatnya cozy banget, barista ramah, kopi mantap! Pasti balik lagi.'],
            ['rating' => 5, 'komentar' => 'WiFi kencang, suasana tenang, cocok buat kerja. Menu variatif.'],
            ['rating' => 4, 'komentar' => 'Kopi enak, harga standar. Parkir agak sempit tapi overall recommended.'],
            ['rating' => 5, 'komentar' => 'Pelayanan cepat, makanan enak, tempat aesthetic. Suka banget!'],
            ['rating' => 4, 'komentar' => 'Tempat instagrammable, harga sedikit pricey tapi worth it.'],
            ['rating' => 5, 'komentar' => 'Best coffee shop di area ini. Latte art-nya keren!'],
            ['rating' => 3, 'komentar' => 'Lumayan, tapi terlalu ramai saat weekend.'],
            ['rating' => 5, 'komentar' => 'Suka banget sama desserts-nya. Croissant almond juara!'],
            ['rating' => 4, 'komentar' => 'Menu vegan-friendly, staff helpful. Toilet bersih.'],
            ['rating' => 5, 'komentar' => 'Tempat meeting yang pas. Meeting room-nya lengkap dengan proyektor.'],
            ['rating' => 4, 'komentar' => 'Tempatnya nyaman buat nongkrong lama. Banyak colokan listrik.'],
            ['rating' => 5, 'komentar' => 'Cafe favorit saya! Sudah langganan 2 tahun.'],
            ['rating' => 4, 'komentar' => 'Recommended! Menu Indonesian food-nya enak dan harga reasonable.'],
            ['rating' => 5, 'komentar' => 'Owner & barista sangat friendly. Pasti balik lagi!'],
            ['rating' => 3, 'komentar' => 'Cafe-nya oke, tapi kurang variasi dessert.'],
        ];

        $total = 0;
        foreach ($cafes as $cafeId) {
            // 4-6 review per cafe
            $numReviews = rand(4, 6);
            for ($i = 0; $i < $numReviews; $i++) {
                $review = $sampleReviews[array_rand($sampleReviews)];
                $userId = $customers[array_rand($customers)];
                $isAnon = (bool) rand(0, 3); // 25% anonymous

                // Cek apakah sudah ada review dari user ini di cafe ini
                $exists = DB::table('reviews')
                    ->where('user_id', $userId)
                    ->where('cafe_id', $cafeId)
                    ->exists();
                if ($exists) continue;

                DB::table('reviews')->insert([
                    'user_id'      => $userId,
                    'cafe_id'      => $cafeId,
                    'rating'       => $review['rating'],
                    'komentar'     => $review['komentar'],
                    'is_anonymous' => $isAnon,
                    'created_at'   => now()->subDays(rand(0, 60)),
                    'updated_at'   => now()->subDays(rand(0, 60)),
                ]);
                $total++;
            }
        }

        $this->command->info("   ✓ {$total} review ditambahkan");
    }

    /**
     * Seed favorites (user favorit cafe).
     */
    protected function seedFavorites(): void
    {
        $this->command->info('');
        $this->command->info('❤️  Insert favorites...');

        $customers = DB::table('users')->where('role', 'user')->pluck('id')->toArray();
        $cafes     = DB::table('cafe')->where('status', 'approved')->pluck('id')->toArray();

        if (empty($customers) || empty($cafes)) {
            return;
        }

        $total = 0;
        foreach ($customers as $userId) {
            // 1-3 favorit per user
            $numFav = rand(1, 3);
            $shuffledCafes = $cafes;
            shuffle($shuffledCafes);
            $selected = array_slice($shuffledCafes, 0, $numFav);

            foreach ($selected as $cafeId) {
                $exists = DB::table('favorites')
                    ->where('user_id', $userId)
                    ->where('cafe_id', $cafeId)
                    ->exists();
                if ($exists) continue;

                DB::table('favorites')->insert([
                    'user_id'    => $userId,
                    'cafe_id'    => $cafeId,
                    'created_at' => now()->subDays(rand(0, 30)),
                    'updated_at' => now()->subDays(rand(0, 30)),
                ]);
                $total++;
            }
        }

        $this->command->info("   ✓ {$total} favorit ditambahkan");
    }

    /**
     * Seed notifications untuk user.
     */
    protected function seedNotifications(): void
    {
        $this->command->info('');
        $this->command->info('🔔 Insert notifications...');

        $customers = DB::table('users')->where('role', 'user')->pluck('id')->toArray();
        if (empty($customers)) return;

        $templates = [
            ['tipe' => 'promo',  'judul' => '🎉 Voucher Baru!', 'icon' => 'tag', 'warna' => 'warning', 'pesan' => 'Gunakan kode WELCOME10 untuk diskon 10% (maks Rp 15.000).'],
            ['tipe' => 'promo',  'judul' => '☕ Weekend Sale',  'icon' => 'mug-hot', 'warna' => 'warning', 'pesan' => 'Diskon hingga 50% untuk semua menu kopi setiap weekend!'],
            ['tipe' => 'pesanan','judul' => '✅ Pesanan Selesai','icon' => 'check-circle', 'warna' => 'success', 'pesan' => 'Pesanan AA01 telah selesai. Terima kasih! Jangan lupa kasih rating.'],
            ['tipe' => 'booking','judul' => '📅 Booking Dikonfirmasi', 'icon' => 'calendar-check', 'warna' => 'success', 'pesan' => 'Booking meja Anda di Kopi Kenangan telah dikonfirmasi.'],
            ['tipe' => 'sistem', 'judul' => '👋 Selamat Datang', 'icon' => 'hand-wave', 'warna' => 'primary', 'pesan' => 'Selamat datang di JakBar Cafe Hub! Temukan cafe terbaik di sekitarmu.'],
            ['tipe' => 'promo',  'judul' => '🎁 Cashback 50K', 'icon' => 'gift', 'warna' => 'warning', 'pesan' => 'Dapatkan cashback Rp 50.000 untuk transaksi minimum Rp 200.000.'],
            ['tipe' => 'pesanan','judul' => '🚀 Pesanan Diproses', 'icon' => 'blender', 'warna' => 'info', 'pesan' => 'Barista sedang membuat pesanan Anda. Mohon ditunggu sebentar.'],
        ];

        $total = 0;
        foreach ($customers as $userId) {
            // 3-5 notifikasi per user
            $numNotif = rand(3, 5);
            $shuffled = $templates;
            shuffle($shuffled);
            $selected = array_slice($shuffled, 0, $numNotif);

            foreach ($selected as $t) {
                DB::table('notifications')->insert([
                    'user_id'  => $userId,
                    'tipe'     => $t['tipe'],
                    'judul'    => $t['judul'],
                    'pesan'    => $t['pesan'],
                    'icon'     => $t['icon'],
                    'warna'    => $t['warna'],
                    'link'     => '/',
                    'is_read'  => (bool) rand(0, 1),
                    'created_at' => now()->subHours(rand(1, 168)),
                    'updated_at' => now()->subHours(rand(1, 168)),
                ]);
                $total++;
            }
        }

        $this->command->info("   ✓ {$total} notifikasi ditambahkan");
    }

    /**
     * Update rating cafe berdasarkan reviews.
     */
    protected function updateCafeRatings(): void
    {
        $this->command->info('');
        $this->command->info('📊 Update cafe rating...');

        $cafes = DB::table('cafe')->where('status', 'approved')->pluck('id');
        $total = 0;

        foreach ($cafes as $cafeId) {
            $stats = DB::table('reviews')
                ->where('cafe_id', $cafeId)
                ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')
                ->first();

            DB::table('cafe')
                ->where('id', $cafeId)
                ->update([
                    'avg_rating'    => $stats && $stats->total > 0 ? round($stats->avg_rating, 2) : 0,
                    'total_reviews' => $stats ? (int) $stats->total : 0,
                ]);
            $total++;
        }

        $this->command->info("   ✓ {$total} cafe diupdate ratingnya");
    }
}