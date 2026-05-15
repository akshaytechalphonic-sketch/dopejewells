<?php

namespace App\GatewayDrivers\Social;

class GoogleDriver extends BaseSocialLogin
{
    public function getProviderName(): string { return 'Google'; }

    public function getAuthUrl(): string
    {
        return "https://accounts.google.com/o/oauth2/auth?client_id={$this->clientId}&redirect_uri=" . url('/auth/google/callback') . "&response_type=code&scope=openid%20profile%20email";
    }

    public function handleCallback(array $params): array
    {
        // Integration logic with Google OAuth
        return [
            'id' => 'google_'.uniqid(),
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ];
    }
}
