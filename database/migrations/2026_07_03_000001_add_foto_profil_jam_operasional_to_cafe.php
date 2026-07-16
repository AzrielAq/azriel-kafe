<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cafe', function (Blueprint $table) {
            $table->text('foto_profil')->nullable()->after('galeri');
            $table->text('jam_operasional')->nullable()->after('foto_profil');
        });
    }

    public function down(): void
    {
        Schema::table('cafe', function (Blueprint $table) {
            $table->dropColumn(['foto_profil', 'jam_operasional']);
        });
    }
};
