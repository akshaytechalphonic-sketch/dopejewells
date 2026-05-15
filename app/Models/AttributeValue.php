<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttributeValue extends Model
{
    //

    protected $fillable = ['attribute_id', 'value'];

    public function attribute() { return $this->belongsTo(Attribute::class, 'attribute_id'); }
    public function variants() { return $this->belongsToMany(ProductVariant::class, 'product_attribute_values', 'attribute_value_id', 'variant_id'); }
    public function categories() { return $this->belongsToMany(Category::class, 'category_attribute_values'); }
}
