<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    

    protected $fillable = ['customer_id', 'full_name', 'phone', 'street', 'city', 'state_id', 'state_name', 'postal_code', 'country_id', 'country_name', 'is_default'];

    protected $casts = ['is_default' => 'boolean'];

    public function customer() { return $this->belongsTo(Customer::class); }

    public function country() { return $this->belongsTo(Country::class); }

    public function state() { return $this->belongsTo(State::class); }
}
