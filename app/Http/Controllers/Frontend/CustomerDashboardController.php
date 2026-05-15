<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\Order;
use App\Models\SubOrder;
use App\Models\OrderItem;
use App\Models\ReturnReason;
use App\Services\ReturnService;
use Illuminate\Support\Facades\DB;
use App\Events\SyncOrderStatus;
class CustomerDashboardController extends Controller
{

    public function testEvent()
    {
        $item = OrderItem::where('id', '>', 2)->firstOrFail();
        event(new SyncOrderStatus($item));
    }
    public function index()
    {
        $customer = Auth::guard('buyer')->user();
        if (!$customer)
            return redirect()->route('login');

        /** @var \App\Models\Customer $customer */
        $stats = [
            'total_orders' => $customer->orders()->count(),
            'total_spent' => $customer->orders()->where('status', '!=', 'cancelled')->sum('total_amount'),
            'pending_orders' => $customer->orders()->whereIn('status', ['pending', 'processing'])->count(),
        ];

        $recentOrders = $customer->orders()->with('items.variant.product')->latest()->take(5)->get();

        return view('frontend.customer.dashboard', compact('customer', 'stats', 'recentOrders'));
    }

    public function orderDetails($orderNumber)
    {
        $customer = Auth::guard('buyer')->user();
        if (!$customer)
            return redirect()->route('login');

        /** @var \App\Models\Customer $customer */
        $order = $customer->orders()
            ->where('order_number', $orderNumber)
            ->with(['items.variant.product', 'shippingAddress'])
            ->firstOrFail();

        $returnReasons = ReturnReason::where('is_active', true)->get();

        return view('frontend.customer.orders.show', compact('order', 'returnReasons'));
    }

    public function cancelOrder($orderNumber)
    {
        $customer = Auth::guard('buyer')->user();
        $order = $customer->orders()->where('order_number', $orderNumber)->firstOrFail();

        if (in_array($order->status, ['shipped', 'delivered', 'cancelled'])) {
            return back()->with('error', 'This order cannot be cancelled as it is already ' . $order->status);
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'cancelled']);
            foreach ($order->items as $item) {
                $item->update(['status' => 'cancelled', 'cancelled_at' => now()]);
            }
        });

        return back()->with('success', 'Your entire order has been cancelled successfully.');
    }

    public function cancelOrderItem($orderItemId)
    {
        $customer = Auth::guard('buyer')->user();
        $item = OrderItem::whereHas('order', function ($q) use ($customer) {
            $q->where('customer_id', $customer->id);
        })->findOrFail($orderItemId);

        $order = $item->order;

        if (in_array($order->status, ['shipped', 'delivered', 'cancelled'])) {
            return back()->with('error', 'This order cannot be cancelled anymore.');
        }

        if ($item->status === 'cancelled') {
            return back()->with('error', 'Item is already cancelled.');
        }

        DB::transaction(function () use ($item, $order) {
            $item->update(['status' => 'cancelled', 'cancelled_at' => now()]);

            // Check if all items in this order are cancelled
            if ($order->items()->where('status', '!=', 'cancelled')->count() === 0) {
                $order->update(['status' => 'cancelled']);
            } else {
                app(\App\Services\OrderServices::class)->updateOrderStatusFromItems($order->id);
            }
        });

        return back()->with('success', 'Item has been cancelled.');
    }

    public function initiateReturn(Request $request, $orderItemId, ReturnService $returnService)
    {
        $customer = Auth::guard('buyer')->user();
        $item = OrderItem::whereHas('order', function ($q) use ($customer) {
            $q->where('customer_id', $customer->id);
        })->findOrFail($orderItemId);

        $request->validate([
            'reason_id' => 'required|exists:return_reasons,id',
            'type' => 'required|in:return,replacement',
            'description' => 'nullable|string|max:1000'
        ]);

        try {
            $eligibility = $returnService->validateReturnEligibility($orderItemId);
            if (!$eligibility['eligible']) {
                return back()->with('error', $eligibility['message']);
            }

            $returnService->createReturnRequest([
                'order_id' => $item->order_id,
                'customer_id' => $customer->id,
                'pickup_required' => true,
                'items' => [
                    [
                        'order_item_id' => $item->id,
                        'quantity' => $item->quantity, // Usually return whole quantity
                        'reason_id' => $request->reason_id,
                        'type' => $request->type,
                        'description' => $request->description
                    ]
                ]
            ]);

            return back()->with('success', 'Return request submitted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to process return: ' . $e->getMessage());
        }
    }

    public function profile()
    {
        $customer = Auth::guard('buyer')->user();
        return view('frontend.customer.profile', compact('customer'));
    }

    public function updateProfile(Request $request)
    {
        $customer = Auth::guard('buyer')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $customer->name = $request->name;
        $customer->phone = $request->phone;

        if ($request->filled('password')) {
            $customer->password = Hash::make($request->password);
        }

        $customer->save();

        return back()->with('success', 'Profile updated successfully!');
    }
}
