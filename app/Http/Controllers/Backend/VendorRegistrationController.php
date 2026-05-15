<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VendorRegistrationController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.seller-register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:vendors',
            'password' => 'required|string|min:8|confirmed',
            'shop_name' => 'required|string|max:255|unique:vendors,shop_name',
            'phone' => 'nullable|string|max:20',
        ]);

        $vendor = Vendor::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'phone' => $request->phone,
            'shop_name' => $request->shop_name,
            'shop_slug' => Str::slug($request->shop_name),
            'status' => 'pending',
            'onboarding_step' => 2,
        ]);

        Auth::guard('seller')->login($vendor);
        
        return redirect()->route('seller.onboarding')->with('success', 'Registration successful! Please complete your profile.');
    }
}
