<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductGallery extends Model
{
    //

    protected $fillable = ['product_id', 'attribute_value_id', 'image_url', 'alt_text', 'sort_order'];

    public function product() { return $this->belongsTo(Product::class); }
    public function attributeValue() { return $this->belongsTo(AttributeValue::class); }
    public function variants() { return $this->belongsToMany(ProductVariant::class, 'product_variant_images', 'product_gallery_id', 'variant_id'); }
}
