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
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('password')->after('email');
            $table->rememberToken()->after('password');
            $table->string('status')->default('pending')->after('phone'); // pending, active, inactive, suspended
            
            // Shop Details
            $table->string('shop_name')->nullable()->after('status');
            $table->string('shop_slug')->unique()->nullable()->after('shop_name');
            $table->text('shop_description')->nullable()->after('shop_slug');
            $table->string('shop_logo')->nullable()->after('shop_description');
            $table->string('shop_banner')->nullable()->after('shop_logo');
            
            // Business Address
            $table->string('address')->nullable()->after('shop_banner');
            $table->string('city')->nullable()->after('address');
            $table->string('state')->nullable()->after('city');
            $table->string('zip', 20)->nullable()->after('state');
            $table->string('country')->nullable()->after('zip');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn([
                'password', 'remember_token', 'status', 
                'shop_name', 'shop_slug', 'shop_description', 'shop_logo', 'shop_banner',
                'address', 'city', 'state', 'zip', 'country'
            ]);
        });
    }
};
