<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Services\LedgerService;

class LedgerController extends Controller
{
    public function index()
    {
        $accounts = Account::query()->orderBy('name')->get();

        return view('ledger.index', compact('accounts'));
    }

    public function create(Account $account)
    {
        return view('ledger.create_transaction', compact('account'));
    }

    public function store(Request $request, Account $account, LedgerService $ledger)
    {
        $data = $request->validate([
            'type' => 'required|in:debit,credit',
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:255',
        ]);

        $ledger->addTransaction($account->id, $data['type'], $data['amount'], $data['note'] ?? null);

        return redirect()->route('ledger.index')->with('status', 'Transaction recorded successfully.');
    }

    public function report(Request $request, Account $account)
    {
        $totalDebit = $account->transactions()->where('type', 'debit')->sum('amount');
        $totalCredit = $account->transactions()->where('type', 'credit')->sum('amount');
        $balance = $account->balance;

        $payload = [
            'account' => [
                'id' => $account->id,
                'name' => $account->name,
            ],
            'total_debit' => (float) $totalDebit,
            'total_credit' => (float) $totalCredit,
            'balance' => (float) $balance,
        ];

        if ($request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($payload);
        }

        return view('ledger.report', $payload);
    }
}
