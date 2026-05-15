<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $promotions = \App\Models\Promotion::withCount(['rules', 'categories', 'products'])->latest()->paginate(15);
        return view('backend.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        $products = \App\Models\Product::where('status', 'active')->get();
        return view('backend.promotions.form', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|max:255|unique:promotions,code',
            'discount_type' => 'required|string|in:fixed,percentage,dynamic',
            'discount_value' => 'required|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_active' => 'boolean',
            'usage_limit' => 'nullable|integer|min:1',
            'usage_limit_per_user' => 'nullable|integer|min:1',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'products' => 'nullable|array',
            'products.*' => 'exists:products,id',
            'rules' => 'nullable|array',
            'rules.*.rule_type' => 'required|string',
            'rules.*.configuration' => 'nullable|array',
        ]);

        $data = $request->except(['categories', 'products', 'rules']);
        $data['is_active'] = $request->has('is_active');
        $promotion = \App\Models\Promotion::create($data);

        if ($request->has('categories')) {
            $promotion->categories()->sync($request->categories);
        }

        if ($request->has('products')) {
            $promotion->products()->sync($request->products);
        }

        if ($request->has('rules')) {
            foreach ($request->rules as $ruleData) {
                $promotion->rules()->create([
                    'rule_type' => $ruleData['rule_type'],
                    'configuration' => $ruleData['configuration'] ?? []
                ]);
            }
        }

        return redirect()->route('admin.promotions.index')->with('success', 'Promotion created successfully.');
    }

    public function show(string $id)
    {
        $promotion = \App\Models\Promotion::with(['categories', 'products', 'rules'])->findOrFail($id);
        return view('backend.promotions.show', compact('promotion'));
    }

    public function edit(string $id)
    {
        $promotion = \App\Models\Promotion::with(['categories', 'products', 'rules'])->findOrFail($id);
        $categories = \App\Models\Category::all();
        $products = \App\Models\Product::where('status', 'active')->get();
        return view('backend.promotions.form', compact('promotion', 'categories', 'products'));
    }

    public function update(Request $request, string $id)
    {
        // dd($request);
        $promotion = \App\Models\Promotion::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|max:255|unique:promotions,code,' . $id,
            'discount_type' => 'required|string|in:fixed,percentage,dynamic',
            'discount_value' => 'required|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_active' => 'boolean',
            'usage_limit' => 'nullable|integer|min:1',
            'usage_limit_per_user' => 'nullable|integer|min:1',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'products' => 'nullable|array',
            'products.*' => 'exists:products,id',
            'rules' => 'nullable|array',
            'rules.*.rule_type' => 'required|string',
            'rules.*.configuration' => 'nullable|array',
            'rules.*.id' => 'nullable|exists:promotion_rules,id'
        ]);

        $data = $request->except(['categories', 'products', 'rules']);
        $data['is_active'] = $request->has('is_active');
        $promotion->update($data);

        $promotion->categories()->sync($request->categories ?? []);
        $promotion->products()->sync($request->products ?? []);

        // Manage dynamic rules
        $existingRuleIds = [];
        if ($request->has('rules')) {
            foreach ($request->rules as $ruleData) {
                if (isset($ruleData['id']) && $ruleData['id']) {
                    $rule = \App\Models\PromotionRule::find($ruleData['id']);
                    if ($rule && $rule->promotion_id == $promotion->id) {
                        $rule->update([
                            'rule_type' => $ruleData['rule_type'],
                            'configuration' => $ruleData['configuration'] ?? []
                        ]);
                        $existingRuleIds[] = $rule->id;
                    }
                } else {
                    $newRule = $promotion->rules()->create([
                        'rule_type' => $ruleData['rule_type'],
                        'configuration' => $ruleData['configuration'] ?? []
                    ]);
                    $existingRuleIds[] = $newRule->id;
                }
            }
        }

        // Delete rules that were removed in the UI
        $promotion->rules()->whereNotIn('id', $existingRuleIds)->delete();

        return redirect()->route('admin.promotions.index')->with('success', 'Promotion updated successfully.');
    }

    public function destroy(string $id)
    {
        $promotion = \App\Models\Promotion::findOrFail($id);
        $promotion->delete();
        return redirect()->route('admin.promotions.index')->with('success', 'Promotion deleted successfully.');
    }
}
