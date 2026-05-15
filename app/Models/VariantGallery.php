<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VariantGallery extends Model
{
    //

    protected $fillable = ['variant_id', 'image_url', 'alt_text', 'sort_order'];

    public function variant() { return $this->belongsTo(ProductVariant::class, 'variant_id'); }
}
