<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxGroup extends Model
{
    protected $fillable = ['name', 'cgst', 'sgst', 'igst', 'is_active'];
}
