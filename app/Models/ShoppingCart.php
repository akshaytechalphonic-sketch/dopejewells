<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShoppingCart extends Model
{
    //

    protected $fillable = ['customer_id'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function items() { return $this->hasMany(CartItem::class, 'cart_id'); }
}
