<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Product::with(['vendor', 'brand', 'categories', 'variants', 'tags']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('variants', function ($vq) use ($search) {
                        $vq->where('sku', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('id', $request->category);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('min_price')) {
            $query->where('base_price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('base_price', '<=', $request->max_price);
        }

        $products = $query->latest()->paginate($request->input('per_page', 50));
        $categories = \App\Models\Category::all();

        return view('backend.crud.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        $brands = \App\Models\Brand::all();
        // In create, we show all or none initially. Let's show all for now as fallback, 
        // but the JS will hide/show them. Or start with empty and let AJAX load.
        $attributeOptions = collect();

        $vendors = \App\Models\Vendor::all();

        $tags = \App\Models\Tag::all();
        $hsnSacs = \App\Models\HsnSac::where('is_active', true)->get();
        $uoms = \App\Models\Uom::where('is_active', true)->get();
        $taxGroups = \App\Models\TaxGroup::where('is_active', true)->get();

        return view('backend.crud.form', compact('categories', 'brands', 'vendors', 'attributeOptions', 'tags', 'hsnSacs', 'uoms', 'taxGroups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'brand_id' => 'required|exists:brands,id',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'status' => 'required|string|in:active,draft',
            'discount_type' => 'nullable|in:percent,amount',
            'discount_value' => 'nullable|numeric|min:0',
            'hsn_sac_id' => 'nullable|exists:hsn_sacs,id',
            'uom_id' => 'nullable|exists:uoms,id',
            'tax_group_id' => 'nullable|exists:tax_groups,id',
            'is_free_shipping' => 'boolean',
            'shipping_charge' => 'required_if:is_free_shipping,0|nullable|numeric|min:0',
            'multiply_shipping_by_qty' => 'boolean',
            'weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'breadth' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'is_returnable' => 'boolean',
            'return_window_days' => 'nullable|integer|min:0',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'variants' => 'required|array|min:1',
            'variants.*.sku' => 'required|string|max:100|unique:product_variants,sku',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock_quantity' => 'required|integer|min:0',
            'variants.*.weight' => 'nullable|numeric|min:0',
            'variants.*.length' => 'nullable|numeric|min:0',
            'variants.*.breadth' => 'nullable|numeric|min:0',
            'variants.*.height' => 'nullable|numeric|min:0',
            'variants.*.attribute_values' => 'nullable|array',
            'variants.*.attribute_values.*' => 'exists:attribute_values,id',
            'variants.*.gallery_ids' => 'nullable|array',
            'variants.*.gallery_ids.*' => 'exists:product_galleries,id',
        ]);

        // Always assign to the single admin vendor
        $adminVendor = \App\Models\Vendor::first();
        $vendorId = $adminVendor?->id;

        $data = $request->only('name', 'description', 'base_price', 'brand_id', 'status', 'discount_type', 'discount_value', 'hsn_sac_id', 'uom_id', 'tax_group_id', 'shipping_charge', 'weight', 'length', 'breadth', 'height', 'return_window_days', 'meta_title', 'meta_description', 'meta_keywords', 'schema_markup');
        $data['vendor_id'] = $vendorId;

        $data['is_returnable'] = $request->has('is_returnable');
        $data['is_free_shipping'] = $request->has('is_free_shipping');
        $data['multiply_shipping_by_qty'] = $request->has('multiply_shipping_by_qty');

        $data['slug'] = $request->filled('slug') ? \Illuminate\Support\Str::slug($request->slug) : \Illuminate\Support\Str::slug($request->name);
        $product = \App\Models\Product::create($data);
        Cache::forget('homepage_data');

        $product->categories()->sync($request->categories);

        if ($request->has('tags')) {
            $product->tags()->sync($request->tags);
        }

        // Handle Product Gallery
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $path = $product->uploadFile($file, 'uploads/products/' . $product->id);
                $product->galleries()->create(['image_url' => $path]);
            }
        }

        foreach ($request->variants as $index => $variantData) {
            $variant = $product->variants()->create($variantData);
            if (!empty($variantData['attribute_values'])) {
                $variant->attributeValues()->sync($variantData['attribute_values']);
            }

            // Sync shared gallery images
            if (!empty($variantData['gallery_ids'])) {
                $variant->sharedGalleries()->sync($variantData['gallery_ids']);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function show(string $id)
    {
        $query = \App\Models\Product::with(['variants.galleries', 'brand', 'vendor', 'categories', 'tags', 'reviews']);

        $product = $query->findOrFail($id);
        return view('backend.crud.show', compact('product'));
    }

    public function edit(string $id)
    {
        $query = \App\Models\Product::with(['variants.attributeValues', 'categories', 'tags']);

        $product = $query->findOrFail($id);
        $categories = \App\Models\Category::all();
        $brands = \App\Models\Brand::all();

        $selectedCategoryIds = $product->categories->pluck('id')->toArray();
        $attributeOptions = \App\Models\Attribute::whereHas('categories', function ($query) use ($selectedCategoryIds) {
            $query->whereIn('categories.id', $selectedCategoryIds);
        })->with('attributeValues')->get();

        // If no attributes found for selected categories, maybe fallback to all or empty?
        // User said "based on that need to change logic", so I'll show only mapped ones.
        if ($attributeOptions->isEmpty() && !empty($selectedCategoryIds)) {
            // If we want to strictly follow the mapping, it stays empty.
        }

        $vendors = \App\Models\Vendor::all();

        $tags = \App\Models\Tag::all();
        $hsnSacs = \App\Models\HsnSac::where('is_active', true)->get();
        $uoms = \App\Models\Uom::where('is_active', true)->get();
        $taxGroups = \App\Models\TaxGroup::where('is_active', true)->get();

        return view('backend.crud.form', compact('product', 'categories', 'brands', 'vendors', 'attributeOptions', 'tags', 'hsnSacs', 'uoms', 'taxGroups'));
    }

    public function update(Request $request, string $id)
    {
        // dd($request);
        $product = \App\Models\Product::findOrFail($id);

        // Basic validation first
        $rules = [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $id,
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'brand_id' => 'required|exists:brands,id',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'status' => 'required|string|in:active,draft',
            'discount_type' => 'nullable|in:percent,amount',
            'discount_value' => 'nullable|numeric|min:0',
            'hsn_sac_id' => 'nullable|exists:hsn_sacs,id',
            'uom_id' => 'nullable|exists:uoms,id',
            'tax_group_id' => 'nullable|exists:tax_groups,id',
            'is_free_shipping' => 'boolean',
            'shipping_charge' => 'required_if:is_free_shipping,0|nullable|numeric|min:0',
            'multiply_shipping_by_qty' => 'boolean',
            'weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'breadth' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'is_returnable' => 'boolean',
            'return_window_days' => 'nullable|integer|min:0',
            'variants' => 'required|array|min:1',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock_quantity' => 'required|integer|min:0',
            'variants.*.weight' => 'nullable|numeric|min:0',
            'variants.*.length' => 'nullable|numeric|min:0',
            'variants.*.breadth' => 'nullable|numeric|min:0',
            'variants.*.height' => 'nullable|numeric|min:0',
            'variants.*.attribute_values' => 'nullable|array',
            'variants.*.attribute_values.*' => 'exists:attribute_values,id',
            'gallery' => 'nullable|array',
            'gallery.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'existing_gallery_attributes' => 'nullable|array',
            'variants.*.gallery_ids' => 'nullable|array',
            'variants.*.gallery_ids.*' => 'exists:product_galleries,id',
        ];

        // Dynamic SKU validation for updates
        if ($request->has('variants')) {
            foreach ($request->variants as $key => $variant) {
                $variantId = $variant['id'] ?? 'NULL';
                $rules["variants.{$key}.sku"] = "required|string|max:100|unique:product_variants,sku,{$variantId},id";
            }
        }

        $request->validate($rules);

        $data = $request->only('name', 'description', 'base_price', 'brand_id', 'status', 'discount_type', 'discount_value', 'hsn_sac_id', 'uom_id', 'tax_group_id', 'shipping_charge', 'weight', 'length', 'breadth', 'height', 'return_window_days', 'meta_title', 'meta_description', 'meta_keywords', 'schema_markup', 'vendor_id');
        $data['is_returnable'] = $request->has('is_returnable');
        $data['is_free_shipping'] = $request->has('is_free_shipping');
        $data['multiply_shipping_by_qty'] = $request->has('multiply_shipping_by_qty');

        $data['slug'] = $request->filled('slug') ? \Illuminate\Support\Str::slug($request->slug) : \Illuminate\Support\Str::slug($request->name);
        $product->update($data);
        Cache::forget('homepage_data');
        $product->categories()->sync($request->categories);

        if ($request->has('tags')) {
            $product->tags()->sync($request->tags);
        } else {
            $product->tags()->detach();
        }

        // Handle Gallery Deletion
        if ($request->has('remove_gallery')) {
            foreach ($request->remove_gallery as $imageId) {
                $image = \App\Models\ProductGallery::find($imageId);
                if ($image && $image->product_id == $product->id) {
                    $product->deleteFile($image->image_url);
                    $image->delete();
                }
            }
        }

        // Handle Gallery Attribute Linking
        if ($request->has('existing_gallery_attributes')) {
            foreach ($request->existing_gallery_attributes as $imageId => $attrValueId) {
                $image = \App\Models\ProductGallery::find($imageId);
                if ($image && $image->product_id == $product->id) {
                    $image->update(['attribute_value_id' => $attrValueId ?: null]);
                }
            }
        }

        // Handle Product Gallery (New uploads)
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $path = $product->uploadFile($file, 'uploads/products/' . $product->id);
                $product->galleries()->create(['image_url' => $path]);
            }
        }

        $existingVariantIds = [];
        foreach ($request->variants as $index => $variantData) {
            if (isset($variantData['id']) && $variantData['id']) {
                $variant = \App\Models\ProductVariant::find($variantData['id']);
                if ($variant && $variant->product_id == $product->id) {
                    $variant->update($variantData);
                    if (isset($variantData['attribute_values'])) {
                        $variant->attributeValues()->sync($variantData['attribute_values']);
                    } else {
                        $variant->attributeValues()->sync([]);
                    }
                    $existingVariantIds[] = $variant->id;

                    // Sync shared gallery images
                    if (isset($variantData['gallery_ids'])) {
                        $variant->sharedGalleries()->sync($variantData['gallery_ids']);
                    } else {
                        $variant->sharedGalleries()->sync([]);
                    }
                }
            } else {
                $newVariant = $product->variants()->create($variantData);
                if (!empty($variantData['attribute_values'])) {
                    $newVariant->attributeValues()->sync($variantData['attribute_values']);
                }
                $existingVariantIds[] = $newVariant->id;

                // Sync shared gallery images
                if (!empty($variantData['gallery_ids'])) {
                    $newVariant->sharedGalleries()->sync($variantData['gallery_ids']);
                }
            }
        }

        // Delete removed variants
        $product->variants()->whereNotIn('id', $existingVariantIds)->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(string $id)
    {
        $query = \App\Models\Product::query();

        $product = $query->findOrFail($id);
        $product->delete();
        \Illuminate\Support\Facades\Cache::forget('homepage_data');
        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    public function bulkPriceUpdate(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'scope' => 'required|in:selected,category,all',
            'product_ids' => 'required_if:scope,selected|array',
            'category_id' => 'required_if:scope,category|exists:categories,id',
            'action_type' => 'required|in:fixed_increase,fixed_decrease,percentage_increase,percentage_decrease,set_fixed',
            'value' => 'required|numeric|min:0',
        ]);

        $query = \App\Models\Product::query();

        // Apply scope filter
        if ($request->scope === 'selected') {
            $query->whereIn('products.id', $request->product_ids);
        } elseif ($request->scope === 'category') {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }

        $products = $query->get();
        $updateCount = 0;

        foreach ($products as $product) {
            $oldBasePrice = $product->base_price;
            $newBasePrice = $this->calculateNewPrice($oldBasePrice, $request->action_type, $request->value);

            $product->update(['base_price' => $newBasePrice]);

            // Update Variants
            foreach ($product->variants as $variant) {
                $oldVariantPrice = $variant->price;
                $newVariantPrice = $this->calculateNewPrice($oldVariantPrice, $request->action_type, $request->value);
                $variant->update(['price' => $newVariantPrice]);
            }

            $updateCount++;
        }

        \Illuminate\Support\Facades\Cache::forget('homepage_data');

        return back()->with('success', "Successfully updated prices for {$updateCount} products and their variations.");
    }

    private function calculateNewPrice($oldPrice, $type, $value)
    {
        $newPrice = $oldPrice;

        switch ($type) {
            case 'fixed_increase':
                $newPrice = $oldPrice + $value;
                break;
            case 'fixed_decrease':
                $newPrice = $oldPrice - $value;
                break;
            case 'percentage_increase':
                $newPrice = $oldPrice + ($oldPrice * ($value / 100));
                break;
            case 'percentage_decrease':
                $newPrice = $oldPrice - ($oldPrice * ($value / 100));
                break;
            case 'set_fixed':
                $newPrice = $value;
                break;
        }

        return max(0, $newPrice);
    }
}
