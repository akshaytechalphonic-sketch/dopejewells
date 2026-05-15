<?php

namespace App\GatewayDrivers\Payment;

interface PaymentGatewayInterface
{
    public function getName(): string;
    public function getSlug(): string;
    public function initialize(array $credentials, string $mode): void;
    public function createOrder(array $params): array;
    public function verifyPayment(array $params): bool;
    public function handleWebhook(array $payload): array;
    public function getCredentials(): array;
}
