<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HsnSac extends Model
{
    protected $fillable = ['code', 'description', 'tax_rate', 'is_active'];
}
