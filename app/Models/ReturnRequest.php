<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'order_item_id',
        'customer_id',
        'vendor_id',
        'type',
        'reason_id',
        'description',
        'status',
        'refund_amount',
        'refund_mode',
        'pickup_required',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function reason()
    {
        return $this->belongsTo(ReturnReason::class);
    }

    public function items()
    {
        return $this->hasMany(ReturnRequestItem::class);
    }

    public function history()
    {
        return $this->hasMany(ReturnStatusHistory::class);
    }

    public function shipment()
    {
        return $this->hasOne(ReturnShipment::class);
    }

    public function refundTransaction()
    {
        return $this->hasOne(RefundTransaction::class);
    }
}
