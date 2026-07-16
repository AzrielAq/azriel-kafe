<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AutoCompleteOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Contoh penggunaan:
     *   php artisan orders:auto-complete
     *   php artisan orders:auto-complete --hours=1
     *   php artisan orders:auto-complete --dry-run
     */
    protected $signature = 'orders:auto-complete
                            {--hours=2 : Batas jam sejak status menjadi Siap Diambil}
                            {--dry-run : Hanya cek, tidak update database}';

    /**
     * The console command description.
     */
    protected $description = 'Otomatis tandai pesanan "Siap Diambil" menjadi "Selesai" jika sudah melewati batas waktu';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $hours  = (int) $this->option('hours');
        $dryRun = (bool) $this->option('dry-run');

        if ($hours < 1) {
            $this->error('Batas jam harus >= 1.');
            return self::FAILURE;
        }

        $threshold = now()->subHours($hours);

        $this->info("Mencari pesanan 'Siap Diambil' lebih dari {$hours} jam (sebelum {$threshold->format('d M Y H:i')})...");

        // Karena tidak ada kolom 'siap_diambil_at', kita pakai updated_at sebagai fallback:
        // - Baris dengan status 'Siap Diambil' di mana updated_at < threshold
        $query = DB::table('transaksi')
            ->where('status', 'Siap Diambil')
            ->where('updated_at', '<', $threshold);

        $count = $query->count();

        if ($count === 0) {
            $this->info('✓ Tidak ada pesanan yang perlu di-auto-complete.');
            return self::SUCCESS;
        }

        $this->warn("Ditemukan {$count} pesanan yang akan di-auto-complete.");

        if ($dryRun) {
            $this->table(
                ['ID', 'Order Code', 'Pelanggan ID', 'Tgl Pesan', 'Updated At'],
                $query->get(['id', 'order_code', 'cust_id', 'tgl', 'updated_at'])->map(fn($r) => (array) $r)->toArray()
            );
            $this->info('--dry-run aktif: tidak ada perubahan yang dilakukan.');
            return self::SUCCESS;
        }

        // Tampilkan preview 5 pesanan teratas
        $this->table(
            ['ID', 'Order Code', 'Pelanggan ID', 'Tgl Pesan', 'Updated At'],
            $query->limit(5)->get(['id', 'order_code', 'cust_id', 'tgl', 'updated_at'])->map(fn($r) => (array) $r)->toArray()
        );

        if (! $this->confirm("Lanjutkan auto-complete {$count} pesanan?", true)) {
            $this->info('Dibatalkan.');
            return self::SUCCESS;
        }

        $updated = $query->update([
            'status'     => 'Selesai',
            'updated_at' => now(),
        ]);

        Log::info('orders:auto-complete executed', [
            'count' => $updated,
            'hours' => $hours,
            'by'    => 'scheduler',
        ]);

        $this->info("✓ {$updated} pesanan berhasil ditandai 'Selesai'.");
        return self::SUCCESS;
    }
}