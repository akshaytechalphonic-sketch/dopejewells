<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Vendor extends Authenticatable
{
    protected $fillable = [
        'name', 'email', 'phone', 'password', 'status', 'business_type', 'gst_number', 'pan_number', 'onboarding_step', 'onboarding_completed_at',
        'shop_name', 'shop_slug', 'shop_description', 'shop_logo', 'shop_banner', 'address', 'city', 'state', 'zip', 'country', 'rejection_reason'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'onboarding_completed_at' => 'datetime',
        ];
    }

    public function wallet()
    {
        return $this->morphOne(Wallet::class, 'holder');
    }

    public function payoutRequests()
    {
        return $this->hasMany(PayoutRequest::class);
    }

    public function products() { return $this->hasMany(Product::class); }

    public function store() { return $this->hasOne(Store::class); }

    public function bankAccount() { return $this->hasOne(VendorBankAccount::class); }

    public function documents() { return $this->hasMany(VendorDocument::class); }

    public function subOrders() { return $this->hasMany(SubOrder::class); }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user', 'user_id', 'role_id')
                    ->withPivot('user_type');
    }
}
