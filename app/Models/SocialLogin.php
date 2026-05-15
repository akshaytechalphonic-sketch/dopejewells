<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class SocialLogin extends Model
{
    protected $fillable = ['provider', 'client_id', 'client_secret', 'is_enabled', 'role_after_login'];

    protected $casts = [
        'is_enabled' => 'boolean',
    ];

    /**
     * Encrypt client secret before saving
     */
    public function setClientSecretAttribute($value)
    {
        if ($value) {
            $this->attributes['client_secret'] = Crypt::encryptString($value);
        }
    }

    /**
     * Decrypt client secret when retrieving
     */
    public function getClientSecretAttribute($value)
    {
        if (!$value) return null;
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return null;
        }
    }
}
