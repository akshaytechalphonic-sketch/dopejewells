<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use \App\Traits\HasFileUploads;

    protected $fillable = ['product_id', 'sku', 'price', 'stock_quantity', 'length', 'breadth', 'height', 'weight'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function attributeValues()
    {
        return $this->belongsToMany(AttributeValue::class, 'product_attribute_values', 'variant_id', 'attribute_value_id');
    }
    public function sharedGalleries()
    {
        return $this->belongsToMany(ProductGallery::class, 'product_variant_images', 'variant_id', 'product_gallery_id');
    }
    public function getDiscountedPriceAttribute()
    {
        $basePrice = $this->price;
        $product = $this->product;
        if (!$product)
            return $basePrice;

        if ($product->discount_type === 'percent' && $product->discount_value > 0) {
            return max(0, $basePrice - ($basePrice * ($product->discount_value / 100)));
        } elseif ($product->discount_type === 'amount' && $product->discount_value > 0) {
            return max(0, $basePrice - $product->discount_value);
        }

        return $basePrice;
    }

    public function galleries()
    {
        return $this->hasMany(\App\Models\VariantGallery::class, 'variant_id');
    }
}
