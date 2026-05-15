<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminShipmentController extends Controller
{
    /**
     * Display a listing of shipments for the current vendor.
     * Optimized for large datasets using pagination and eager loading.
     */
    public function index(Request $request)
    {
        // Query shipments
        $query = Shipment::with(['order.customer', 'item.variant.product']);

        // Filtering
        if ($request->filled('tracking_number')) {
            $query->where('tracking_number', 'LIKE', '%' . $request->tracking_number . '%');
        }

        if ($request->filled('carrier')) {
            $query->where('carrier', 'LIKE', '%' . $request->carrier . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('shipped_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('shipped_at', '<=', $request->date_to);
        }

        $shipments = $query->latest('shipped_at')->paginate(20)->withQueryString();

        return view('backend.admin.shipments.index', compact('shipments'));
    }

    /**
     * Display the specified shipment. (Optional future enhancement)
     */
    public function show($id)
    {
        $shipment = Shipment::with(['order.customer', 'item.variant.product', 'order.shippingAddress'])->findOrFail($id);

        return view('backend.admin.shipments.show', compact('shipment'));
    }

    /**
     * Mark a shipment as delivered.
     */
    public function markDelivered(Request $request, $id, \App\Services\OrderServices $orderServices, \App\Services\AccountingService $accountingService)
    {
        $shipment = Shipment::findOrFail($id);

        if ($shipment->status === 'delivered') {
            return redirect()->back()->with('info', 'Shipment is already marked as delivered.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($shipment, $orderServices, $accountingService) {
            // 1. Update Shipment record
            $shipment->update([
                'status' => 'delivered',
                'delivered_at' => now()
            ]);

            // 2. Update OrderItem record
            $shipment->item->update(['status' => 'delivered']);

            // 3. Update Hierarchy (Master Order)
            $orderServices->updateOrderStatusFromItems($shipment->item->order_id);
        });

        return redirect()->back()->with('success', 'Shipment marked as delivered successfully and funds settled.');
    }

    /**
     * Mark multiple shipments as delivered.
     */
    public function bulkMarkDelivered(Request $request, \App\Services\OrderServices $orderServices, \App\Services\AccountingService $accountingService)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:shipments,id'
        ]);

        $shipmentIds = $request->ids;

        $shipments = Shipment::whereIn('id', $shipmentIds)->get();

        if ($shipments->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No valid shipments selected.']);
        }

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($shipments, $orderServices, $accountingService) {
                $processedSubOrderIds = [];

                foreach ($shipments as $shipment) {
                    if ($shipment->status !== 'delivered') {
                        // 1. Update Shipment record
                        $shipment->update([
                            'status' => 'delivered',
                            'delivered_at' => now()
                        ]);

                        // 2. Update OrderItem record
                        $shipment->item->update(['status' => 'delivered']);

                        // 3. Collect Order IDs for syncing
                        $processedSubOrderIds[] = $shipment->item->order_id;
                    }
                }

                // 4. Update Hierarchies
                foreach (array_unique($processedSubOrderIds) as $orderId) {
                    $orderServices->updateOrderStatusFromItems($orderId);
                }
            });

            return response()->json(['success' => true, 'message' => count($shipments) . ' shipments marked as delivered.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to process bulk delivery: ' . $e->getMessage()]);
        }
    }
}
