<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\ShoppingCart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('buyer')->check()) {
            return redirect()->route('customer.dashboard');
        }
        return view('frontend.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('buyer')->attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();

            // Transfer guest cart & wishlist if exists
            $this->transferGuestCart(Auth::guard('buyer')->id());
            $this->transferGuestWishlist(Auth::guard('buyer')->id());

            return redirect()->intended(route('customer.dashboard'))
                ->with('success', 'Logged in successfully!');
        }


        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        if (Auth::guard('buyer')->check()) {
            return redirect()->route('customer.dashboard');
        }
        return view('frontend.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('buyer')->login($customer);

        // Transfer guest cart & wishlist
        $this->transferGuestCart($customer->id);
        $this->transferGuestWishlist($customer->id);

        return redirect()->route('customer.dashboard')
            ->with('success', 'Account created successfully!');
    }

    public function logout(Request $request)
    {
        Auth::guard('buyer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Logged out successfully!');
    }

    protected function transferGuestCart($customerId)
    {
        $guestCustomerId = session('guest_customer_id');
        if ($guestCustomerId) {
            $guestCart = ShoppingCart::where('customer_id', $guestCustomerId)->first();
            if ($guestCart) {
                $customerCart = ShoppingCart::firstOrCreate(['customer_id' => $customerId]);
                
                foreach ($guestCart->items as $item) {
                    $existingItem = $customerCart->items()->where('variant_id', $item->variant_id)->first();
                    if ($existingItem) {
                        $existingItem->increment('quantity', $item->quantity);
                        $item->delete();
                    } else {
                        $item->cart_id = $customerCart->id;
                        $item->save();
                    }
                }
                $guestCart->delete();
                // Optionally delete the guest customer record too
                Customer::where('id', $guestCustomerId)->delete();
            }
        }
    }
    protected function transferGuestWishlist($customerId)

    {
        $guestCustomerId = session('guest_customer_id');
        if ($guestCustomerId) {
            $guestWishlist = \App\Models\Wishlist::where('customer_id', $guestCustomerId)->first();
            if ($guestWishlist) {
                $customerWishlist = \App\Models\Wishlist::firstOrCreate(['customer_id' => $customerId]);
                
                foreach ($guestWishlist->items as $item) {
                    $existingItem = $customerWishlist->items()->where('product_id', $item->product_id)->first();
                    if ($existingItem) {
                        $item->delete();
                    } else {
                        $item->wishlist_id = $customerWishlist->id;
                        $item->save();
                    }
                }
                $guestWishlist->delete();
            }
        }
    }
}
