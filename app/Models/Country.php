<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = ['iso_code', 'name', 'phone_code', 'is_active'];

    public function states()
    {
        return $this->hasMany(State::class);
    }
    
    public function scopeActive($query, $param1 = null){
     return $query->where('is_active',1);
    }

}
