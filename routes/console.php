<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

/*
|--------------------------------------------------------------------------
| Jadwal Otomatis (Scheduler)
|--------------------------------------------------------------------------
|
| Untuk menjalankan scheduler, tambahkan cron entry berikut di server:
|   * * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
|
*/

// Auto-complete pesanan 'Siap Diambil' yang sudah lebih dari 2 jam.
// Dijalankan setiap 15 menit agar pesanan cepat ditandai selesai.
Schedule::command('orders:auto-complete --hours=2')
    ->everyFifteenMinutes()
    ->withoutOverlapping()
    ->runInBackground()
    ->onOneServer()
    ->description('Auto-complete pesanan Siap Diambil yang sudah > 2 jam');