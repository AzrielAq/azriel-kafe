<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel cafe (PK UUID)
        Schema::create('cafe', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('nama', 255);
            $table->text('titik_geo')->nullable();
            $table->string('no_telp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('fasilitas')->nullable();
            $table->text('galeri')->nullable();
            $table->timestamps();
        });

        // Tabel menu (PK UUID)
        Schema::create('menu', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('cafe_id', 36);
            $table->string('nama_menu', 255);
            $table->decimal('harga', 15, 2)->default(0);
            $table->text('deskripsi')->nullable();
            $table->string('gambar', 500)->nullable();
            $table->timestamps();
        });

        // Tabel transaksi (PK UUID)
        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('cafe_id', 36);
            $table->unsignedBigInteger('cust_id');
            $table->string('channel_pembayaran', 20)->default('cash'); // cash/qris
            $table->dateTime('tgl');
            $table->string('status', 50)->default('Masuk'); // Masuk/Dibayar/Diproses/Siap Diambil/Selesai/Komplain
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->timestamp('waktu_pembayaran')->nullable();
            $table->timestamps();
        });

        // Tabel transaksi_detail
        Schema::create('transaksi_detail', function (Blueprint $table) {
            $table->id();
            $table->string('transaksi_id', 36);
            $table->string('menu_id', 36);
            $table->integer('jumlah')->default(1);
            $table->decimal('harga_saat_transaksi', 15, 2)->default(0);
            $table->timestamps();
        });

        // Tabel cafe_table (meja)
        Schema::create('cafe_table', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('cafe_id', 36);
            $table->string('no_table', 50);
            $table->integer('max_person')->default(1);
            $table->timestamps();
        });

        // Tabel booking
        Schema::create('booking', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('cafe_id', 36);
            $table->string('table_id', 36);
            $table->unsignedBigInteger('cust_id');
            $table->integer('num_person')->default(1);
            $table->dateTime('tgl');
            $table->timestamps();
        });

        // Tabel gallery
        Schema::create('gallery', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('cafe_id', 36);
            $table->string('gambar', 500);
            $table->string('nama_ruangan', 100)->nullable();
            $table->integer('lantai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery');
        Schema::dropIfExists('booking');
        Schema::dropIfExists('cafe_table');
        Schema::dropIfExists('transaksi_detail');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('menu');
        Schema::dropIfExists('cafe');
    }
};