<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = [
        'vendor_id', 'name', 'slug', 'description', 'logo', 'banner', 'pickup_address', 'city', 'state', 'zip', 'country'
    ];

    public function vendor() { return $this->belongsTo(Vendor::class); }
}
