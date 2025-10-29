<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Services\LedgerService;

class TransactionObserver
{
    public function created(Transaction $transaction): void
    {
        app(LedgerService::class)->applyTransaction($transaction);
    }

    public function updated(Transaction $transaction): void
    {
        $ledger = app(LedgerService::class);

        // If amount, type, or account changed, revert old values and apply new ones
        if ($transaction->isDirty(['amount', 'type', 'account_id'])) {
            // Build a synthetic Transaction representing the original state
            $original = new Transaction([
                'id' => $transaction->id,
                'account_id' => $transaction->getOriginal('account_id'),
                'type' => $transaction->getOriginal('type'),
                'amount' => $transaction->getOriginal('amount'),
            ]);

            // Revert the old transaction's effect, then apply the new one
            $ledger->revertTransaction($original);
            $ledger->applyTransaction($transaction);
        }
    }

    public function deleted(Transaction $transaction): void
    {
        app(LedgerService::class)->revertTransaction($transaction);
    }
}