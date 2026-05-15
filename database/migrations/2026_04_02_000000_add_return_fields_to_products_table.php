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
            // is_returnable default: true (as per user request: Non-returnable should be disabled by default)
            $table->boolean('is_returnable')->default(true)->after('status');
            $table->integer('return_window_days')->default(0)->after('is_returnable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_returnable', 'return_window_days']);
        });
    }
};
