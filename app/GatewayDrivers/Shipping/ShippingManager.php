<?php

namespace App\GatewayDrivers\Shipping;

use App\Models\Setting;
use Exception;

class ShippingManager
{
    protected $drivers = [];

    public function __construct()
    {
        $this->registerDriver('shiprocket', new ShiprocketDriver());
        $this->registerDriver('delhivery', new DelhiveryDriver());
        $this->registerDriver('manual', new ManualShippingDriver());
    }

    public function registerDriver(string $slug, ShippingGatewayInterface $driver)
    {
        $this->drivers[$slug] = $driver;
    }

    public function getDriver(string $slug): ShippingGatewayInterface
    {
        if (!isset($this->drivers[$slug])) {
            throw new Exception("Shipping driver [{$slug}] not found.");
        }

        $credentials = [
            'api_key' => get_setting("shipping_{$slug}_api_key"),
            'api_secret' => get_setting("shipping_{$slug}_api_secret"),
            'token' => get_setting("shipping_{$slug}_token"),
        ];

        $mode = get_setting("shipping_{$slug}_mode", 'sandbox');

        $driver = $this->drivers[$slug];
        $driver->initialize($credentials, $mode);

        return $driver;
    }

    public function getDrivers(): array
    {
        return $this->drivers;
    }
}
