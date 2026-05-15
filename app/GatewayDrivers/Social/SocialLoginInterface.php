<?php

namespace App\GatewayDrivers\Social;

interface SocialLoginInterface
{
    public function getProviderName(): string;
    public function initialize(string $clientId, string $clientSecret): void;
    public function getAuthUrl(): string;
    public function handleCallback(array $params): array;
}
