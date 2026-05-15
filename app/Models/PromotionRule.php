<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionRule extends Model
{
    protected $fillable = ['promotion_id', 'rule_type', 'configuration'];

    protected $casts = [
        'configuration' => 'array',
    ];

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }
}
