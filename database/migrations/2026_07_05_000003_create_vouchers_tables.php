<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Master voucher
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->uuid('cafe_id')->nullable(); // null = untuk semua cafe
            $table->string('kode', 30)->unique();
            $table->string('nama', 100);
            $table->enum('tipe', ['persen', 'nominal']); // diskon % atau nominal
            $table->decimal('nilai', 12, 2); // nilai diskon (% atau rupiah)
            $table->decimal('min_transaksi', 12, 2)->default(0);
            $table->decimal('max_diskon', 12, 2)->nullable(); // max diskon untuk tipe persen
            $table->integer('kuota')->default(0); // 0 = unlimited
            $table->integer('terpakai')->default(0);
            $table->dateTime('berlaku_dari')->nullable();
            $table->dateTime('berlaku_hingga')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('cafe_id');
            $table->index('is_active');
        });

        // Riwayat penggunaan voucher per user
        Schema::create('voucher_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucher_id')->constrained('vouchers')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->uuid('transaksi_id');
            $table->decimal('nilai_diskon', 12, 2);
            $table->timestamps();

            $table->index(['user_id', 'voucher_id']);
            $table->index('transaksi_id');
        });

        // Add voucher_id dan diskon ke transaksi
        Schema::table('transaksi', function (Blueprint $table) {
            $table->unsignedBigInteger('voucher_id')->nullable()->after('channel_pembayaran');
            $table->decimal('diskon', 12, 2)->default(0)->after('voucher_id');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropColumn(['voucher_id', 'diskon']);
        });
        Schema::dropIfExists('voucher_usage');
        Schema::dropIfExists('vouchers');
    }
};