<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\AttributeValue;

class AttributeController extends Controller
{
    public function index()
    {
        $attributes = Attribute::with('attributeValues')->latest()->paginate(15);
        return view('backend.attributes.index', compact('attributes'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('backend.attributes.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:attributes,name',
            'values' => 'required|array|min:1',
            'values.*.value' => 'required|string|max:255',
            'values.*.categories' => 'nullable|array',
            'values.*.categories.*' => 'exists:categories,id',
        ]);

        $attribute = Attribute::create(['name' => $request->name]);
        
        foreach ($request->values as $vData) {
            $value = $attribute->attributeValues()->create(['value' => trim($vData['value'])]);
            if (!empty($vData['categories'])) {
                $value->categories()->sync($vData['categories']);
            }
        }

        return redirect()->route('admin.attributes.index')->with('success', 'Attribute & Values created successfully.');
    }

    public function edit(string $id)
    {
        $attribute = Attribute::with(['attributeValues.categories'])->findOrFail($id);
        $categories = Category::all();
        return view('backend.attributes.form', compact('attribute', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $attribute = Attribute::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:attributes,name,' . $id,
            'values' => 'required|array|min:1',
            'values.*.value' => 'required|string|max:255',
            'values.*.categories' => 'nullable|array',
            'values.*.categories.*' => 'exists:categories,id',
        ]);

        $attribute->update(['name' => $request->name]);

        $existingValueIds = [];
        foreach ($request->values as $vData) {
            if (isset($vData['id']) && $vData['id']) {
                $value = AttributeValue::find($vData['id']);
                if ($value && $value->attribute_id == $attribute->id) {
                    $value->update(['value' => trim($vData['value'])]);
                    $value->categories()->sync($vData['categories'] ?? []);
                    $existingValueIds[] = $value->id;
                }
            } else {
                $newValue = $attribute->attributeValues()->create(['value' => trim($vData['value'])]);
                if (!empty($vData['categories'])) {
                    $newValue->categories()->sync($vData['categories']);
                }
                $existingValueIds[] = $newValue->id;
            }
        }

        // Delete values not present in update
        $attribute->attributeValues()->whereNotIn('id', $existingValueIds)->delete();

        return redirect()->route('admin.attributes.index')->with('success', 'Attribute & Values updated successfully.');
    }

    public function destroy(string $id)
    {
        $attribute = Attribute::findOrFail($id);
        
        // If these values are used in product_variants, this could cause foreign key issues.
        // For safe deletion, we just delete values first. Due to DB constraints, it might fail.
        try {
            $attribute->attributeValues()->delete();
            $attribute->delete();
            return redirect()->route('admin.attributes.index')->with('success', 'Attribute deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.attributes.index')->with('error', 'Cannot delete this attribute because its values are being used by products.');
        }
    }
}
