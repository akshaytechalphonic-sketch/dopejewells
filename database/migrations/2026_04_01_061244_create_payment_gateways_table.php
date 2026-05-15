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
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('credentials')->nullable(); // Encrypted JSON
            $table->string('mode')->default('sandbox'); // sandbox, live
            $table->boolean('is_enabled')->default(false);
            $table->boolean('is_default')->default(false);
            $table->decimal('transaction_fee', 8, 2)->default(0);
            $table->string('currency')->default('INR');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
