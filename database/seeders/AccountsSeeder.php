<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Account;

class AccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            'Cash',
            'Bank',
            'Sales',
            'Expenses',
            'Equity',
            'Accounts Receivable',
            'Accounts Payable',
        ];

        foreach ($accounts as $name) {
            Account::firstOrCreate(['name' => $name], ['balance' => 0]);
        }
    }
}
