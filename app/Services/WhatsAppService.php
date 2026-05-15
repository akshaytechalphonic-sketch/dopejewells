<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $apiUrl;
    protected $apiKey;
    protected $settings;

    public function __construct(SettingsService $settings)
    {
        $this->settings = $settings;
        // Load from settings or .env as fallback
        $this->apiUrl = $settings->get('whatsapp_api_url', config('services.zapup.url'));
        $this->apiKey = $settings->get('whatsapp_api_key', config('services.zapup.key'));
    }

    /**
     * Send order confirmation message via WhatsApp
     *
     * @param Order $order
     * @return bool
     */
    public function sendOrderConfirmation(Order $order)
    {
        if (!$this->apiUrl || !$this->apiKey) {
            Log::warning('WhatsApp API credentials not configured.');
            return false;
        }

        $phoneNumber = $this->formatPhoneNumber($order->customer->phone);
        
        if (!$phoneNumber) {
            Log::warning('Invalid phone number for order #' . $order->order_number);
            return false;
        }

        $payload = [
            "phone" => '+' . $phoneNumber,
            "template" => [
                "name" => "order_confirmation",
                "language" => [
                    "code" => "en"
                ],
                "components" => [
                    [
                        "type" => "body",
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => $order->customer->name ?? 'Customer'
                            ],
                            [
                                "type" => "text",
                                "text" => $order->order_number
                            ],
                            [
                                "type" => "text",
                                "text" => $order->total_amount
                            ]
                        ]
                    ]
                ]
            ]
        ];

        try {
           
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, $payload);
                 


            if ($response->successful()) {
                Log::info('WhatsApp order confirmation sent to ' . $phoneNumber . ' for order #' . $order->order_number);
                return true;
            }

            Log::error('WhatsApp API Error: ' . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error('WhatsApp Service Exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Format phone number to include 91 and remove non-numeric chars
     *
     * @param string $number
     * @return string|null
     */
    protected function formatPhoneNumber($number)
    {
        // Remove any non-numeric characters
        $clean = preg_replace('/[^0-9]/', '', $number);

        // If it's 10 digits, prepend 91 (assuming India by default)
        if (strlen($clean) == 10) {
            return '91' . $clean;
        }

        // If it already has a country code, return as is
        if (strlen($clean) >= 11) {
            return $clean;
        }

        return null;
    }
}
