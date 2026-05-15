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
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('length', 10, 2)->nullable()->after('multiply_shipping_by_qty');
            $table->decimal('breadth', 10, 2)->nullable()->after('length');
            $table->decimal('height', 10, 2)->nullable()->after('breadth');
            $table->decimal('weight', 10, 2)->nullable()->after('height');
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->decimal('length', 10, 2)->nullable()->after('stock_quantity');
            $table->decimal('breadth', 10, 2)->nullable()->after('length');
            $table->decimal('height', 10, 2)->nullable()->after('breadth');
            $table->decimal('weight', 10, 2)->nullable()->after('height');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['length', 'breadth', 'height', 'weight']);
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn(['length', 'breadth', 'height', 'weight']);
        });
    }
};
