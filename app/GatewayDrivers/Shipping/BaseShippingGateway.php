<?php

namespace App\GatewayDrivers\Shipping;

abstract class BaseShippingGateway implements ShippingGatewayInterface
{
    protected $credentials;
    protected $mode;

    public function initialize(array $credentials, string $mode): void
    {
        $this->credentials = $credentials;
        $this->mode = $mode;
    }

    abstract public function getName(): string;
    abstract public function getSlug(): string;
    abstract public function calculateRates(array $params): array;
    abstract public function createShipment(array $params): array;
    abstract public function trackShipment(string $trackingId): array;
}
