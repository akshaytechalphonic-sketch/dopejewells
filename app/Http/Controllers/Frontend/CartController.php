<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShoppingCart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $cart = null;
        $customerId = session('guest_customer_id');

        if (Auth::guard('buyer')->check()) {
            $customerId = Auth::guard('buyer')->id();
        }

        $promotionData = [
            'subtotal' => 0,
            'total_discount' => 0,
            'total' => 0,
            'applied_promotions' => []
        ];

        if ($customerId) {
            /** @var \App\Models\ShoppingCart|null $cart */
            $cart = ShoppingCart::with(['items.variant.product.vendor', 'items.variant.attributeValues.attribute'])->where('customer_id', $customerId)->first();

            if ($cart && $cart->items->count() > 0) {
                $promotionService = new \App\Services\PromotionService();
                $couponCode = session('applied_coupon');
                $promotionData = $promotionService->applyPromotionsToCart($cart->items, $couponCode);
            }
        }

        return view('frontend.cart.index', compact('cart', 'promotionData'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string'
        ]);

        $couponCode = $request->coupon_code;
    
        $customerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
       

        if (!$customerId) {
            return redirect()->back()->with('error', 'Please add items to cart first.');
        }

        $cart = ShoppingCart::where('customer_id', $customerId)->first();
      
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        // Validate coupon exists and is active
        $coupon = \App\Models\Promotion::active()
            ->where('code', $couponCode)
            ->first();


        if (!$coupon) {
            return redirect()->back()->with('error', 'Invalid or expired coupon code.');
        }

        session(['applied_coupon' => $couponCode]);

        return redirect()->back()->with('success', 'Coupon applied successfully!');
    }

    public function removeCoupon()
    {
        session()->forget('applied_coupon');
        return redirect()->back()->with('success', 'Coupon removed.');
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $variantId = $request->variant_id;
        $quantity = $request->quantity;

        // Determine Customer ID
        $customerId = null;
        if (Auth::guard('buyer')->check()) {
            $customerId = Auth::guard('buyer')->id();
        } else {
            // Check session for guest customer
            $customerId = session('guest_customer_id');
            if (!$customerId) {
                // Create a guest customer
                $guest = \App\Models\Customer::create([
                    'name' => 'Guest User ' . Str::random(5),
                    'email' => 'guest_' . Str::random(10) . '@example.com',
                    'password' => \Illuminate\Support\Facades\Hash::make(Str::random(16))
                ]);
                $customerId = $guest->id;
                session(['guest_customer_id' => $customerId]);
            }
        }

        // Find or Create Shopping Cart
        $cart = ShoppingCart::firstOrCreate(['customer_id' => $customerId]);

        // Check if item already in cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('variant_id', $variantId)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'variant_id' => $variantId,
                'quantity' => $quantity
            ]);
        }

        if ($request->ajax()) {
            $count = CartItem::where('cart_id', $cart->id)->count();
            return response()->json([
                'status' => 'success',
                'message' => 'Product added to cart successfully!',
                'count' => $count
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }


    public function updateQuantity(Request $request)
    {
        $request->validate([
            'cart_item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::findOrFail($request->cart_item_id);

        // Verify ownership (optional but recommended)
        $customerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
        if ($cartItem->cart->customer_id != $customerId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Quantity updated successfully'
            ]);
        }

        return redirect()->back()->with('success', 'Quantity updated successfully');
    }

    public function removeItem(Request $request)
    {
        $request->validate([
            'cart_item_id' => 'required|exists:cart_items,id'
        ]);

        $cartItem = CartItem::findOrFail($request->cart_item_id);

        // Verify ownership
        $customerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
        if ($cartItem->cart->customer_id != $customerId) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        $cartItem->delete();

        return redirect()->back()->with('success', 'Item removed from cart');
    }
}
