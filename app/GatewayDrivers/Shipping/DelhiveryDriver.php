<?php

namespace App\GatewayDrivers\Shipping;

class DelhiveryDriver extends BaseShippingGateway
{
    public function getName(): string { return 'Delhivery'; }
    public function getSlug(): string { return 'delhivery'; }

    public function calculateRates(array $params): array
    {
        return [
            ['provider' => 'Delhivery Standard', 'rate' => 45, 'etd' => '3-5 days']
        ];
    }

    public function createShipment(array $params): array
    {
        return [
            'waybill' => 'DV-'.uniqid(),
            'status' => 'scheduled'
        ];
    }

    public function trackShipment(string $trackingId): array
    {
        return ['status' => 'delivered'];
    }
}
