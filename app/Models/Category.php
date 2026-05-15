<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use \App\Traits\HasFileUploads;

    protected $fillable = ['name', 'slug', 'parent_category_id', 'image_url'];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($category) {
            if (empty($category->slug)) {
                $slug = Str::slug($category->name);
                $originalSlug = $slug;
                $count = 1;

                while (static::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                    $slug = $originalSlug . '-' . $count++;
                }

                $category->slug = $slug;
            }
        });
    }

    public function parent() { return $this->belongsTo(Category::class, 'parent_category_id'); }
    public function children() { return $this->hasMany(Category::class, 'parent_category_id'); }
    public function products() { return $this->belongsToMany(Product::class, 'product_categories'); }
    public function attributes() { return $this->belongsToMany(Attribute::class, 'category_attributes'); }
    public function attributeValues() { return $this->belongsToMany(AttributeValue::class, 'category_attribute_values'); }
    public function tags() { return $this->belongsToMany(Tag::class); }
}
