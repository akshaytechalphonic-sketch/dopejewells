<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class PaymentGateway extends Model
{
    protected $fillable = [
        'name', 'slug', 'credentials', 'mode', 'is_enabled', 'is_default', 'transaction_fee', 'currency'
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'is_default' => 'boolean',
        // 'credentials' => 'array', // Removed to avoid conflict with manual encryption
    ];

    /**
     * Get required credential keys for current gateway
     */
    public function getRequiredCredentials(): array
    {
        return match ($this->slug) {
            'razorpay' => ['api_key', 'api_secret', 'webhook_secret'],
            'paypal'   => ['client_id', 'client_secret', 'webhook_id'],
            'stripe'   => ['api_key', 'api_secret', 'webhook_secret'],
            default    => []
        };
    }

    /**
     * Encrypt credentials before saving
     */
    public function setCredentialsAttribute($value)
    {
        if (is_array($value)) {
            $value = json_encode($value);
        }
        $this->attributes['credentials'] = $value ? Crypt::encryptString($value) : null;
    }

    /**
     * Decrypt credentials when retrieving
     */
    public function getCredentialsAttribute($value)
    {
        if (!$value) {
            // Return defaults if no credentials exist
            return array_fill_keys($this->getRequiredCredentials(), '');
        }

        try {
            $decrypted = Crypt::decryptString($value);
            $data = json_decode($decrypted, true) ?? [];
            
            // Merge with required keys to ensure no keys are missing in UI
            return array_merge(
                array_fill_keys($this->getRequiredCredentials(), ''),
                $data
            );
        } catch (\Exception $e) {
            // Return defaults if decryption fails (e.g. APP_KEY changed)
            return array_fill_keys($this->getRequiredCredentials(), '');
        }
    }
}
