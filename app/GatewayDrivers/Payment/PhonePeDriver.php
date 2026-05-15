<?php

namespace App\GatewayDrivers\Payment;

class PhonePeDriver extends BasePaymentGateway
{
    public function getName(): string { return 'PhonePe'; }
    public function getSlug(): string { return 'phonepe'; }

    public function createOrder(array $params): array
    {
        return [
            'merchant_transaction_id' => 'MT-'.uniqid(),
            'amount' => $params['amount'],
            'currency' => 'INR',
        ];
    }

    public function verifyPayment(array $params): bool
    {
        return true;
    }

    public function handleWebhook(array $payload): array
    {
        return ['status' => 'success'];
    }
}
