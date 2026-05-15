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
        // 1. Rename the main options table
        Schema::rename('variant_options', 'attributes');

        // 2. Rename the option values table
        Schema::rename('variant_option_values', 'attribute_values');

        // 3. Rename columns in attribute_values
        Schema::table('attribute_values', function (Blueprint $table) {
            $table->renameColumn('option_id', 'attribute_id');
        });

        // 4. Rename columns in the mapping table
        Schema::table('product_variant_values', function (Blueprint $table) {
            $table->renameColumn('option_value_id', 'attribute_value_id');
        });
        
        // 5. Rename the mapping table itself to be consistent
        Schema::rename('product_variant_values', 'product_attribute_values');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('product_attribute_values', 'product_variant_values');

        Schema::table('product_variant_values', function (Blueprint $table) {
            $table->renameColumn('attribute_value_id', 'option_value_id');
        });

        Schema::table('attribute_values', function (Blueprint $table) {
            $table->renameColumn('attribute_id', 'option_id');
        });

        Schema::rename('attribute_values', 'variant_option_values');
        Schema::rename('attributes', 'variant_options');
    }
};
