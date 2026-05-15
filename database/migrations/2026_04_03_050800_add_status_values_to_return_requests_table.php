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
        DB::statement("ALTER TABLE return_requests MODIFY COLUMN status ENUM(
            'requested', 'approved', 'rejected', 'picked', 'received', 'completed', 
            'refunded', 'replacement_created'
        ) DEFAULT 'requested'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE return_requests MODIFY COLUMN status ENUM(
            'requested', 'approved', 'rejected', 'picked', 'received', 'completed'
        ) DEFAULT 'requested'");
    }
};
