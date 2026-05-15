<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Exception;

class WalletService
{
    /**
     * Get or create wallet for a holder
     */
    public function getWallet(Model $holder): Wallet
    {
        return Wallet::firstOrCreate([
            'holder_type' => get_class($holder),
            'holder_id' => $holder->id
        ], [
            'balance' => 0,
            'pending_balance' => 0,
            'currency' => 'INR',
            'status' => 'active'
        ]);
    }

    /**
     * Credit funds to wallet (Instant or Pending)
     */
    public function credit(Wallet $wallet, float $amount, string $description, ?Model $reference = null, bool $pending = false): WalletTransaction
    {
        return DB::transaction(function () use ($wallet, $amount, $description, $reference, $pending) {
            $wallet->refresh();
            
            $balanceBefore = $wallet->balance;
            
            if ($pending) {
                $wallet->pending_balance += $amount;
            } else {
                $wallet->balance += $amount;
            }
            
            $wallet->save();

            return WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'credit',
                'status' => $pending ? 'pending' : 'completed',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $wallet->balance,
                'reference_type' => $reference ? get_class($reference) : null,
                'reference_id' => $reference ? $reference->id : null,
                'description' => $description,
            ]);
        });
    }

    /**
     * Debit funds from wallet
     */
    public function debit(Wallet $wallet, float $amount, string $description, ?Model $reference = null): WalletTransaction
    {
        return DB::transaction(function () use ($wallet, $amount, $description, $reference) {
            $wallet->refresh();
            
            if ($wallet->balance < $amount) {
                throw new Exception("Insufficient wallet balance.");
            }

            $balanceBefore = $wallet->balance;
            $wallet->balance -= $amount;
            $wallet->save();

            return WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'debit',
                'status' => 'completed',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $wallet->balance,
                'reference_type' => $reference ? get_class($reference) : null,
                'reference_id' => $reference ? $reference->id : null,
                'description' => $description,
            ]);
        });
    }

    /**
     * Move funds from pending to available
     */
    public function releaseFunds(WalletTransaction $transaction): void
    {
        if ($transaction->type !== 'credit' || $transaction->status !== 'pending') {
            return;
        }

        DB::transaction(function () use ($transaction) {
            $wallet = $transaction->wallet;
            $wallet->refresh();

            if ($wallet->pending_balance >= $transaction->amount) {
                $wallet->pending_balance -= $transaction->amount;
                $wallet->balance += $transaction->amount;
                $wallet->save();

                $transaction->update(['status' => 'completed', 'balance_after' => $wallet->balance]);
            }
        });
    }
}
