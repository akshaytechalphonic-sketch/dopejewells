<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //

    protected $fillable = [
        'customer_id', 'order_number', 'shipping_address_id', 'status', 
        'total_amount', 'discount_amount', 'coupon_code',
        'payment_method', 'gateway_order_id', 'payment_details'
    ];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function shippingAddress() { return $this->belongsTo(Address::class, 'shipping_address_id'); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function subOrders() { return $this->hasMany(SubOrder::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function shipments() { return $this->hasMany(Shipment::class); }
    public function promotions() { return $this->belongsToMany(Promotion::class, 'order_promotions'); }
}
