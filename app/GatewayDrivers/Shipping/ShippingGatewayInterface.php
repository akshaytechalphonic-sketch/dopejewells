<?php

namespace App\GatewayDrivers\Shipping;

interface ShippingGatewayInterface
{
    public function getName(): string;
    public function getSlug(): string;
    public function initialize(array $credentials, string $mode): void;
    public function calculateRates(array $params): array;
    public function createShipment(array $params): array;
    public function trackShipment(string $trackingId): array;
}
