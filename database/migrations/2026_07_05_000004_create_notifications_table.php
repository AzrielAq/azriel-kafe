<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('tipe', 50); // pesanan, booking, promo, sistem
            $table->string('judul', 200);
            $table->text('pesan');
            $table->string('icon', 50)->default('bell'); // font-awesome icon
            $table->string('warna', 20)->default('primary'); // primary, success, warning, danger
            $table->string('link', 255)->nullable(); // URL untuk diklik
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_read']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};