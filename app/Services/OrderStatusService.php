<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SubOrder;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderStatusService
{
    // Status priority (lower = earlier stage)
    protected array $statusOrder = [
        'pending' => 0,
        'confirmed' => 1,
        'processing' => 2,
        'shipped' => 3,
        'delivered' => 4,
        'completed' => 5,
        'cancelled' => 99,   // terminal
        'returned' => 99,
        'refunded' => 99,
    ];

    protected array $allowedTransitions = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['processing', 'cancelled'],
        'processing' => ['shipped', 'cancelled'],
        'shipped' => ['delivered', 'returned'],
        'delivered' => ['completed', 'returned', 'refunded'],
        'completed' => ['returned', 'refunded'],
        // terminals can't go back
    ];



    public function updateOrderItemStatus(OrderItem $item, string $newStatus, string $notes = ''): void
    {
        $oldStatus = $item->status ?? 'pending';

        if (!$this->isValidTransition($oldStatus, $newStatus)) {
            throw new \InvalidArgumentException("Invalid transition");
        }

        DB::transaction(function () use ($item, $newStatus, $oldStatus, $notes) {
            $item->update(['status' => $newStatus]);
            $this->logHistory($item, $oldStatus, $newStatus, $notes);

            // Then update master
            $this->updateMasterOrderStatus($item->order);
        });

        event(new \App\Events\OrderItemStatusUpdated($item));
    }



    public function updateMasterOrderStatus(Order $order): void
    {
        $items = $order->items;

        if ($items->isEmpty())
            return;

        $statuses = $items->pluck('status');

        // Special case: All cancelled/returned/refunded → master takes that
        if ($statuses->every(fn($s) => in_array($s, ['cancelled', 'returned', 'refunded']))) {
            $newStatus = $statuses->first(); // or most common
            $order->update(['status' => $newStatus]);
            return;
        }

        // Normal flow: bottleneck approach (slowest item determines master)
        $activeStatuses = $statuses->reject(fn($s) => in_array($s, ['cancelled', 'returned', 'refunded']));

        if ($activeStatuses->isEmpty()) {
            $order->update(['status' => 'processing']); // fallback
            return;
        }

        $minWeight = $activeStatuses->min(fn($s) => $this->statusOrder[$s] ?? 0);
        $newStatus = array_search($minWeight, $this->statusOrder);

        if ($newStatus && $newStatus !== $order->status) {
            $order->update(['status' => $newStatus]);
            $this->logHistory($order, $order->getOriginal('status'), $newStatus, 'Aggregated from items');
        }
    }

    private function isValidTransition(string $old, string $new): bool
    {
        return isset($this->allowedTransitions[$old])
            && in_array($new, $this->allowedTransitions[$old]);
    }

    private function logHistory($model, string $from, string $to, string $notes): void
    {
        $model->statusHistories()->create([
            'from_status' => $from,
            'to_status' => $to,
            'changed_by' => auth()->id(),
            'notes' => $notes,
        ]);
    }
}