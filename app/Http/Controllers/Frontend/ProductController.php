<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Brand;

class ProductController extends Controller
{
    public function index(Request $request, Category $category = null)
    {
    //   dd($request->all());
        $query = Product::with(['brand', 'categories', 'variants', 'galleries']);

        // Search
        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%');
            });
        }

        // Category Filter
        // if ($category) {
        //     $query->whereHas('categories', function ($q) use ($category) {
        //         $q->where('categories.id', $category->id);
        //     });
        // } elseif ($request->filled('category')) {
        //     $query->whereHas('categories', function ($q) use ($request) {
        //         $q->where('categories.id', $request->category)
        //             ->orWhere('categories.slug', $request->category);
        //     });
        // }

       if ($category) {
    $categoryIds = array_merge(
        [$category->id],
        $category->children()->pluck('id')->toArray() // ✅ FIX
    );

    $query->whereHas('categories', function ($q) use ($categoryIds) {
        $q->whereIn('categories.id', $categoryIds);
    });
}
elseif ($request->filled('category')) {
    $selectedCategory = Category::where('slug', $request->category)
        ->orWhere('id', $request->category)
        ->first();

    if ($selectedCategory) {
        $categoryIds = array_merge(
            [$selectedCategory->id],
            $selectedCategory->children()->pluck('id')->toArray() // ✅ FIX
        );

        $query->whereHas('categories', function ($q) use ($categoryIds) {
            $q->whereIn('categories.id', $categoryIds);
        });
    }
}

        // Brand Filter (Multiple)
        if ($request->filled('brand_id')) {
            $query->whereIn('brand_id', (array)$request->brand_id);
        }

        // Price Filter (against variants)
        if ($request->filled('max_price')) {
            $query->whereHas('variants', function($q) use ($request) {
                $q->where('price', '<=', $request->max_price);
            });
        }

        // Attribute Filters
        if ($request->filled('attribute_values')) {
            foreach ($request->attribute_values as $attrId => $valueIds) {
                if (!empty($valueIds)) {
                    $query->whereHas('variants.attributeValues', function($q) use ($valueIds) {
                        $q->whereIn('attribute_values.id', (array)$valueIds);
                    });
                }
            }
        }

        // Sorting
        switch ($request->input('sort')) {
            case 'price_low':
                $query->join('product_variants', 'products.id', '=', 'product_variants.product_id')
                    ->select('products.*')
                    ->groupBy('products.id')
                    ->orderByRaw('MIN(product_variants.price) ASC');
                break;
            case 'price_high':
                $query->join('product_variants', 'products.id', '=', 'product_variants.product_id')
                    ->select('products.*')
                    ->groupBy('products.id')
                    ->orderByRaw('MIN(product_variants.price) DESC');
                break;
            case 'popular':
                // For now popular means more variants or just latest
                $query->withCount('variants')->orderBy('variants_count', 'desc');
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        // Data for Filters
        $categories = Category::whereNotNull('parent_category_id')->withCount('products')->get();
        $brands = Brand::withCount('products')->get();
        
        // Dynamic Attributes (Color, Size, etc.)
        $attributes = \App\Models\Attribute::with('attributeValues')->get();
        $banners = Banner::where('status', true)
            ->where('page_id', 7)
            ->where(function ($query) {
                $now = now();
                $query->where(function ($q) use ($now) {
                    $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
                })->where(function ($q) use ($now) {
                    $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
                });
            })
            ->orderBy('sort_order')
            ->first();


        $page = \App\Models\Page::where('slug', 'product-list')->first();
        return view('frontend.products.index', compact('products', 'categories', 'brands', 'category', 'attributes','banners', 'page'));
    }

    public function show(Product $product)
    {
        $product->load(['brand', 'categories', 'variants.galleries', 'variants.attributeValues.attribute', 'galleries', 'vendor', 'reviews' => function($q) {
            $q->where('status', 'approved')->with('customer')->latest();
        }]);

        $promotionService = new \App\Services\PromotionService();
        $bestPromo = $promotionService->getBestPromotionForProduct($product);

        // Fetch all applicable promotions (including coupons to display)
        $categoryIds = $product->categories->pluck('id')->toArray();
        $promotions = \App\Models\Promotion::active()
            ->where(function($query) use ($product, $categoryIds) {
                $query->whereHas('products', function($q) use ($product) {
                    $q->where('products.id', $product->id);
                })
                ->orWhereHas('categories', function($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                })
                ->orWhere(function($q) use ($product) {
                    $q->whereDoesntHave('products')
                      ->whereDoesntHave('categories')
                      ->where(function($sq) use ($product) {
                          $sq->whereNull('vendor_id')
                            ->orWhere('vendor_id', $product->vendor_id);
                      });
                });
            })
            ->get();
           
        $reviews = $product->reviews;
        $averageRating = $reviews->avg('rating') ?: 0;

        return view('frontend.products.show', compact('product', 'promotions', 'bestPromo', 'reviews', 'averageRating'));
    }
}
