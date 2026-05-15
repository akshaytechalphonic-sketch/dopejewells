<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefundTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'return_request_id',
        'customer_id',
        'amount',
        'mode',
        'status',
        'payment_reference',
    ];

    public function returnRequest()
    {
        return $this->belongsTo(ReturnRequest::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
