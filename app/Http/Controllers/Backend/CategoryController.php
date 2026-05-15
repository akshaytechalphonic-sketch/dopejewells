<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Attribute;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::with('parent')->latest()->paginate(15);
        return view('backend.categories.index', compact('categories'));
    }

    public function create()
    {
        $parentCategories = Category::whereNull('parent_category_id')->get();
        $attributes = Attribute::with('attributeValues')->get();
        $tags = \App\Models\Tag::all();
        return view('backend.categories.form', compact('parentCategories', 'attributes', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'parent_category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'description', 'parent_category_id');
        if ($request->hasFile('image')) {
            $data['image_url'] = (new Category)->uploadFile($request->file('image'), 'uploads/categories');
        }
        $data['slug'] = $request->filled('slug') ? Str::slug($request->slug) : Str::slug($request->name);

        $category = Category::create($data);
        Cache::forget('homepage_data');

        if ($request->has('attributes')) {
            $category->attributes()->sync(array_filter($request->input('attributes', [])));
        }

        if ($request->has('attribute_values')) {
            $category->attributeValues()->sync(array_filter($request->input('attribute_values', [])));
        }

        if ($request->has('tags')) {
            $category->tags()->sync(array_filter($request->input('tags', [])));
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function show(string $id)
    {
        $category = Category::findOrFail($id);
        return view('backend.categories.show', compact('category')); // Optional if needed
    }

    public function edit(string $id)
    {
        $category = Category::with(['attributes', 'attributeValues', 'tags'])->findOrFail($id);
        $parentCategories = Category::whereNull('parent_category_id')->where('id', '!=', $id)->get();
        $attributes = Attribute::with('attributeValues')->get();
        $tags = \App\Models\Tag::all();
        return view('backend.categories.form', compact('category', 'parentCategories', 'attributes', 'tags'));
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug,' . $id,
            'description' => 'nullable|string',
            'parent_category_id' => 'nullable|exists:categories,id|not_in:' . $id,
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'description', 'parent_category_id');
        if ($request->hasFile('image')) {
            $data['image_url'] = $category->uploadFile($request->file('image'), 'uploads/categories', $category->image_url);
        }
        $data['slug'] = $request->filled('slug') ? Str::slug($request->slug) : Str::slug($request->name);

        $category->update($data);
        Cache::forget('homepage_data');

        if ($request->has('attributes')) {
            $category->attributes()->sync(array_filter($request->input('attributes', [])));
        } else {
            $category->attributes()->detach();
        }

        if ($request->has('tags')) {
            $category->tags()->sync(array_filter($request->input('tags', [])));
        } else {
            $category->tags()->detach();
        }

        if ($request->has('attribute_values')) {
            $category->attributeValues()->sync(array_filter($request->input('attribute_values', [])));
        } else {
            $category->attributeValues()->detach();
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        if ($category->children()->count() > 0) {
            return redirect()->route('admin.categories.index')->with('error', 'Cannot delete a category with sub-categories. Please reassign or delete them first.');
        }

        $category->delete();
        Cache::forget('homepage_data');
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }

    public function getAttributes(Request $request)
    {
        $selectedCategoryIds = $request->input('category_ids', []);
        if (empty($selectedCategoryIds)) {
            return response()->json([]);
        }

        // 1. Collect all selected IDs AND their ancestors to support inheritance
        $allCategoryIds = collect($selectedCategoryIds);
        foreach ($selectedCategoryIds as $id) {
            $category = \App\Models\Category::find($id);
            while ($category && $category->parent_category_id) {
                if (!$allCategoryIds->contains($category->parent_category_id)) {
                    $allCategoryIds->push($category->parent_category_id);
                }
                $category = $category->parent;
            }
        }
        $categoryIds = $allCategoryIds->unique()->toArray();

        // 2. Fetch attributes mapped to any of these categories (direct or inherited)
        $attributes = \App\Models\Attribute::whereHas('categories', function($query) use ($categoryIds) {
            $query->whereIn('categories.id', $categoryIds);
        })->get();

        // 3. Refined value mapping logic:
        $result = $attributes->map(function($attribute) use ($categoryIds) {
            // For each relevant category, check if it has value restrictions for this attribute
            $hasUnrestrictedCategory = false;
            $allRestrictedValues = collect();

            foreach ($categoryIds as $catId) {
                $categoryRestrictions = $attribute->attributeValues()
                    ->whereHas('categories', function($q) use ($catId) {
                        $q->where('categories.id', $catId);
                    })->get();

                if ($categoryRestrictions->isEmpty()) {
                    // Check if this category even has Attribute mapping.
                    // If it has Category-Attribute mapping but NO Category-Value mapping, it's unrestricted.
                    $isMappedToAttribute = DB::table('category_attributes')
                        ->where('category_id', $catId)
                        ->where('attribute_id', $attribute->id)
                        ->exists();

                    if ($isMappedToAttribute) {
                        $hasUnrestrictedCategory = true;
                        break;
                    }
                } else {
                    $allRestrictedValues = $allRestrictedValues->merge($categoryRestrictions);
                }
            }

            // If at least one category allows all values, or no restrictions were found at all
            if ($hasUnrestrictedCategory || $allRestrictedValues->isEmpty()) {
                $finalValues = $attribute->attributeValues;
            } else {
                // Otherwise, return the union of all restricted values across all categories
                $finalValues = $allRestrictedValues->unique('id')->values();
            }

            // Manually set the collection to the model for the JSON response
            $attribute->setRelation('attributeValues', $finalValues);
            return $attribute;
        });

        return response()->json($result);
    }
}
