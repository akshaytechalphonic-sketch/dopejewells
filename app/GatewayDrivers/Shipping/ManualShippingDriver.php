<?php

namespace App\GatewayDrivers\Shipping;

class ManualShippingDriver extends BaseShippingGateway
{
    public function getName(): string { return 'Manual Shipping'; }
    public function getSlug(): string { return 'manual'; }

    public function calculateRates(array $params): array
    {
        // Logic for flat rate / weight-based / location-based
        $type = get_setting('shipping_manual_type', 'flat');
        $rate = get_setting('shipping_manual_rate', 0);

        return [
            ['provider' => 'Standard Delivery', 'rate' => $rate, 'etd' => '3-7 days']
        ];
    }

    public function createShipment(array $params): array
    {
        return [
            'tracking_id' => 'MAN-'.uniqid(),
            'status' => 'pending'
        ];
    }

    public function trackShipment(string $trackingId): array
    {
        return ['status' => 'shipped'];
    }
}
