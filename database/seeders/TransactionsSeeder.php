<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account;
use App\Models\Transaction;

class TransactionsSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure accounts exist
        if (Account::count() === 0) {
            $this->call(AccountsSeeder::class);
        }

        $faker = \Faker\Factory::create();

        // Create a mix of debit/credit transactions across accounts
        Account::all()->each(function (Account $account) use ($faker) {
            $transactionsCount = $faker->numberBetween(8, 15);

            for ($i = 0; $i < $transactionsCount; $i++) {
                $type = $faker->randomElement(['debit', 'credit']);
                $amount = $faker->randomFloat(2, 10, 500);
                $note = $faker->optional()->sentence(4);

                // Using Eloquent create so TransactionObserver updates balances
                Transaction::create([
                    'account_id' => $account->id,
                    'type' => $type,
                    'amount' => $amount,
                    'note' => $note,
                ]);
            }
        });
    }
}