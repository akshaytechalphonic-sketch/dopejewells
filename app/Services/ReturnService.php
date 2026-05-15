<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SubOrder;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ReturnRequest;
use App\Models\ReturnRequestItem;
use App\Models\ReturnStatusHistory;
use App\Models\RefundTransaction;
use App\Models\ReturnReason;
use App\Models\Customer;
use App\Models\Vendor;
use App\Models\Shipment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class ReturnService
{
    // Status Constants
    public const STATUS_REQUESTED = 'requested';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_PICKED = 'picked';
    public const STATUS_RECEIVED = 'received';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_REFUNDED = 'refunded';
    public const STATUS_REPLACEMENT_CREATED = 'replacement_created';

    /**
     * Create a return request for one or more order items.
     */
    public function createReturnRequest(array $data)
    {
        return DB::transaction(function () use ($data) {
            $orderId = $data['order_id'];
            $customerId = $data['customer_id'];
            $items = $data['items']; // Array of ['order_item_id' => X, 'quantity' => Y, 'reason_id' => Z, 'type' => 'return'|'replacement', 'description' => '...']

            foreach ($items as $itemData) {
                $eligibility = $this->validateReturnEligibility($itemData['order_item_id']);
                if (!$eligibility['eligible']) {
                    throw new Exception("Item #{$itemData['order_item_id']} is not eligible for return: " . $eligibility['message']);
                }

                // Check for duplicate requests
                $exists = ReturnRequest::where('order_item_id', $itemData['order_item_id'])
                    ->whereNotIn('status', [self::STATUS_REJECTED])
                    ->exists();
                if ($exists) {
                    throw new Exception("A return request already exists for item #{$itemData['order_item_id']}.");
                }
            }

            $firstItem = $items[0];
            $orderItem = OrderItem::with('variant.product')->find($firstItem['order_item_id']);

            $returnRequest = ReturnRequest::create([
                'order_id' => $orderId,
                'order_item_id' => $firstItem['order_item_id'],
                'customer_id' => $customerId,
                'vendor_id' => $orderItem->variant->product->vendor_id,
                'type' => $firstItem['type'],
                'reason_id' => $firstItem['reason_id'],
                'description' => $firstItem['description'] ?? null,
                'status' => self::STATUS_REQUESTED,
                'refund_amount' => 0,
                'pickup_required' => $data['pickup_required'] ?? true,
            ]);

            foreach ($items as $itemData) {
                $oItem = OrderItem::find($itemData['order_item_id']);
                $variant = $oItem->variant;

                ReturnRequestItem::create([
                    'return_request_id' => $returnRequest->id,
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'quantity' => $itemData['quantity'],
                ]);
            }


            $this->logStatusHistory($returnRequest->id, self::STATUS_REQUESTED, 'system', 'Return request created.');

            return $returnRequest;
        });
    }

    /**
     * Validate if an order item is eligible for return.
     */
    public function validateReturnEligibility($orderItemId)
    {
        $orderItem = OrderItem::with(['order', 'variant.product'])->find($orderItemId);

        if (!$orderItem) {
            return ['eligible' => false, 'message' => 'Order item not found.'];
        }

        $order = $orderItem->order;
        $product = $orderItem->variant->product;

        // 1. Check if order is delivered
        $shipment = OrderItem::where('order_id', $order->id)->where('status', 'delivered')->first();
       
       
        if (!$shipment || !$shipment->status=='delivered') {
           
            return ['eligible' => false, 'message' => 'Product has not been delivered yet.'];
        }
       

        // 2. Check if product is returnable
        if (!$product->is_returnable) {
            return ['eligible' => false, 'message' => 'This product is non-returnable.'];
        }
       
        // 3. Check return window
        $deliveredAt = Carbon::parse($shipment->delivered_at);
        $returnWindowDays = $product->return_window_days ?? 0;
        $expiryDate = $deliveredAt->addDays($returnWindowDays);

        if (Carbon::now()->gt($expiryDate)) {
            return ['eligible' => false, 'message' => "The return window of {$returnWindowDays} days has expired."];
        }

        return ['eligible' => true, 'message' => 'Eligible for return.'];
    }

    /**
     * Approve a return request.
     */
    public function approveReturn($returnId, $approvedBy = 'admin')
    {
        return DB::transaction(function () use ($returnId, $approvedBy) {
            $returnRequest = ReturnRequest::findOrFail($returnId);
            $returnRequest->update(['status' => self::STATUS_APPROVED]);

            // Sync OrderItem status
            $orderItem = OrderItem::find($returnRequest->order_item_id);
            if ($orderItem) {
                $orderItem->update(['status' => 'returned']);
            }

            $this->logStatusHistory($returnId, self::STATUS_APPROVED, $approvedBy, 'Return request approved.');

            // Initiate shipment if pickup is required
            if ($returnRequest->pickup_required) {
                $this->initiateReturnShipment($returnRequest);
            }

            // Trigger status propagation
            if ($orderItem) {
                app(\App\Services\OrderServices::class)->updateOrderStatusFromItems($orderItem->order_id);
            }

            return $returnRequest;
        });
    }

    /**
     * Create a return shipment record for reverse logistics.
     */
    public function initiateReturnShipment(ReturnRequest $returnRequest)
    {
        return \App\Models\ReturnShipment::create([
            'return_request_id' => $returnRequest->id,
            'logistic_type' => 'manual',
            'courier_name' => 'Pending Assignment',
            'tracking_number' => 'RP-' . strtoupper(uniqid()),
            'status' => 'pending_pickup',
        ]);
    }

    /**
     * Reject a return request.
     */
    public function rejectReturn($returnId, $reason, $rejectedBy = 'admin')
    {
        return DB::transaction(function () use ($returnId, $reason, $rejectedBy) {
            $returnRequest = ReturnRequest::findOrFail($returnId);
            $returnRequest->update(['status' => self::STATUS_REJECTED]);

            // If it was already approved/received, revert item status
            $orderItem = OrderItem::find($returnRequest->order_item_id);
            if ($orderItem && in_array($orderItem->status, ['returned', 'refunded'])) {
                $orderItem->update(['status' => 'delivered']);
                app(\App\Services\OrderServices::class)->updateOrderStatusFromItems($orderItem->order_id);
            }

            $this->logStatusHistory($returnId, self::STATUS_REJECTED, $rejectedBy, $reason);

            return $returnRequest;
        });
    }

    /**
     * Mark return as received.
     */
    public function processReturnReceived($returnId, $updatedBy = 'system')
    {
        $returnRequest = ReturnRequest::findOrFail($returnId);
        $returnRequest->update(['status' => self::STATUS_RECEIVED]);

        $this->logStatusHistory($returnId, self::STATUS_RECEIVED, $updatedBy, 'Return item received at warehouse.');

        return $returnRequest;
    }

    /**
     * Handle Quality Check result.
     */
    public function processQC($returnId, $isPassed, $remarks = null, $updatedBy = 'admin')
    {
        $returnRequest = ReturnRequest::findOrFail($returnId);

        if ($isPassed) {
            $this->logStatusHistory($returnId, 'qc_passed', $updatedBy, 'Quality Check passed. ' . $remarks);

            if ($returnRequest->type === 'return') {
                return $this->processRefund($returnRequest);
            } else {
                return $this->createReplacementOrder($returnRequest);
            }
        } else {
            return $this->rejectReturn($returnId, 'Quality Check failed: ' . $remarks, $updatedBy);
        }
    }

    /**
     * Process refund for a return request.
     */
    public function processRefund(ReturnRequest $returnRequest)
    {
        return DB::transaction(function () use ($returnRequest) {
            $refundAmount = 0;
            foreach ($returnRequest->items as $item) {
                $oItem = OrderItem::where('order_id', $returnRequest->order_id)
                    ->where('variant_id', $item->variant_id)
                    ->first();
                $refundAmount += ($oItem->unit_price ?? 0) * $item->quantity;
            }

            $returnRequest->update([
                'status' => self::STATUS_REFUNDED,
                'refund_amount' => $refundAmount
            ]);

            // Update OrderItem status to refunded
            $mainItem = OrderItem::find($returnRequest->order_item_id);
            if ($mainItem) {
                $mainItem->update(['status' => 'refunded']);
            }

            RefundTransaction::create([
                'return_request_id' => $returnRequest->id,
                'customer_id' => $returnRequest->customer_id,
                'amount' => $refundAmount,
                'mode' => $returnRequest->refund_mode ?? 'original',
                'status' => 'processed',
                'payment_reference' => 'REF-' . strtoupper(uniqid()),
            ]);

            $this->logStatusHistory($returnRequest->id, self::STATUS_REFUNDED, 'system', "Refund of amount {$refundAmount} processed.");

            // Trigger propagation
            if ($mainItem) {
                app(\App\Services\OrderServices::class)->updateOrderStatusFromItems($mainItem->order_id);
            }

            return $returnRequest;
        });
    }

    /**
     * Create a replacement order.
     */
    public function createReplacementOrder(ReturnRequest $returnRequest)
    {
        return DB::transaction(function () use ($returnRequest) {
            $originalOrder = $returnRequest->order;

            $newOrder = Order::create([
                'customer_id' => $originalOrder->customer_id,
                'shipping_address_id' => $originalOrder->shipping_address_id,
                'status' => 'processing',
                'total_amount' => 0,
                'discount_amount' => 0,
                'order_number' => 'REPL-' . strtoupper(uniqid()),
            ]);

            foreach ($returnRequest->items as $item) {
                OrderItem::create([
                    'order_id' => $newOrder->id,
                    'sub_order_id' => null,
                    'variant_id' => $item->variant_id,
                    'quantity' => $item->quantity,
                    'unit_price' => 0,
                    'tax_amount' => 0,
                    'shipping_amount' => 0,
                ]);
            }

            $returnRequest->update(['status' => self::STATUS_REPLACEMENT_CREATED]);

            $this->logStatusHistory($returnRequest->id, self::STATUS_REPLACEMENT_CREATED, 'system', "Replacement order #{$newOrder->id} created.");

            return $returnRequest;
        });
    }

    /**
     * Get the status timeline for a return request.
     */
    public function getReturnStatusTimeline($returnId)
    {
        return ReturnStatusHistory::where('return_request_id', $returnId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($history) {
                return [
                    'status' => $history->status,
                    'updated_by' => $history->updated_by,
                    'remarks' => $history->remarks,
                    'timestamp' => $history->created_at->toDateTimeString(),
                ];
            });
    }

    /**
     * Helper to log status history.
     */
    private function logStatusHistory($returnId, $status, $updatedBy, $remarks = null)
    {
        ReturnStatusHistory::create([
            'return_request_id' => $returnId,
            'status' => $status,
            'updated_by' => $updatedBy,
            'remarks' => $remarks,
        ]);
    }
}
