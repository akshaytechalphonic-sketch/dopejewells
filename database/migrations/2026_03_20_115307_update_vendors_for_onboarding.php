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
            $table->string('business_type')->nullable()->after('status'); // Individual, Company
            $table->string('gst_number')->nullable()->after('business_type');
            $table->string('pan_number')->nullable()->after('gst_number');
            $table->integer('onboarding_step')->default(1)->after('pan_number');
            $table->timestamp('onboarding_completed_at')->nullable()->after('onboarding_step');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn(['business_type', 'gst_number', 'pan_number', 'onboarding_step', 'onboarding_completed_at']);
        });
    }
};
