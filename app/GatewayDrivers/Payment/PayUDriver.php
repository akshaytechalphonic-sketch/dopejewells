<?php

namespace App\GatewayDrivers\Payment;

class PayUDriver extends BasePaymentGateway
{
    public function getName(): string { return 'PayU'; }
    public function getSlug(): string { return 'payu'; }

    public function createOrder(array $params): array
    {
        return [
            'txnid' => 'PAYU-'.uniqid(),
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
