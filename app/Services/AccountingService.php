<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SubOrder;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;
use Exception;

class AccountingService
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Record accounting entries for a paid order
     */
    public function recordOrderPayment(Order $order): void
    {
        DB::transaction(function () use ($order) {
            foreach ($order->subOrders as $subOrder) {
                $this->processSubOrderAccounting($subOrder);
            }
        });
    }

    /**
     * Calculate commission and credit vendor wallet (Escrow)
     */
    public function processSubOrderAccounting(SubOrder $subOrder): void
    {
        $vendor = $subOrder->vendor;
        $wallet = $this->walletService->getWallet($vendor);

        $commissionRate = (float) get_setting('global_commission_percentage', 10);

        // Commission calculation: (Total - Shipping) * Rate%
        // (Assuming vendor is responsible for shipping costs and gets the tax)
        $taxableAmount = $subOrder->total - ($subOrder->shipping_cost ?? 0);
        $commissionAmount = ($taxableAmount * $commissionRate) / 100;

        $vendorEarnings = $subOrder->total - $commissionAmount;

        // Credit to Vendor Wallet (Pending/Escrow)
        $this->walletService->credit(
            $wallet,
            $vendorEarnings,
            "Earnings for Order #{$subOrder->order_number} (Escrow)",
            $subOrder,
            true // Mark as pending
        );

        // Optional: Create a separate ledger for Platform Commission Income
    }

    /**
     * Settle funds for a delivered sub-order
     */
    public function settleSubOrderFunds(SubOrder $subOrder): void
    {
        if ($subOrder->status !== 'delivered') {
            return;
        }

        $transaction = \App\Models\WalletTransaction::where('reference_type', SubOrder::class)
            ->where('reference_id', $subOrder->id)
            ->where('status', 'pending')
            ->first();

        if ($transaction) {
            $this->walletService->releaseFunds($transaction);
        }
    }
}
