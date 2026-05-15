<?php

namespace App\Services;

use App\Models\Promotion;
use App\Models\Product;
use App\Models\CartItem;
use Carbon\Carbon;

class PromotionService
{
    /**
     * Calculate discounted price for a single product/variant.
     */
    public function calculateDiscountedPrice($price, Promotion $promotion)
    {
        if ($promotion->discount_type === 'percentage') {
            return $price - ($price * ($promotion->discount_value / 100));
        }

        if ($promotion->discount_type === 'fixed') {
            return max(0, $price - $promotion->discount_value);
        }

        return $price;
    }

    /**
     * Get the best automatic promotion for a product.
     */
    public function getBestPromotionForProduct(Product $product)
    {
        $categoryIds = $product->categories->pluck('id')->toArray();

        return Promotion::active()
            ->where(function ($query) use ($product, $categoryIds) {
                $query->whereHas('products', function ($q) use ($product) {
                    $q->where('products.id', $product->id);
                })
                    ->orWhereHas('categories', function ($q) use ($categoryIds) {
                        $q->whereIn('categories.id', $categoryIds);
                    })
                    ->orWhere(function ($q) use ($product) {
                        $q->whereDoesntHave('products')
                            ->whereDoesntHave('categories')
                            ->where(function ($sq) use ($product) {
                                $sq->whereNull('vendor_id')
                                    ->orWhere('vendor_id', $product->vendor_id);
                            });
                    });
            })
            ->orderByRaw("CASE WHEN discount_type = 'percentage' THEN discount_value ELSE discount_value / 100 END DESC")
            ->first();
    }

    /**
     * Get summarized discount info for display on product cards.
     */
    public function getProductDiscountInfo(Product $product)
    {
        $minPrice = $product->variants->min('price');
        if (!$minPrice)
            return null;

        $bestPromo = $this->getBestPromotionForProduct($product);
        if (!$bestPromo)
            return null;

        $discountedPrice = $this->calculateDiscountedPrice($minPrice, $bestPromo);

        if ($discountedPrice >= $minPrice) {
            // Check for BOGO rules if price discount isn't there
            if ($bestPromo->rules->where('rule_type', 'bogo')->first()) {
                return [
                    'original_price' => $minPrice,
                    'discounted_price' => $minPrice,
                    'percentage' => null,
                    'label' => 'BOGO',
                    'promotion' => $bestPromo
                ];
            }
            return null;
        }

        $percentage = 0;
        if ($bestPromo->discount_type === 'percentage') {
            $percentage = round($bestPromo->discount_value);
        } else {
            $percentage = round((($minPrice - $discountedPrice) / $minPrice) * 100);
        }

        return [
            'original_price' => $minPrice,
            'discounted_price' => $discountedPrice,
            'percentage' => $percentage,
            'label' => $percentage . '% OFF',
            'promotion' => $bestPromo
        ];
    }

    /**
     * Apply promotions to a list of cart items.
     * Returns an array with updated totals, per-item discounts, and vendor breakdowns.
     */
    public function applyPromotionsToCart($items, $couponCode = null)
    {
        $appliedPromotions = [];
        $totalTax = 0;
        $totalDiscount = 0;
        $subtotal = 0;
        $totalShipping = 0;
        $vendorBreakdown = [];
        $itemDiscounts = [];
        $itemTaxes = [];
        $itemShipping = [];

        // 1. Group items by vendor
        $itemsByVendor = $items->groupBy(function ($item) {
            return $item->variant->product->vendor_id;
        });

        foreach ($itemsByVendor as $vendorId => $vendorItems) {
            $vendorSubtotal = 0;
            $vendorDiscount = 0;
            $vendorShipping = 0;
            $vendorTax = 0;
            $vendorAppliedPromos = [];

            // Check for coupon
            $coupon = null;
            if ($couponCode) {
                $coupon = Promotion::active()
                    ->where('code', $couponCode)
                    ->where(function ($q) use ($vendorId) {
                        $q->whereNull('vendor_id')->orWhere('vendor_id', $vendorId);
                    })
                    ->first();
            }

            foreach ($vendorItems as $item) {
                // Native Base Discount
                $itemPrice = $item->variant->discounted_price;
                $itemTotal = $itemPrice * $item->quantity;
                $vendorSubtotal += $itemTotal;

                // Shipping logic
                $product = $item->variant->product;
                if (!$product->is_free_shipping) {
                    $charge = (float) ($product->shipping_charge ?? 0);
                    if ($product->multiply_shipping_by_qty) {
                        $itemShippingAmount = ($charge * $item->quantity);
                    } else {
                        $itemShippingAmount = $charge;
                    }
                    $vendorShipping += $itemShippingAmount;
                } else {
                    $itemShippingAmount = 0;
                }
                $itemShipping[$item->id] = $itemShippingAmount;

                // Only use the explicitly applied coupon; do not automatically find the best promotion.
                $promo = $coupon;
                $itemDiscount = 0;

                if ($promo) {
                    // Base discount (Fixed/Percentage)
                    $discountedPrice = $this->calculateDiscountedPrice($itemPrice, $promo);
                    $itemDiscount = ($itemPrice - $discountedPrice) * $item->quantity;

                    // Rule-based discount (BOGO etc)
                    if ($promo->rules->count() > 0) {
                        foreach ($promo->rules as $rule) {
                            if ($rule->rule_type === 'bogo') {
                                $buyQty = $rule->configuration['buy_qty'] ?? 1;
                                $getQty = $rule->configuration['get_qty'] ?? 1;
                                $sets = floor($item->quantity / ($buyQty + $getQty));
                                $freeItems = $sets * $getQty;
                                $itemDiscount += $freeItems * $itemPrice;
                            }
                        }
                    }

                    $vendorDiscount += $itemDiscount;
                    $vendorAppliedPromos[$promo->id] = $promo->name;
                    $appliedPromotions[$promo->id] = $promo->name;
                }
                $itemDiscounts[$item->id] = $itemDiscount;

                // Inclusive Tax Calculation
                $finalItemTotal = max(0, $itemTotal - $itemDiscount);
                $taxRate = (float) ($product->taxGroup->igst ?? 0);
                $itemTax = 0;
                if ($taxRate > 0) {
                    $itemTax = $finalItemTotal * ($taxRate / (100 + $taxRate));
                    $vendorTax += $itemTax;
                }
                $itemTaxes[$item->id] = $itemTax;
            }

            $vendorBreakdown[$vendorId] = [
                'subtotal' => $vendorSubtotal,
                'discount' => $vendorDiscount,
                'shipping' => $vendorShipping,
                'tax' => $vendorTax,
                'total' => max(0, $vendorSubtotal - $vendorDiscount) + $vendorShipping,
                'applied_promotions' => $vendorAppliedPromos
            ];

            $subtotal += $vendorSubtotal;
            $totalDiscount += $vendorDiscount;
            $totalShipping += $vendorShipping;
            $totalTax += $vendorTax;
        }

        return [
            'subtotal' => $subtotal,
            'total_discount' => $totalDiscount,
            'total_shipping' => $totalShipping,
            'total_tax' => $totalTax,
            'total' => max(0, $subtotal - $totalDiscount) + $totalShipping,
            'applied_promotions' => $appliedPromotions,
            'vendor_breakdown' => $vendorBreakdown,
            'item_discounts' => $itemDiscounts,
            'item_taxes' => $itemTaxes,
            'item_shipping' => $itemShipping
        ];
    }
}
