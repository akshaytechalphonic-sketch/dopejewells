<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use \App\Traits\HasFileUploads;

    protected $fillable = ['name', 'logo_url'];

    public function products() { return $this->hasMany(Product::class); }
}
