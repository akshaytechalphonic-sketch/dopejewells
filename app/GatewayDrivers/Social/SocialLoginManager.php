<?php

namespace App\GatewayDrivers\Social;

use App\Models\SocialLogin as SocialLoginModel;
use Exception;

class SocialLoginManager
{
    protected $drivers = [];

    public function __construct()
    {
        $this->registerDriver('google', new GoogleDriver());
        $this->registerDriver('facebook', new FacebookDriver());
    }

    public function registerDriver(string $provider, SocialLoginInterface $driver)
    {
        $this->drivers[$provider] = $driver;
    }

    public function getDriver(string $provider): SocialLoginInterface
    {
        if (!isset($this->drivers[$provider])) {
            throw new Exception("Social login driver [{$provider}] not found.");
        }

        $config = SocialLoginModel::where('provider', $provider)->first();
        if (!$config) {
            throw new Exception("Social login configuration for [{$provider}] not found.");
        }

        $driver = $this->drivers[$provider];
        $driver->initialize($config->client_id, $config->client_secret);

        return $driver;
    }

    public function getDrivers(): array
    {
        return $this->drivers;
    }
}
