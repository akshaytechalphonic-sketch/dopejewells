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
        Schema::table('orders', function (Blueprint $table) {
            $table->index('order_number');
            $table->index('status');
            $table->index('customer_id');
            $table->index('created_at');
        });

        Schema::table('sub_orders', function (Blueprint $table) {
            $table->index('order_number');
            $table->index('status');
            $table->index('vendor_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['order_number']);
            $table->dropIndex(['status']);
            $table->dropIndex(['customer_id']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('sub_orders', function (Blueprint $table) {
            $table->dropIndex(['order_number']);
            $table->dropIndex(['status']);
            $table->dropIndex(['vendor_id']);
            $table->dropIndex(['created_at']);
        });
    }
};
