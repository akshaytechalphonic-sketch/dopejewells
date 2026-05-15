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
            $table->enum('discount_type', ['percent', 'amount'])->nullable()->after('base_price');
            $table->decimal('discount_value', 10, 2)->nullable()->after('discount_type');
            $table->foreignId('hsn_sac_id')->nullable()->constrained('hsn_sacs')->nullOnDelete()->after('discount_value');
            $table->foreignId('uom_id')->nullable()->constrained('uoms')->nullOnDelete()->after('hsn_sac_id');
            $table->foreignId('tax_group_id')->nullable()->constrained('tax_groups')->nullOnDelete()->after('uom_id');
            $table->boolean('is_free_shipping')->default(true)->after('tax_group_id');
            $table->decimal('shipping_charge', 10, 2)->nullable()->after('is_free_shipping');
            $table->boolean('multiply_shipping_by_qty')->default(false)->after('shipping_charge');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['hsn_sac_id']);
            $table->dropForeign(['uom_id']);
            $table->dropForeign(['tax_group_id']);
            $table->dropColumn([
                'discount_type',
                'discount_value',
                'hsn_sac_id',
                'uom_id',
                'tax_group_id',
                'is_free_shipping',
                'shipping_charge',
                'multiply_shipping_by_qty'
            ]);
        });
    }
};
