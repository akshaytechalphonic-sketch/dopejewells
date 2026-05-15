<?php

namespace App\GatewayDrivers\Payment;

use Razorpay\Api\Api;
use Exception;
use Illuminate\Support\Facades\Log;

class RazorpayDriver extends BasePaymentGateway
{
    protected $api;

    public function getName(): string { return 'Razorpay'; }
    public function getSlug(): string { return 'razorpay'; }

    /**
     * Initialize Razorpay API
     */
    public function initialize(array $credentials, string $mode): void
    {
        parent::initialize($credentials, $mode);
        $this->api = new Api($credentials['api_key'], $credentials['api_secret']);
    }

    /**
     * Create a Razorpay Order
     * 
     * @param array $params [amount, currency, receipt, notes]
     * @return array
     */
    public function createOrder(array $params): array
    {
        try {
            $orderData = [
                'receipt'         => $params['receipt'] ?? 'rcpt_' . time(),
                'amount'          => round($params['amount'] * 100), // Ensure amount is an integer (paise)
                'currency'        => $params['currency'] ?? 'INR',
                'notes'           => $params['notes'] ?? [],
                'payment_capture' => 1
            ];

            Log::info('Razorpay Order Creation Post Payload:', $orderData);

            $razorpayOrder = $this->api->order->create($orderData);

            Log::info('Razorpay Order Created Successfully:', $razorpayOrder->toArray());

            return [
                'gateway_order_id' => $razorpayOrder['id'],
                'amount' => $razorpayOrder['amount'],
                'currency' => $razorpayOrder['currency'],
                'status' => $razorpayOrder['status']
            ];
        } catch (Exception $e) {
            Log::error('Razorpay Order Creation Exception: ' . $e->getMessage(), [
                'params' => $params,
                'trace' => $e->getTraceAsString()
            ]);
            throw new Exception("Razorpay Order Creation Failed: " . $e->getMessage());
        }
    }

    /**
     * Verify payment signature
     * 
     * @param array $params [razorpay_order_id, razorpay_payment_id, razorpay_signature]
     * @return bool
     */
    public function verifyPayment(array $params): bool
    {
        try {
            $attributes = [
                'razorpay_order_id' => $params['razorpay_order_id'] ?? null,
                'razorpay_payment_id' => $params['razorpay_payment_id'] ?? null,
                'razorpay_signature' => $params['razorpay_signature'] ?? null
            ];

            Log::info('Razorpay Payment Verification Attempt:', $attributes);

            if (!$attributes['razorpay_order_id'] || !$attributes['razorpay_payment_id'] || !$attributes['razorpay_signature']) {
                Log::warning('Razorpay Verification Failed: Missing required parameters in payload.');
                return false;
            }

            $this->api->utility->verifyPaymentSignature($attributes);
            Log::info('Razorpay Payment Verified Successfully.');
            return true;
        } catch (Exception $e) {
            Log::error('Razorpay Verification Error: ' . $e->getMessage(), [
                'payload' => $params
            ]);
            return false;
        }
    }

    /**
     * Handle incoming webhooks
     * 
     * @param array $payload
     * @return array
     */
    public function handleWebhook(array $payload): array
    {
        // Signature verification for webhooks (optional but recommended)
        // For now, return basic success status
        return [
            'status' => 'processed',
            'event' => $payload['event'] ?? 'unknown'
        ];
    }
}
