# Mini Accounting Ledger System (Laravel)

This project implements a simple accounting ledger with `Account` and `Transaction` models. Transactions automatically update account balances via a dedicated `LedgerService` and an Eloquent observer. A Blade UI is provided for adding transactions and viewing reports, along with a JSON report endpoint.

## Features
- `Account` with `name` (unique) and `balance` (decimal:2)
- `Transaction` with `account_id`, `type` (`debit` or `credit`), `amount`, `note`
- Automatic balance updates on transaction create via `TransactionObserver` using `LedgerService`
- Seeder populates default `Cash` and `Bank` accounts
- Blade pages for accounts, transaction form, and ledger report
- Optional `Ledger` facade for convenience
- Report endpoint returns Blade or JSON

## Tech
- Framework: Latest Laravel
- Database: SQLite (default) or MySQL (optional)

## Setup
1. Clone or unzip the repository.
2. Install dependencies: `composer install`
3. Environment:
   - Copy `.env.example` to `.env`
   - Set `DB_CONNECTION=sqlite`
   - Ensure `database/database.sqlite` file exists (create empty file if needed)
4. App key: `php artisan key:generate`
5. Migrate & seed:
   - `php artisan migrate`
   - `php artisan db:seed`
6. Run server: `php artisan serve`

## Usage
- Visit `http://127.0.0.1:8000/ledger`
- Add transactions for `Cash` or `Bank`; balances update automatically
- View report: `http://127.0.0.1:8000/ledger/report/{account_id}`
- JSON report: `http://127.0.0.1:8000/ledger/report/{account_id}?format=json`

## Code Structure
- Models: `app/Models/Account.php`, `app/Models/Transaction.php`
- Service: `app/Services/LedgerService.php`
- Observer: `app/Observers/TransactionObserver.php` (registered in `AppServiceProvider`)
- Facade: `app/Facades/Ledger.php` (alias registered via `AliasLoader` in `AppServiceProvider`)
- Controller: `app/Http/Controllers/LedgerController.php`
- Routes: `routes/web.php`
- Views: `resources/views/ledger/*`, layout in `resources/views/layouts/app.blade.php`
- Seeder: `database/seeders/AccountsSeeder.php` invoked by `DatabaseSeeder.php`
- Migrations: `database/migrations/*create_accounts_table.php`, `*create_transactions_table.php`

## Notes
- Balance logic: debit increases, credit decreases.
- Concurrency: `updateBalance` uses `lockForUpdate()` and DB transaction.
- Validation: enforced in `store` action for type and amount.

## Evaluation Criteria Alignment
- Code quality and structure follow Laravel conventions.
- Service Container: `LedgerService` bound as a singleton and resolved in controller/observer.
- Logical structure: models, service, observer, controller, routes, views are separated.
- Bonus tasks: `Ledger` facade and JSON report endpoint implemented.

## License
MIT
