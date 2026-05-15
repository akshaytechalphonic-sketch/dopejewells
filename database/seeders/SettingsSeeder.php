<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default Settings
        $settings = [
            ['key' => 'site_title', 'value' => 'EliteCommerce', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_description', 'value' => 'Multi-vendor eCommerce Platform', 'group' => 'general', 'type' => 'text'],
            ['key' => 'support_email', 'value' => 'support@example.com', 'group' => 'general', 'type' => 'text'],
            ['key' => 'mail_host', 'value' => 'smtp.mailtrap.io', 'group' => 'email', 'type' => 'text'],
            ['key' => 'mail_port', 'value' => '2525', 'group' => 'email', 'type' => 'text'],
        ];

        foreach ($settings as $s) {
            \App\Models\Setting::updateOrCreate(['key' => $s['key']], $s);
        }

        // Default Payment Gateways
        $gateways = [
            [
                'name' => 'Razorpay',
                'slug' => 'razorpay',
                'credentials' => ['api_key' => 'rk_test_123', 'api_secret' => 'rs_test_123', 'webhook_secret' => 'wh_123'],
                'mode' => 'sandbox',
                'is_enabled' => false,
            ],
            [
                'name' => 'Stripe',
                'slug' => 'stripe',
                'credentials' => ['api_key' => 'sk_test_123', 'api_secret' => 'ss_test_123', 'webhook_secret' => 'wh_123'],
                'mode' => 'sandbox',
                'is_enabled' => false,
            ],
             [
                'name' => 'PayPal',
                'slug' => 'paypal',
                'credentials' => ['client_id' => 'cp_test_123', 'client_secret' => 'cs_test_123'],
                'mode' => 'sandbox',
                'is_enabled' => false,
            ],
        ];

        foreach ($gateways as $g) {
            \App\Models\PaymentGateway::updateOrCreate(['slug' => $g['slug']], $g);
        }

        // Default Social Logins
        $socials = [
            ['provider' => 'Google', 'client_id' => 'g_123', 'client_secret' => 'gs_123', 'is_enabled' => false],
            ['provider' => 'Facebook', 'client_id' => 'f_123', 'client_secret' => 'fs_123', 'is_enabled' => false],
        ];

        foreach ($socials as $s) {
            \App\Models\SocialLogin::updateOrCreate(['provider' => $s['provider']], $s);
        }
    }
}
