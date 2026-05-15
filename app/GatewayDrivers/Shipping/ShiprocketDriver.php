<?php

namespace App\GatewayDrivers\Shipping;

class ShiprocketDriver extends BaseShippingGateway
{
    public function getName(): string { return 'Shiprocket'; }
    public function getSlug(): string { return 'shiprocket'; }

    public function calculateRates(array $params): array
    {
        return [
            ['provider' => 'Shiprocket Express', 'rate' => 50, 'etd' => '2-3 days']
        ];
    }

    public function createShipment(array $params): array
    {
        return [
            'shipment_id' => 'SR-'.uniqid(),
            'status' => 'initiated'
        ];
    }

    public function trackShipment(string $trackingId): array
    {
        return ['status' => 'in_transit'];
    }
}
