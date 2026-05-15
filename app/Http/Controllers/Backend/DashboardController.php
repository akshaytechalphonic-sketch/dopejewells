<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $metrics = [
            'totalSales'      => \App\Models\Order::where('status', 'completed')->sum('total_amount') ?? 0,
            'totalOrders'     => \App\Models\Order::count(),
            'totalProducts'   => \App\Models\Product::count(),
            'lowStockProducts'=> \App\Models\ProductVariant::where('stock_quantity', '<', 10)->count(),
        ];

        return view('backend.dashboard', compact('metrics'));
    }
}
