<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Pilihan:
     *   - Default: Hanya DemoSeeder (1 cafe contoh + 4 akun demo)
     *   - SEED_FULL_DATA=true: DemoSeeder + ManyDataSeeder (7 cafe + banyak data)
     *
     * Cara menjalankan:
     *   1. php artisan migrate:fresh --seed          (default, data minimal)
     *   2. SEED_FULL_DATA=true php artisan migrate:fresh --seed  (data lengkap)
     *   3. ./scripts/fresh-seed.sh                   (shortcut data lengkap)
     *   4. php artisan db:seed --class=ManyDataSeeder (tambah data tanpa reset)
     */
    public function run(): void
    {
        $this->call([
            DemoSeeder::class,
        ]);

        // Jika SEED_FULL_DATA=true, jalankan juga ManyDataSeeder
        if (env('SEED_FULL_DATA', false)) {
            $this->command?->info('');
            $this->command?->info('🚀 SEED_FULL_DATA=true → menjalankan ManyDataSeeder juga...');
            $this->call(ManyDataSeeder::class);
        }
    }
}