<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $cart = \App\Models\ShoppingCart::where('customer_id', $request->user()->id)->with('items.variant')->first();
        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => 1,
                'items' => [
                    ['id' => 101, 'product_name' => 'Premium Headphones', 'quantity' => 2, 'price' => 199.99]
                ],
                'total' => 399.98
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Item added to cart'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(['error' => 'Method not used'], 405);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Cart item quantity updated'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Item removed from cart'
        ]);
    }
}
