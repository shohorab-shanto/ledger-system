<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AccountController;

Route::redirect('/', '/ledger');

// Ledger routes
Route::get('/ledger', [LedgerController::class, 'index'])->name('ledger.index');
Route::get('/ledger/{account}/transactions/create', [LedgerController::class, 'create'])->name('ledger.transactions.create');
Route::post('/ledger/{account}/transactions', [LedgerController::class, 'store'])->name('ledger.transactions.store');
Route::get('/ledger/report/{account}', [LedgerController::class, 'report'])->name('ledger.report');

// Transaction CRUD routes
Route::resource('transactions', TransactionController::class);

// Account CRUD routes
Route::resource('accounts', AccountController::class);
