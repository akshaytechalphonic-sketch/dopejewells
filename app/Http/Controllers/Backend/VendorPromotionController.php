<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Promotion;
use App\Models\Category;
use App\Models\Product;
use App\Models\PromotionRule;
use Illuminate\Support\Facades\Auth;

class VendorPromotionController extends Controller
{
    public function index(Request $request)
    {
        $vendorId = Auth::guard('seller')->id();
        $promotions = Promotion::where('vendor_id', $vendorId)
            ->withCount(['rules', 'categories', 'products'])
            ->latest()
            ->paginate(15);
            
        return view('backend.vendor.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $vendorId = Auth::guard('seller')->id();
        $categories = Category::all();
        $products = Product::where('vendor_id', $vendorId)->where('status', 'active')->get();
        return view('backend.vendor.promotions.form', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $vendorId = Auth::guard('seller')->id();
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|max:255|unique:promotions,code',
            'discount_type' => 'required|string|in:fixed,percentage,dynamic',
            'discount_value' => 'required|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_active' => 'sometimes',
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
        $data['vendor_id'] = $vendorId;
        
        $promotion = Promotion::create($data);

        if ($request->has('categories')) {
            $promotion->categories()->sync($request->categories);
        }

        if ($request->has('products')) {
            // Further security check: only sync products that belong to this vendor
            $validProducts = Product::where('vendor_id', $vendorId)
                ->whereIn('id', $request->products)
                ->pluck('id');
            $promotion->products()->sync($validProducts);
        }

        if ($request->has('rules')) {
            foreach ($request->rules as $ruleData) {
                $promotion->rules()->create([
                    'rule_type' => $ruleData['rule_type'],
                    'configuration' => $ruleData['configuration'] ?? []
                ]);
            }
        }

        return redirect()->route('seller.promotions.index')->with('success', 'Promotion created successfully.');
    }

    public function edit(string $id)
    {
        $vendorId = Auth::guard('seller')->id();
        $promotion = Promotion::where('vendor_id', $vendorId)->with(['categories', 'products', 'rules'])->findOrFail($id);
        $categories = Category::all();
        $products = Product::where('vendor_id', $vendorId)->where('status', 'active')->get();
        return view('backend.vendor.promotions.form', compact('promotion', 'categories', 'products'));
    }

    public function update(Request $request, string $id)
    {
        $vendorId = Auth::guard('seller')->id();
        $promotion = Promotion::where('vendor_id', $vendorId)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|max:255|unique:promotions,code,' . $id,
            'discount_type' => 'required|string|in:fixed,percentage,dynamic',
            'discount_value' => 'required|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_active' => 'sometimes',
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
        
        if ($request->has('products')) {
            $validProducts = Product::where('vendor_id', $vendorId)
                ->whereIn('id', $request->products)
                ->pluck('id');
            $promotion->products()->sync($validProducts);
        } else {
            $promotion->products()->sync([]);
        }

        $existingRuleIds = [];
        if ($request->has('rules')) {
            foreach ($request->rules as $ruleData) {
                if (isset($ruleData['id']) && $ruleData['id']) {
                    $rule = PromotionRule::find($ruleData['id']);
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

        $promotion->rules()->whereNotIn('id', $existingRuleIds)->delete();

        return redirect()->route('seller.promotions.index')->with('success', 'Promotion updated successfully.');
    }

    public function destroy(string $id)
    {
        $vendorId = Auth::guard('seller')->id();
        $promotion = Promotion::where('vendor_id', $vendorId)->findOrFail($id);
        $promotion->delete();
        return redirect()->route('seller.promotions.index')->with('success', 'Promotion deleted successfully.');
    }
}
