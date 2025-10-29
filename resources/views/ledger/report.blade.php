@php($layout = 'layouts.app')
@extends($layout)

@section('content')
    <div class="card">
        <h2 style="margin:0;">Report - {{ $account['name'] ?? '' }}</h2>
        <div style="height:12px;"></div>
        <table>
            <tbody>
                <tr>
                    <th>Total Debit</th>
                    <td>{{ number_format((float)$total_debit, 2) }}</td>
                </tr>
                <tr>
                    <th>Total Credit</th>
                    <td>{{ number_format((float)$total_credit, 2) }}</td>
                </tr>
                <tr>
                    <th>Current Balance</th>
                    <td>{{ number_format((float)$balance, 2) }}</td>
                </tr>
            </tbody>
        </table>
        <div style="margin-top:12px;">
            <a class="btn" href="{{ route('ledger.index') }}">Back to Ledger</a>
            <a class="btn" href="{{ route('ledger.report', $account['id']) }}?format=json" target="_blank">View JSON</a>
        </div>
    </div>
@endsection