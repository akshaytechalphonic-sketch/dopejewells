<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    //

    protected $fillable = ['name', 'email', 'phone', 'password'];
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function wallet()
    {
        return $this->morphOne(Wallet::class, 'holder');
    }
    public function addresses() { return $this->hasMany(Address::class); }
    public function cart() { return $this->hasOne(ShoppingCart::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function wishlist() { return $this->hasOne(Wishlist::class); }
}
