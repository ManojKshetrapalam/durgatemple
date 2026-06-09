@extends('layouts.app')

@section('title', 'My Donations History')

@section('content')
<div class="mb-lg" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-sm);">
    <div>
        <h1>My Donation History</h1>
        <p style="color: var(--text-secondary);">Thank you for supporting our temples' preservation and community services.</p>
    </div>
    <a href="{{ route('temples.index') }}" class="btn btn-primary">Make a Donation</a>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Receipt No.</th>
                <th>Temple</th>
                <th>Amount (INR)</th>
                <th>Payment Method</th>
                <th>Transaction ID</th>
                <th>Remarks</th>
                <th>Receipt</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $donation)
                <tr>
                    <td style="font-weight: 700; font-family: monospace;">{{ $donation->donation_number }}</td>
                    <td>
                        <a href="{{ route('temples.show', $donation->temple->id) }}" style="font-weight: 600; color: var(--color-accent);">
                            {{ $donation->temple->name }}
                        </a>
                    </td>
                    <td style="font-weight: 700; color: var(--color-accepted-text);">₹{{ number_format($donation->amount, 2) }}</td>
                    <td>{{ $donation->payment_method }}</td>
                    <td style="font-family: monospace; font-size: 0.85rem;">{{ $donation->transaction_id ?? '-' }}</td>
                    <td style="font-size: 0.9rem; color: var(--text-secondary);">{{ $donation->remarks ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.donations.show', $donation->id) }}" class="btn btn-outline" style="min-block-size: unset; padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                            View Receipt
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="color: var(--text-secondary); padding: var(--space-xl);">
                        You have not made any donations yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
