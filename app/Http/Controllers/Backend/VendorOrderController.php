<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubOrder;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Services\OrderServices;
use Illuminate\Support\Facades\DB;

class VendorOrderController extends Controller
{
    public function index(Request $request)
    {
        $vendorId = Auth::guard('seller')->id();

        $query = SubOrder::where('vendor_id', $vendorId)
            ->with(['order.customer', 'items'])
            ->select('sub_orders.*');

        // Advanced Filtering
        if ($request->filled('order_number')) {
            $query->where('order_number', 'LIKE', '%' . $request->order_number . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('customer')) {
            $query->whereHas('order.customer', function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->customer . '%')
                    ->orWhere('email', 'LIKE', '%' . $request->customer . '%');
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('min_total')) {
            $query->where('total', '>=', $request->min_total);
        }

        if ($request->filled('max_total')) {
            $query->where('total', '<=', $request->max_total);
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        return view('backend.vendor.orders.index', compact('orders'));
    }

    public function getItems($id)
    {
        $vendorId = Auth::guard('seller')->id();
        $subOrder = SubOrder::where('vendor_id', $vendorId)
            ->with(['items.variant.product'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'items' => $subOrder->items,
            'sub_order' => $subOrder
        ]);
    }

    public function bulkAction(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:sub_orders,id',
            'action' => 'required|in:approve,cancel'
        ]);

        // marke every suborder as approved.
        if ($request->action == 'approve') {
            foreach ($request->ids as $id) {
                // make all items status as approved.
                $items = OrderItem::where('sub_order_id', $id)->get();
                // make transecation for atomicity
                DB::beginTransaction();
                try {
                    foreach ($items as $item) {
                        $item->update(['status' => 'confirmed']);
                    }
                    $subOrder = SubOrder::where('vendor_id', Auth::guard('seller')->id())->findOrFail($id);
                    $subOrder->update(['status' => 'confirmed']);
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to update order status. Please try again.'
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Status changed successfully (Bulk Action: ' . ucfirst($request->action) . ')'
        ]);
    }

    public function show($id)
    {
        $vendorId = Auth::guard('seller')->id();

        $order = SubOrder::where('vendor_id', $vendorId)
            ->with(['order.customer', 'order.shippingAddress', 'items.variant.product'])
            ->findOrFail($id);
        //dd($order);

        return view('backend.vendor.orders.show', compact('order'));
    }

    public function printLabel($id, $type)
    {
        $vendorId = Auth::guard('seller')->id();

        $subOrder = SubOrder::where('vendor_id', $vendorId)
            ->with(['order.customer.addresses', 'order.shippingAddress', 'vendor'])
            ->findOrFail($id);

        return view('backend.vendor.orders.print_label', compact('subOrder', 'type'));
    }

    public function updateStatus(Request $request, $id, OrderServices $orderServices, \App\Services\AccountingService $accountingService)
    {
        $request->validate([
            'status' => 'required|in:processing,shipped,delivered',
            'tracking_number' => 'required_if:status,shipped|nullable|string',
            'carrier_name' => 'required_if:status,shipped|nullable|string',
        ]);

        $vendorId = Auth::guard('seller')->id();
        $subOrder = SubOrder::where('vendor_id', $vendorId)->with('items')->findOrFail($id);

        $data = ['status' => $request->status];
        if ($request->status === 'shipped') {
            $data['tracking_number'] = $request->tracking_number;
            $data['carrier_name'] = $request->carrier_name;
            $data['shipped_at'] = now();
        }

        DB::transaction(function () use ($subOrder, $request, $data, $orderServices, $accountingService) {
            // 1. Update SubOrder
            $subOrder->update($data);

            // 2. Propagate to Items
            foreach ($subOrder->items as $item) {
                if ($item->status !== 'cancelled') {
                    $item->update(['status' => $request->status]);

                    // 3. Handle Shipments
                    if ($request->status === 'shipped') {
                        \App\Models\Shipment::updateOrCreate(
                            ['order_item_id' => $item->id],
                            [
                                'order_id' => $item->order_id,
                                'carrier' => $request->carrier_name,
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
                }
            }

            // 4. Sync Master Order Status via OrderServices
            $orderServices->updateOrderStatusBySubOrders($subOrder->id);

            // 5. Settlement on delivery
            if ($request->status === 'delivered') {
                $accountingService->settleSubOrderFunds($subOrder);
            }
        });

        return redirect()->back()->with('success', 'Order and items updated successfully.');
    }

    public function updateItemStatus(Request $request, $id, OrderServices $orderServices)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered',
            'carrier' => 'required_if:status,shipped|nullable|string',
            'tracking_number' => 'required_if:status,shipped|nullable|string',
        ]);

        $vendorId = Auth::guard('seller')->id();
        $item = \App\Models\OrderItem::whereHas('subOrder', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })->with('subOrder')->findOrFail($id);

        if ($item->status === 'cancelled') {
            return redirect()->back()->with('error', 'Cannot update status of a cancelled item.');
        }

        $item->update(['status' => $request->status]);

        if ($request->status === 'shipped') {
            \App\Models\Shipment::create([
                'order_id' => $item->order_id,
                'order_item_id' => $item->id,
                'carrier' => $request->carrier,
                'tracking_number' => $request->tracking_number,
                'status' => 'shipped',
                'shipped_at' => now(),
            ]);
        }

        // Update hierarchy status (SubOrder and Order)
        $orderServices->updateSubOrderStatus($item->sub_order_id);

        // Check if Sub-Order became delivered to trigger settlement
        $subOrder = $item->subOrder()->first();
        if ($subOrder->status === 'delivered') {
            $accountingService = app(\App\Services\AccountingService::class);
            $accountingService->settleSubOrderFunds($subOrder);
        }

        return redirect()->back()->with('success', 'Item status updated successfully.');
    }

    public function fulfillment($id)
    {
        $vendorId = Auth::guard('seller')->id();

        $order = SubOrder::where('vendor_id', $vendorId)
            ->with(['order.customer', 'order.shippingAddress', 'items.variant.product'])
            ->findOrFail($id);
        //dd($order);

        return view('backend.vendor.orders.fulfillment', compact('order'));
    }

    //cancle suborder item
    public function cancelItem(Request $request, $id, OrderServices $orderServices)
    {
        //dd('hey there');
        $orderServices->cancelOrderItem($id, 'ORDER_ITEM');

        // Dummy logic as requested
        return response()->json([
            'success' => true,
            'message' => 'Item cancelled successfully'
        ]);
    }

    //Cancel complete Suborder
    public function cancel(Request $request, $id, OrderServices $orderServices)
    {
        // $vendorId = Auth::guard('seller')->id();
        // $subOrder = SubOrder::where('vendor_id', $vendorId)->findOrFail($id);

        // if ($subOrder->status === 'shipped' || $subOrder->status === 'delivered') {
        //     return response()->json(['success' => false, 'message' => 'Cannot cancel a shipped or delivered order.'], 400);
        // }

        // Dummy logic
        //$subOrder->update(['status' => 'cancelled']);
        $orderServices->cancelOrderItem($id, 'FUll_SUB_ORDER');
        return response()->json([
            'success' => true,
            'message' => 'Order cancelled successfully (Dummy)'
        ]);
    }
}
