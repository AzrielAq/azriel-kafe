<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Penyesuaian untuk role karyawan:
     * - Tambah kolom 'cafe_id' di users (nullable) untuk karyawan yang terikat cafe
     * - Update role ENUM di beberapa DB untuk support 'karyawan'
     *   (Laravel default menggunakan string, jadi tidak wajib strict, tapi
     *    tambahkan komentar & index untuk performa)
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Karyawan terikat ke cafe tertentu; null untuk admin/global user
            $table->string('cafe_id', 36)->nullable()->after('role');
            $table->index('cafe_id');

            // Optional: store employee_code / NIP untuk display di UI
            $table->string('employee_code', 50)->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['cafe_id']);
            $table->dropColumn(['cafe_id', 'employee_code']);
        });
    }
};