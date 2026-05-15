<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'type',
        'subject',
        'jewelry_type',
        'stone_type',
        'budget',
        'metal_type',
        'message',
        'attachments',
        'status',
    ];

    protected $casts = [
        'jewelry_type' => 'array',
        'stone_type' => 'array',
        'attachments' => 'array',
    ];
}
