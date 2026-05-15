<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VendorProfileController extends Controller
{
    use \App\Traits\HasFileUploads;

    public function edit()
    {
        $vendor = Auth::guard('seller')->user();
        return view('backend.vendor.profile', compact('vendor'));
    }

    public function update(Request $request)
    {
        $vendor = Auth::guard('seller')->user();

        $request->validate([
            'shop_name' => 'required|string|max:255|unique:vendors,shop_name,' . $vendor->id,
            'email' => 'required|string|email|max:255|unique:vendors,email,' . $vendor->id,
            'phone' => 'nullable|string|max:20',
            'shop_description' => 'nullable|string',
            'shop_logo' => 'nullable|image|max:1024',
            'shop_banner' => 'nullable|image|max:2048',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
        ]);

        $data = $request->except(['shop_logo', 'shop_banner']);
        $data['shop_slug'] = Str::slug($request->shop_name);

        if ($request->hasFile('shop_logo')) {
            if ($vendor->shop_logo) $this->deleteFile($vendor->shop_logo);
            $data['shop_logo'] = $this->uploadFile($request->file('shop_logo'), 'uploads/vendors/logos');
        }

        if ($request->hasFile('shop_banner')) {
            if ($vendor->shop_banner) $this->deleteFile($vendor->shop_banner);
            $data['shop_banner'] = $this->uploadFile($request->file('shop_banner'), 'uploads/vendors/banners');
        }

        $vendor->update($data);

        return back()->with('success', 'Shop profile updated successfully.');
    }
}
