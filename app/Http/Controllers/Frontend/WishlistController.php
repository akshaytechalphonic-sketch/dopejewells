<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $customerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
        $wishlist = null;
        if ($customerId) {
            $wishlist = Wishlist::where('customer_id', $customerId)->with('items.product')->first();
        }
        
        return view('frontend.wishlist.index', compact('wishlist'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $customerId = Auth::guard('buyer')->id();
        
        if (!$customerId) {
            $customerId = session('guest_customer_id');
            if (!$customerId) {
                // Create a guest customer if they don't have one yet
                $guest = \App\Models\Customer::create([
                    'name' => 'Guest User ' . \Illuminate\Support\Str::random(5),
                    'email' => 'guest_' . \Illuminate\Support\Str::random(10) . '@example.com',
                    'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(16))
                ]);
                $customerId = $guest->id;
                session(['guest_customer_id' => $customerId]);
            }
        }

        $wishlist = Wishlist::firstOrCreate(['customer_id' => $customerId]);
        
        $item = $wishlist->items()->where('product_id', $request->product_id)->first();

        if ($item) {
            $item->delete();
            $action = 'removed';
        } else {
            $wishlist->items()->create(['product_id' => $request->product_id]);
            $action = 'added';
        }

        return response()->json([
            'status' => 'success',
            'action' => $action,
            'count' => $wishlist->items()->count(),
            'message' => $action === 'added' ? 'Product added to wishlist!' : 'Product removed from wishlist!'
        ]);
    }

    public function remove(WishlistItem $item)
    {
        $customerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
        if ($item->wishlist->customer_id != $customerId) {
            abort(403);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Item removed from wishlist.');
    }

}
