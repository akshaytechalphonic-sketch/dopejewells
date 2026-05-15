<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $settings = [
            ['key' => 'mail_mailer', 'value' => 'smtp', 'group' => 'mail', 'type' => 'text'],
            ['key' => 'mail_username', 'value' => '', 'group' => 'mail', 'type' => 'text'],
            ['key' => 'mail_password', 'value' => '', 'group' => 'mail', 'type' => 'password'],
            ['key' => 'mail_encryption', 'value' => 'tls', 'group' => 'mail', 'type' => 'text'],
            ['key' => 'mail_from_address', 'value' => 'hello@example.com', 'group' => 'mail', 'type' => 'text'],
            ['key' => 'mail_from_name', 'value' => 'E-Shop', 'group' => 'mail', 'type' => 'text'],
            ['key' => 'admin_email', 'value' => 'admin@example.com', 'group' => 'general', 'type' => 'text'],
        ];

        foreach ($settings as $s) {
            Setting::firstOrCreate(['key' => $s['key']], $s);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to delete settings on rollback for this specific task
    }
};
