<?php

namespace App\GatewayDrivers\Social;

abstract class BaseSocialLogin implements SocialLoginInterface
{
    protected $clientId;
    protected $clientSecret;

    public function initialize(string $clientId, string $clientSecret): void
    {
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
    }

    abstract public function getProviderName(): string;
    abstract public function getAuthUrl(): string;
    abstract public function handleCallback(array $params): array;
}
