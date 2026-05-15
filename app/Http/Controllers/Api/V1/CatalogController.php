<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $products = \App\Models\Product::with('brand')->paginate(20);
        return response()->json([
            'status' => 'success',
            'data' => [
                ['id' => 1, 'name' => 'Premium Headphones', 'price' => 199.99],
                ['id' => 2, 'name' => 'Mechanical Keyboard', 'price' => 129.50]
            ],
            'meta' => ['total' => 2, 'pages' => 1]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return response()->json(['error' => 'Method not allowed for consumers'], 405);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // $product = \App\Models\Product::with(['variants.galleries', 'brand'])->findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $id,
                'name' => 'Premium Headphones',
                'description' => 'Great sound quality.',
                'price' => 199.99,
                'variants' => []
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return response()->json(['error' => 'Method not allowed for consumers'], 405);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return response()->json(['error' => 'Method not allowed for consumers'], 405);
    }
}
