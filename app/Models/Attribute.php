<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    //

    protected $fillable = ['name'];

    public function attributeValues() { return $this->hasMany(AttributeValue::class, 'attribute_id'); }
    public function categories() { return $this->belongsToMany(Category::class, 'category_attributes'); }
}
