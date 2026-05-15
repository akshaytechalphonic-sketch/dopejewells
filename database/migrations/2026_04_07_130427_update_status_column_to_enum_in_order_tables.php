<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $statusValues = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'returned', 'refunded', 'completed'];
        $statusEnum = "'" . implode("', '", $statusValues) . "'";

        $tables = ['orders', 'sub_orders', 'order_items'];

        foreach ($tables as $table) {
            // 1. Data Cleanup: Update invalid or NULL values to 'pending'
            DB::table($table)
                ->whereNotIn('status', $statusValues)
                ->orWhereNull('status')
                ->update(['status' => 'pending']);

            // 2. Drop existing status index if it exists
            try {
                DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$table}_status_index`");
            } catch (\Exception $e) {
                // Ignore if index doesn't exist
            }

            // 3. Schema Update: Modify column to ENUM
            DB::statement("ALTER TABLE `{$table}` MODIFY COLUMN `status` ENUM({$statusEnum}) NOT NULL DEFAULT 'pending'");

            // 4. Restore Index
            DB::statement("CREATE INDEX `{$table}_status_index` ON `{$table}` (`status`)");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['orders', 'sub_orders', 'order_items'] as $table) {
            try {
                DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$table}_status_index`");
            } catch (\Exception $e) {}

            DB::statement("ALTER TABLE `{$table}` MODIFY COLUMN `status` VARCHAR(255) NOT NULL DEFAULT 'pending'");
            DB::statement("CREATE INDEX `{$table}_status_index` ON `{$table}` (`status`)");
        }
    }
};
