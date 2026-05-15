<?php

namespace App\Services;
use App\Models\User;
use App\Models\Order;
use App\Models\SubOrder;
use App\Models\OrderItem;
use App\Models\ReturnReason;
use App\Services\ReturnService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderServices
{
    // check if order is eligible for cancellation
    public function validateOrderCancellationEligibility(OrderItem $orderItem)
    {
        return (in_array($orderItem->status, ['pending', 'confirmed', 'processing'])) ? true : false;
    }
    // cancel order item
    // $cancellationType can be'ORDER_ITEM' 'COMPLETE_ORDER' or  "FUll_SUB_ORDER"
    public function cancelOrderItem($Id, $cancellationType, $reason = null)
    {
        $cancelled_by = "";
        if (Auth::guard('admin')->check()) {
            $cancelled_by = "Admin";
        } else if (Auth::guard("buyer")->check()) {
            $cancelled_by = "Buyer";
        } else {

            $cancelled_by = "Vendor";
        }

        if ($reason == null) {
            if ($cancelled_by == "Admin") {
                $reason = "Order cancelled by admin";
            } else if ($cancelled_by == "Buyer") {
                $reason = "Order cancelled by buyer";
            } else {
                $reason = "Order cancelled by vendor";
            }
        }
        if ($cancellationType == 'ORDER_ITEM') {
            $item = OrderItem::whereHas('order')->findOrFail($Id);
            if ($this->validateOrderCancellationEligibility($item)) {
                $item->update(['status' => 'cancelled', 'cancelled_at' => now(), 'cancelled_by' => $cancelled_by, 'cancel_reason' => $reason]);
                $this->updateOrderStatusFromItems($item->order_id);
            }

        } else if ($cancellationType == 'COMPLETE_ORDER') {
            $order = Order::findOrFail($Id);

            DB::transaction(function () use ($order, $reason, $cancelled_by) {
                foreach ($order->items as $item) {
                    if ($this->validateOrderCancellationEligibility($item)) {
                        $item->update(['status' => 'cancelled', 'cancelled_at' => now(), 'cancelled_by' => $cancelled_by, 'cancel_reason' => $reason]);
                    }
                }
                $this->updateOrderStatusFromItems($order->id);
            });
        }

    }

    // confirm orders
    // $confirmationType can be'ORDER_ITEM' 'COMPLETE_ORDER' or  "FUll_SUB_ORDER"
    public function confirmOrderItems($id, $confirmationType)
    {
        $guard = $this->getCurrentAuthGuard();
        if ($confirmationType == 'ORDER_ITEM') {

            $item = OrderItem::whereHas('order')->findOrFail($id);
            if ($this->validateOrderCancellationEligibility($item)) {
                $item->update(['status' => 'confirmed']);
                $this->updateOrderStatusFromItems($item->order_id);
            }

        } else if ($confirmationType == 'COMPLETE_ORDER') {
            $order = Order::findOrFail($id);
            DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    if ($this->validateOrderCancellationEligibility($item)) {
                        $item->update(['status' => 'confirmed']);
                    }
                }
                $this->updateOrderStatusFromItems($order->id);
            });
        }
    }

    function getCurrentAuthGuard()
    {
        if (Auth::guard('admin')->check()) {
            return 'admin';
        } else if (Auth::guard("buyer")->check()) {
            return 'buyer';
        } else {
            return 'vendor';
        }
    }
    function updateOrderStatusFromItems($orderId)
    {
        $items = OrderItem::where('order_id', $orderId)->get();
        if ($items->isEmpty()) return;

        // Weighted Priority Map
        $priorityMap = [
            'pending'    => 10,
            'confirmed'  => 20,
            'processing' => 30,
            'shipped'    => 40,
            'delivered'  => 50,
            'cancelled'  => 5,
            'returned'   => 200,
            'refunded'   => 210,
            'completed'  => 100,
        ];

        // 1. Exception Check: If ANY item is returned/refunded, order takes that status
        $exceptions = $items->filter(fn($i) => in_array($i->status, ['returned', 'refunded']));
        if ($exceptions->isNotEmpty()) {
            $status = $exceptions->sortByDesc(fn($i) => $priorityMap[$i->status])->first()->status;
        } 
        // 2. Terminal State Check: If ALL non-cancelled items are delivered/completed
        elseif ($items->every(fn($i) => in_array($i->status, ['delivered', 'completed', 'cancelled']))) {
            $nonCancelledItems = $items->filter(fn($i) => $i->status != 'cancelled');
            if ($nonCancelledItems->isEmpty()) {
                $status = 'cancelled';
            } else {
                // If mixed delivered/completed, take the most progressed (completed > delivered)
                $status = $nonCancelledItems->every(fn($i) => $i->status == 'completed') ? 'completed' : 'delivered';
            }
        }
        // 3. Progress Check: Highest priority among active items
        else {
            $activeItems = $items->filter(fn($i) => !in_array($i->status, ['cancelled', 'returned', 'refunded', 'delivered', 'completed']));
            if ($activeItems->isNotEmpty()) {
                $status = $activeItems->sortByDesc(fn($i) => $priorityMap[$i->status])->first()->status;
            } else {
                // Fallback for mixed delivered + active items
                $status = $items->filter(fn($i) => in_array($i->status, ['shipped', 'processing', 'confirmed', 'pending']))
                               ->sortByDesc(fn($i) => $priorityMap[$i->status])->first()->status ?? 'processing';
            }
        }

        $currentOrder = Order::find($orderId);
        if ($currentOrder && $currentOrder->status != $status) {
            $currentOrder->update(['status' => $status]);
        }
    }
}