<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorDocument extends Model
{
    protected $fillable = [
        'vendor_id', 'document_type', 'file_path', 'status', 'rejection_reason'
    ];

    public function vendor() { return $this->belongsTo(Vendor::class); }
}
