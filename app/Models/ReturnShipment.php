<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnShipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'return_request_id',
        'logistic_type',
        'courier_name',
        'tracking_number',
        'pickup_date',
        'delivery_date',
        'status',
    ];

    protected $casts = [
        'pickup_date' => 'datetime',
        'delivery_date' => 'datetime',
    ];

    public function returnRequest()
    {
        return $this->belongsTo(ReturnRequest::class);
    }
}
