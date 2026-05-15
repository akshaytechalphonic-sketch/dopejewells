<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderServices;

class AdminOrderController extends Controller
{
    /**
     * Display a listing of orders with filters and large-scale pagination.
     */
    public function index(Request $request)
    {
        $query = Order::query()->with(['customer']);

        // Filtering by Order Number
        if ($request->filled('order_number')) {
            $query->where('order_number', 'LIKE', '%' . $request->order_number . '%');
        }

        // Filtering by Status (Master or Sub-order?) 
        // For admin, we primarily filter by master order status or check if any sub-order matches
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtering by Date Range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filtering by Customer Name/Email
        if ($request->filled('customer')) {
            $query->whereHas('customer', function($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->customer . '%')
                  ->orWhere('email', 'LIKE', '%' . $request->customer . '%');
            });
        }

        // Use simplePaginate for millions of rows to avoid expensive COUNT(*) if needed,
        // but standard paginate is usually fine with proper indexing.
        $orders = $query->latest()->paginate(20)->withQueryString();
        

        return view('backend.admin.orders.index', compact('orders'));
    }

    /**
     * Display the specified order.
     */
    public function show($id)
    {
        $order = Order::with(['customer', 'shippingAddress', 'items.variant.product'])
        ->findOrFail($id);

        return view('backend.admin.orders.show', compact('order'));
    }

    /**
     * Update the status of the order and its sub-orders.
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate([
            'status' => 'required|string|in:pending,confirmed,shipped,delivered,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        // Synchronize items status
        foreach ($order->items as $item) {
            if($item->status!=='cancelled'){
            $item->update(['status' => $request->status]);
            }
        }

        return back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Update individual item status and manage shipment tracking.
     */
    public function updateItemStatus(Request $request, $id, OrderServices $orderServices)
    {
      
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered',
            'carrier' => 'required_if:status,shipped|nullable|string',
            'tracking_number' => 'required_if:status,shipped|nullable|string',
        ]);

        $item = OrderItem::findOrFail($id);

        if ($item->status === 'cancelled') {
            return redirect()->back()->with('error', 'Cannot update status of a cancelled item.');
        }

        $item->update(['status' => $request->status]);

        if ($request->status === 'shipped') {
            \App\Models\Shipment::updateOrCreate(
                ['order_item_id' => $item->id],
                [
                    'order_id' => $item->order_id,
                    'carrier' => $request->carrier,
                    'tracking_number' => $request->tracking_number,
                    'status' => 'shipped',
                    'shipped_at' => now(),
                ]
            );
        } elseif ($request->status === 'delivered') {
            \App\Models\Shipment::where('order_item_id', $item->id)->update([
                'status' => 'delivered',
                'delivered_at' => now(),
            ]);
        }

        // Update hierarchy status (Order)
        $orderServices->updateOrderStatusFromItems($item->order_id);

        return redirect()->back()->with('success', 'Item status updated successfully.');
    }
}
