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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->enum('type', ['contact', 'customization'])->default('contact');
            $table->string('subject')->nullable(); // For contact
            $table->json('jewelry_type')->nullable(); // For custom
            $table->json('stone_type')->nullable(); // For custom
            $table->string('budget')->nullable(); // For custom
            $table->string('metal_type')->nullable(); // For custom
            $table->text('message')->nullable();
            $table->json('attachments')->nullable();
            $table->enum('status', ['new', 'pending', 'resolved', 'cancelled'])->default('new');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
