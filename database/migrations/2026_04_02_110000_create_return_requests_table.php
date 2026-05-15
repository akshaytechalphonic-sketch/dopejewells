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
        Schema::create('return_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('order_item_id')->constrained('order_items')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->enum('type', ['return', 'replacement']);
            $table->foreignId('reason_id')->constrained('return_reasons')->onDelete('restrict');
            $table->text('description')->nullable();
            $table->enum('status', ['requested', 'approved', 'rejected', 'picked', 'received', 'completed'])->default('requested');
            $table->decimal('refund_amount', 10, 2)->default(0.00);
            $table->enum('refund_mode', ['wallet', 'original'])->nullable();
            $table->boolean('pickup_required')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_requests');
    }
};
