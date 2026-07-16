<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cafe', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('vendor_id'); // pending, approved, rejected
            $table->text('alasan_ditolak')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cafe', function (Blueprint $table) {
            $table->dropColumn(['status', 'alasan_ditolak']);
        });
    }
};
