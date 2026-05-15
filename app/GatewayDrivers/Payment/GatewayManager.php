<?php

namespace App\GatewayDrivers\Payment;

use App\Models\PaymentGateway as PaymentGatewayModel;
use Exception;

class GatewayManager
{
    protected $drivers = [];

    public function __construct()
    {
        // Register available drivers
        $this->registerDriver('razorpay', new RazorpayDriver());
        $this->registerDriver('stripe', new StripeDriver());
        $this->registerDriver('paypal', new PayPalDriver());
        $this->registerDriver('phonepe', new PhonePeDriver());
        $this->registerDriver('payu', new PayUDriver());
    }

    /**
     * Register a payment driver
     */
    public function registerDriver(string $slug, PaymentGatewayInterface $driver)
    {
        $this->drivers[$slug] = $driver;
    }

    /**
     * Get initialized driver instance
     */
    public function getDriver(string $slug): PaymentGatewayInterface
    {
        if (!isset($this->drivers[$slug])) {
            throw new Exception("Payment driver [{$slug}] not found.");
        }

        $gateway = PaymentGatewayModel::where('slug', $slug)->first();
        if (!$gateway) {
            throw new Exception("Payment gateway configuration for [{$slug}] not found.");
        }

        $driver = $this->drivers[$slug];
        $driver->initialize($gateway->credentials, $gateway->mode);

        return $driver;
    }

    /**
     * Get all registered drivers
     */
    public function getDrivers(): array
    {
        return $this->drivers;
    }
}
