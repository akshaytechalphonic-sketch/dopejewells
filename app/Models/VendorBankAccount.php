<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorBankAccount extends Model
{
    protected $fillable = [
        'vendor_id', 'account_holder_name', 'account_number', 'ifsc_code', 'upi_id'
    ];

    public function vendor() { return $this->belongsTo(Vendor::class); }
}
