<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    //

    protected $fillable = ['order_id', 'sub_order_id', 'variant_id', 'quantity', 'unit_price', 'discount_amount', 'tax_amount', 'shipping_amount', 'status', 'cancelled_at', 'cancelled_by', 'cancel_reason'];

    protected $casts = [
        'cancelled_at' => 'datetime',
    ];

    public function order() { return $this->belongsTo(Order::class); }
    public function subOrder() { return $this->belongsTo(SubOrder::class); }
    public function variant() { return $this->belongsTo(ProductVariant::class, 'variant_id'); }

    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class, 'order_item_id');
    }
}
