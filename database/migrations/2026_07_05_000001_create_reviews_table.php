<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->uuid('cafe_id');
            $table->unsignedTinyInteger('rating'); // 1-5
            $table->string('komentar', 500);
            $table->boolean('is_anonymous')->default(false);
            $table->timestamps();

            $table->index('cafe_id');
            $table->index(['cafe_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};