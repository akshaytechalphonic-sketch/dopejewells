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
            if (!Schema::hasColumn('promotions', 'name')) {
                $table->string('name')->after('id');
            }
            if (!Schema::hasColumn('promotions', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
            if (!Schema::hasColumn('promotions', 'vendor_id')) {
                $table->unsignedBigInteger('vendor_id')->nullable()->after('description');
                $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            }
            if (!Schema::hasColumn('promotions', 'usage_limit')) {
                $table->integer('usage_limit')->nullable()->after('discount_value');
            }
            if (!Schema::hasColumn('promotions', 'usage_limit_per_user')) {
                $table->integer('usage_limit_per_user')->nullable()->after('usage_limit');
            }
            if (!Schema::hasColumn('promotions', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('usage_limit_per_user');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropForeign(['vendor_id']);
            $table->dropColumn(['name', 'description', 'vendor_id', 'usage_limit', 'usage_limit_per_user', 'is_active']);
        });
    }
};
