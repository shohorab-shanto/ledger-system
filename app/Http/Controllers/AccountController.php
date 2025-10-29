<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AccountController extends Controller
{
    /**
     * Display a listing of the accounts.
     */
    public function index()
    {
        $accounts = Account::withCount('transactions')->get();
        return view('account.index', compact('accounts'));
    }

    /**
     * Show the form for creating a new account.
     */
    public function create()
    {
        return view('account.create');
    }

    /**
     * Store a newly created account in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:accounts',
            'balance' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->route('accounts.create')
                ->withErrors($validator)
                ->withInput();
        }

        Account::create([
            'name' => $request->name,
            'balance' => $request->balance,
        ]);

        return redirect()->route('accounts.index')
            ->with('success', 'Account created successfully.');
    }

    /**
     * Show the form for editing the specified account.
     */
    public function edit(Account $account)
    {
        return view('account.edit', compact('account'));
    }

    /**
     * Update the specified account in storage.
     */
    public function update(Request $request, Account $account)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:accounts,name,' . $account->id,
        ]);

        if ($validator->fails()) {
            return redirect()->route('accounts.edit', $account->id)
                ->withErrors($validator)
                ->withInput();
        }

        $account->update([
            'name' => $request->name,
        ]);

        return redirect()->route('accounts.index')
            ->with('success', 'Account updated successfully.');
    }

    /**
     * Remove the specified account from storage.
     */
    public function destroy(Account $account)
    {
        // Check if account has transactions
        if ($account->transactions()->exists()) {
            return redirect()->route('accounts.index')
                ->with('error', 'Cannot delete account with transactions.');
        }

        $account->delete();

        return redirect()->route('accounts.index')
            ->with('success', 'Account deleted successfully.');
    }
}