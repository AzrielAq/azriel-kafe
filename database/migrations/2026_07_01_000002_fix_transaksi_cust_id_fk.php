<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop old FK constraint if exists (MySQL legacy)
        if (DB::getDriverName() === 'mysql' || DB::getDriverName() === 'mariadb') {
            try {
                DB::statement('ALTER TABLE transaksi DROP FOREIGN KEY transaksi_ibfk_2');
            } catch (\Exception $e) {
                // Ignore if FK doesn't exist
            }

            // Ubah type cust_id dari char(36) ke bigint unsigned agar cocok dengan users.id
            DB::statement('ALTER TABLE transaksi MODIFY COLUMN cust_id BIGINT UNSIGNED NOT NULL');

            // Tambah FK baru yang references ke tabel 'users' (Laravel auth)
            DB::statement('ALTER TABLE transaksi ADD CONSTRAINT transaksi_fk_cust_id FOREIGN KEY (cust_id) REFERENCES users(id) ON DELETE CASCADE');
        } else {
            // SQLite & PostgreSQL: FK sudah didefinisikan inline di transaksi.cust_id (BIGINT UNSIGNED),
            // sehingga tidak perlu ALTER tambahan. Migration ini hanya no-op untuk cross-DB compat.
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql' || DB::getDriverName() === 'mariadb') {
            DB::statement('ALTER TABLE transaksi DROP FOREIGN KEY transaksi_fk_cust_id');
            DB::statement('ALTER TABLE transaksi MODIFY COLUMN cust_id CHAR(36) NOT NULL');
            DB::statement('ALTER TABLE transaksi ADD CONSTRAINT transaksi_ibfk_2 FOREIGN KEY (cust_id) REFERENCES `user`(user_id)');
        }
    }
};