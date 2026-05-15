<?php

namespace App\GatewayDrivers\Social;

class FacebookDriver extends BaseSocialLogin
{
    public function getProviderName(): string { return 'Facebook'; }

    public function getAuthUrl(): string
    {
        return "https://www.facebook.com/v12.0/dialog/oauth?client_id={$this->clientId}&redirect_uri=" . url('/auth/facebook/callback') . "&scope=email";
    }

    public function handleCallback(array $params): array
    {
        // Integration logic with Facebook Graph API
        return [
            'id' => 'fb_'.uniqid(),
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
        ];
    }
}
