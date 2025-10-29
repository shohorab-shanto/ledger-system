@php($layout = 'layouts.app')
@extends($layout)

@section('content')
    <div class="card">
        <div style="display:flex; align-items:center; justify-content:space-between;">
            <h2 style="margin:0;">Accounts</h2>
            <a class="btn" href="{{ route('ledger.index') }}">Refresh</a>
        </div>
        <div style="height:12px;"></div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Balance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $account)
                    <tr>
                        <td>{{ $account->name }}</td>
                        <td>{{ number_format((float)$account->balance, 2) }}</td>
                        <td>
                            <a class="btn" href="{{ route('ledger.transactions.create', $account) }}">Add Transaction</a>
                            <a class="btn" href="{{ route('ledger.report', $account) }}">View Report</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No accounts found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection