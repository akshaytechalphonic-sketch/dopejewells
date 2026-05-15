<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutRequest extends Model
{
    protected $fillable = [
        'vendor_id', 'amount', 'status', 'bank_details', 
        'transaction_number', 'admin_note', 'processed_at'
    ];

    protected $casts = [
        'bank_details' => 'array',
        'processed_at' => 'datetime',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
