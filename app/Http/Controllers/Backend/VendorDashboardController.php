<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class VendorDashboardController extends Controller
{
    public function index()
    {
        $vendorId = Auth::guard('seller')->id();

        $stats = [
            'total_products' => Product::where('vendor_id', $vendorId)->count(),
            'active_products' => Product::where('vendor_id', $vendorId)->where('status', 'active')->count(),
            // Orders containing vendor's products
            'total_orders' => Order::whereHas('items.variant.product', function($query) use ($vendorId) {
                $query->where('vendor_id', $vendorId);
            })->count(),
            // Calculating total sales from those order items
            'total_sales' => OrderItem::whereHas('variant.product', function($query) use ($vendorId) {
                $query->where('vendor_id', $vendorId);
            })->sum(\Illuminate\Support\Facades\DB::raw('quantity * unit_price')),
        ];

        return view('backend.vendor.dashboard', compact('stats'));
    }
}
