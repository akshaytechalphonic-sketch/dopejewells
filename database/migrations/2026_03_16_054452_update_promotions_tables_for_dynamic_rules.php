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
        Schema::table('promotions', function (Blueprint $table) {
            $table->string('name')->after('id')->nullable();
            $table->text('description')->after('name')->nullable();
            $table->boolean('is_active')->after('valid_until')->default(true);
            $table->integer('usage_limit')->after('is_active')->nullable();
            $table->integer('usage_limit_per_user')->after('usage_limit')->default(1);
        });

        Schema::create('promotion_categories', function (Blueprint $table) {
            $table->foreignId('promotion_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->primary(['promotion_id', 'category_id']);
        });

        Schema::create('promotion_products', function (Blueprint $table) {
            $table->foreignId('promotion_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->primary(['promotion_id', 'product_id']);
        });

        Schema::create('promotion_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotion_id')->constrained()->onDelete('cascade');
            $table->string('rule_type'); // e.g., 'cart_discount', 'bogo', 'free_shipping'
            $table->json('configuration')->nullable(); // JSON config for the rule to avoid EAV
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotion_rules');
        Schema::dropIfExists('promotion_products');
        Schema::dropIfExists('promotion_categories');
        
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn(['name', 'description', 'is_active', 'usage_limit', 'usage_limit_per_user']);
        });
    }
};
