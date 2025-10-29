<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LedgerService
{
    /**
     * Apply a transaction's effect to its account balance.
     */
    public function applyTransaction(Transaction $transaction): void
    {
        if (! in_array($transaction->type, ['debit', 'credit'])) {
            throw new InvalidArgumentException('Transaction type must be debit or credit.');
        }

        DB::transaction(function () use ($transaction) {
            $account = Account::lockForUpdate()->findOrFail($transaction->account_id);

            if ($transaction->type === 'debit') {
                $account->balance = bcadd((string) $account->balance, (string) $transaction->amount, 2);
            } else {
                $account->balance = bcsub((string) $account->balance, (string) $transaction->amount, 2);
            }

            $account->save();
        });
    }

    /**
     * Revert a transaction's effect from its account balance.
     */
    public function revertTransaction(Transaction $transaction): void
    {
        if (! in_array($transaction->type, ['debit', 'credit'])) {
            throw new InvalidArgumentException('Transaction type must be debit or credit.');
        }

        DB::transaction(function () use ($transaction) {
            $account = Account::lockForUpdate()->findOrFail($transaction->account_id);

            if ($transaction->type === 'debit') {
                // Revert debit: subtract amount
                $account->balance = bcsub((string) $account->balance, (string) $transaction->amount, 2);
            } else {
                // Revert credit: add amount back
                $account->balance = bcadd((string) $account->balance, (string) $transaction->amount, 2);
            }

            $account->save();
        });
    }

    /**
     * Update the account balance based on a created transaction.
     * @deprecated Use applyTransaction instead
     */
    public function updateBalance(Transaction $transaction): void
    {
        $this->applyTransaction($transaction);
    }

    /**
     * Convenience method: add a transaction (balance updated via observer).
     */
    public function addTransaction(int $accountId, string $type, float|string $amount, ?string $note = null): Transaction
    {
        $transaction = Transaction::create([
            'account_id' => $accountId,
            'type' => $type,
            'amount' => $amount,
            'note' => $note,
        ]);

        return $transaction;
    }

    /**
     * Update an existing transaction.
     */
    public function updateTransaction(Transaction $transaction, array $data): Transaction
    {
        $transaction->update($data);
        return $transaction;
    }

    /**
     * Delete a transaction.
     */
    public function deleteTransaction(Transaction $transaction): bool
    {
        return $transaction->delete();
    }
}