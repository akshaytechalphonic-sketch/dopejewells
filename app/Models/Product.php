<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use \App\Traits\HasFileUploads;

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($product) {
            if (empty($product->slug)) {
                $slug = Str::slug($product->name);
                
                // Check for uniqueness
                $count = static::whereRaw("slug RLIKE '^{$slug}(-[0-9]+)?$'")->count();
                $product->slug = $count ? "{$slug}-" . ($count + 1) : $slug;
            }
        });
    }

    protected $fillable = [
        'name', 'slug', 'description', 'base_price', 'vendor_id', 'brand_id', 'status',
        'discount_type', 'discount_value', 'hsn_sac_id', 'uom_id', 'tax_group_id',
        'is_free_shipping', 'shipping_charge', 'multiply_shipping_by_qty',
        'length', 'breadth', 'height', 'weight', 'is_returnable', 'return_window_days',
        'meta_title', 'meta_description', 'meta_keywords', 'schema_markup'
    ];

    public function vendor() { return $this->belongsTo(Vendor::class); }
    public function wishlist() { return $this->hasOne(Wishlist::class); }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function brand() { return $this->belongsTo(Brand::class); }
    public function categories() { return $this->belongsToMany(Category::class, 'product_categories'); }
    public function variants() { return $this->hasMany(ProductVariant::class); }
    public function galleries() { return $this->hasMany(ProductGallery::class); }
    public function tags() { return $this->belongsToMany(Tag::class); }


    public function hsnSac() { return $this->belongsTo(HsnSac::class); }
    public function uom() { return $this->belongsTo(Uom::class); }
    public function taxGroup() { return $this->belongsTo(TaxGroup::class); }

    public function getMinPriceAttribute()
    {
        return $this->variants->min('price') ?? collect([$this->base_price])->min() ?? 0;
    }

    public function getMinDiscountedPriceAttribute()
    {
        if ($this->variants->isEmpty()) {
            // Default to base price minus product discount
            $basePrice = $this->base_price ?? 0;
            if ($this->discount_type === 'percent' && $this->discount_value > 0) {
                return max(0, $basePrice - ($basePrice * ($this->discount_value / 100)));
            } elseif ($this->discount_type === 'amount' && $this->discount_value > 0) {
                return max(0, $basePrice - $this->discount_value);
            }
            return $basePrice;
        }

        return $this->variants->min(function($variant) {
            return $variant->discounted_price;
        });
    }

    public function getDiscountInfoAttribute()
    {
        $minPrice = $this->min_price;
        $minDiscounted = $this->min_discounted_price;
        
        if ($minDiscounted >= $minPrice || $minPrice <= 0) {
            return null;
        }

        $diff = $minPrice - $minDiscounted;
        $percent = round(($diff / $minPrice) * 100);

        if ($this->discount_type === 'percent') {
            return [
                'type' => 'percent',
                'value' => $this->discount_value,
                'label' => round($this->discount_value) . '% OFF'
            ];
        } else {
            return [
                'type' => 'amount',
                'value' => $diff,
                'label' => '₹' . number_format(ceil($diff), 0) . ' OFF'
            ];
        }
    }
}
