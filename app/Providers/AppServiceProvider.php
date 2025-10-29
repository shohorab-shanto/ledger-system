<?php

namespace App\Providers;

use App\Models\Transaction;
use App\Observers\TransactionObserver;
use App\Services\LedgerService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Foundation\AliasLoader;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LedgerService::class, function () {
            return new LedgerService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Transaction::observe(TransactionObserver::class);

        // Register facade alias for Ledger when aliases array is not used in config
        AliasLoader::getInstance()->alias('Ledger', \App\Facades\Ledger::class);
    }
}
