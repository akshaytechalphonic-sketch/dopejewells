<?php

namespace App\GatewayDrivers\Payment;

abstract class BasePaymentGateway implements PaymentGatewayInterface
{
    protected $credentials;
    protected $mode;

    public function initialize(array $credentials, string $mode): void
    {
        $this->credentials = $credentials;
        $this->mode = $mode;
    }

    public function getCredentials(): array
    {
        return $this->credentials;
    }

    abstract public function getName(): string;
    abstract public function getSlug(): string;
    abstract public function createOrder(array $params): array;
    abstract public function verifyPayment(array $params): bool;
    abstract public function handleWebhook(array $payload): array;
}
