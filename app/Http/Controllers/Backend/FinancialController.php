<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\PayoutRequest;
use App\Services\WalletService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinancialController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Vendor Wallet & Transaction History
     */
    public function vendorWallet()
    {
        $vendor = Auth::guard('seller')->user();
        $wallet = $this->walletService->getWallet($vendor);
        
        $transactions = $wallet->transactions()
            ->latest()
            ->paginate(15);
            
        $payoutRequests = $vendor->payoutRequests()->latest()->take(5)->get();
        
        return view('backend.vendor.financial.wallet', compact('vendor', 'wallet', 'transactions', 'payoutRequests'));
    }

    /**
     * Vendor Payout Request
     */
    public function requestPayout(Request $request)
    {
        $vendor = Auth::guard('seller')->user();
        $wallet = $this->walletService->getWallet($vendor);
        
        $request->validate([
            'amount' => 'required|numeric|min:100|max:' . $wallet->balance,
        ]);

        DB::transaction(function () use ($vendor, $request) {
            PayoutRequest::create([
                'vendor_id' => $vendor->id,
                'amount' => $request->amount,
                'status' => 'pending',
                'bank_details' => $vendor->bankAccount ? $vendor->bankAccount->toArray() : []
            ]);
        });

        return redirect()->back()->with('success', 'Payout request submitted successfully.');
    }

    /**
     * Admin Financial Overview
     */
    public function adminAccounting()
    {
        $totalEscrow = Wallet::sum('pending_balance');
        $totalPayoutsPending = PayoutRequest::where('status', 'pending')->sum('amount');
        
        $recentTransactions = WalletTransaction::with('wallet.holder')
            ->latest()
            ->paginate(20);
            
        $pendingPayouts = PayoutRequest::with('vendor')
            ->where('status', 'pending')
            ->get();
            
        return view('backend.admin.financial.index', compact('totalEscrow', 'totalPayoutsPending', 'recentTransactions', 'pendingPayouts'));
    }

    /**
     * Admin Process Payout
     */
    public function processPayout(Request $request, $id)
    {
        $payout = PayoutRequest::findOrFail($id);
        $vendor = $payout->vendor;
        $wallet = $this->walletService->getWallet($vendor);

        $request->validate([
            'status' => 'required|in:paid,rejected',
            'admin_note' => 'nullable|string',
            'transaction_number' => 'required_if:status,paid'
        ]);

        DB::transaction(function () use ($payout, $wallet, $request) {
            if ($request->status === 'paid') {
                // Debit from wallet balance
                $this->walletService->debit(
                    $wallet, 
                    $payout->amount, 
                    "Payout processed - Ref: {$request->transaction_number}",
                    $payout
                );
            }

            $payout->update([
                'status' => $request->status,
                'admin_note' => $request->admin_note,
                'transaction_number' => $request->transaction_number,
                'processed_at' => now()
            ]);
        });

        return redirect()->back()->with('success', 'Payout status updated.');
    }
}
