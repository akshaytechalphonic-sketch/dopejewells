<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubOrder extends Model
{
    protected $fillable = [
        'order_id', 'vendor_id', 'order_number', 'subtotal', 
        'discount_amount', 'applied_promotions',
        'shipping_cost', 'total', 'status', 'tracking_number', 
        'carrier_name', 'shipped_at'
    ];

    protected $casts = [
        'shipped_at' => 'datetime',
        'applied_promotions' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
