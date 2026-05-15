<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'disk', 'path', 'filename', 'extension', 'mime_type', 'size',
        'alt_text', 'folder_id'
    ];

    protected $appends = ['url'];

    public function getUrlAttribute()
    {
        if ($this->disk === 'public') {
            return '/storage/' . ltrim($this->path, '/');
        }
        return \Illuminate\Support\Facades\Storage::disk($this->disk)->url($this->path);
    }
}
