<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql' || DB::getDriverName() === 'mariadb') {
            try {
                DB::statement('ALTER TABLE booking DROP FOREIGN KEY booking_ibfk_3');
            } catch (\Exception $e) {
                // Ignore
            }

            // Modify column type
            DB::statement('ALTER TABLE booking MODIFY COLUMN cust_id BIGINT UNSIGNED NOT NULL');

            // Add correct foreign key to 'users' table
            DB::statement('ALTER TABLE booking ADD CONSTRAINT booking_fk_cust_id FOREIGN KEY (cust_id) REFERENCES users(id) ON DELETE CASCADE');
        }
        // SQLite/PostgreSQL: cust_id sudah BIGINT UNSIGNED, tidak perlu diubah.
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql' || DB::getDriverName() === 'mariadb') {
            DB::statement('ALTER TABLE booking DROP FOREIGN KEY booking_fk_cust_id');
            DB::statement('ALTER TABLE booking MODIFY COLUMN cust_id CHAR(36) NOT NULL');
            DB::statement('ALTER TABLE booking ADD CONSTRAINT booking_ibfk_3 FOREIGN KEY (cust_id) REFERENCES `user`(user_id)');
        }
    }
};