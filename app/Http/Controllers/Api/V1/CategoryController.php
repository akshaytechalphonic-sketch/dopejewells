<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index(Request $request)
    {
        $categories = \App\Models\Category::with('children')->whereNull('parent_id')->get();
        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Display the specified category with nested children and products.
     */
    public function show(string $id)
    {
        $category = \App\Models\Category::with(['children', 'products' => function($q) {
            $q->with('vendor', 'brand', 'variants')->limit(10);
        }])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $category
        ]);
    }
}
