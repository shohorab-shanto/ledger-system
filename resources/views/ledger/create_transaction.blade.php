@php($layout = 'layouts.app')
@extends($layout)

@section('content')
    <div class="card">
        <h2 style="margin:0;">Add Transaction - {{ $account->name }}</h2>
        <div style="height:12px;"></div>
        <form method="POST" action="{{ route('ledger.transactions.store', $account) }}">
            @csrf
            <div style="margin-bottom:12px;">
                <label for="type">Type</label><br>
                <select name="type" id="type" required>
                    <option value="debit" {{ old('type')==='debit' ? 'selected' : '' }}>Debit</option>
                    <option value="credit" {{ old('type')==='credit' ? 'selected' : '' }}>Credit</option>
                </select>
                @error('type')<div style="color:#ef4444;">{{ $message }}</div>@enderror
            </div>
            <div style="margin-bottom:12px;">
                <label for="amount">Amount</label><br>
                <input type="number" step="0.01" name="amount" id="amount" value="{{ old('amount') }}" required />
                @error('amount')<div style="color:#ef4444;">{{ $message }}</div>@enderror
            </div>
            <div style="margin-bottom:12px;">
                <label for="note">Note (optional)</label><br>
                <input type="text" name="note" id="note" value="{{ old('note') }}" />
                @error('note')<div style="color:#ef4444;">{{ $message }}</div>@enderror
            </div>
            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn">Save</button>
                <a href="{{ route('ledger.index') }}" class="btn">Cancel</a>
            </div>
        </form>
    </div>
@endsection