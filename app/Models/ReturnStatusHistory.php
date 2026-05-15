<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'return_status_history';

    protected $fillable = [
        'return_request_id',
        'status',
        'updated_by',
        'remarks',
    ];

    public function returnRequest()
    {
        return $this->belongsTo(ReturnRequest::class);
    }
}
