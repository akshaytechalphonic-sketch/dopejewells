<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    //

    protected $fillable = [
        'name', 'description', 'code', 'vendor_id', 'discount_type', 'discount_value', 
        'valid_from', 'valid_until', 'is_active', 'usage_limit', 'usage_limit_per_user'
    ];

    protected $casts = [
        'valid_from' => 'datetime', 
        'valid_until' => 'datetime',
        'is_active' => 'boolean'
    ];

    public function vendor() { return $this->belongsTo(Vendor::class); }

    public function orders() { return $this->belongsToMany(Order::class, 'order_promotions'); }

    public function categories() { return $this->belongsToMany(Category::class, 'promotion_categories'); }

    public function products() { return $this->belongsToMany(Product::class, 'promotion_products'); }

    public function rules() { return $this->hasMany(PromotionRule::class); }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $now = now();
                $q->where(function($sq) use ($now) {
                    $sq->whereNull('valid_from')->orWhere('valid_from', '<=', $now);
                })->where(function($sq) use ($now) {
                    $sq->whereNull('valid_until')->orWhere('valid_until', '>=', $now);
                });
            });
    }
}
