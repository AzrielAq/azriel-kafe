<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('menu', 'status')) {
            if (DB::getDriverName() === 'mysql' || DB::getDriverName() === 'mariadb') {
                DB::statement("ALTER TABLE menu ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'tersedia' AFTER harga");
            } else {
                // SQLite / PostgreSQL: tambahkan kolom tanpa AFTER
                Schema::table('menu', function (Blueprint $table) {
                    $table->string('status', 20)->default('tersedia');
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('menu', 'status')) {
            Schema::table('menu', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};