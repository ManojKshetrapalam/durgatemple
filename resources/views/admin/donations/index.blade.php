@extends('layouts.admin')

@section('content')
<div class="mb-lg">
    <h1>Donations Ledger</h1>
    <p style="color: var(--text-secondary);">Track all devotional offerings, print receipts, and monitor financial transactions.</p>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Receipt No.</th>
                <th>Devotee Name</th>
                <th>Temple Shrine</th>
                <th>Amount (INR)</th>
                <th>Payment Method</th>
                <th>Date & Time</th>
                <th>Transaction ID</th>
                <th>Receipt</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $donation)
                <tr>
                    <td style="font-weight: 700; font-family: monospace;">{{ $donation->donation_number }}</td>
                    <td>
                        @if($donation->devotee)
                            <strong>{{ $donation->devotee->name }}</strong><br>
                            <span style="font-size: 0.8rem; color: var(--text-muted);">{{ $donation->devotee->email }}</span>
                        @else
                            <span style="color: var(--text-muted); font-style: italic;">Anonymous / Deleted Devotee</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge" style="background-color: var(--color-accent-light); color: var(--color-accent);">
                            {{ $donation->temple->name }}
                        </span>
                    </td>
                    <td style="font-weight: 700; color: var(--color-accepted-text);">₹{{ number_format($donation->amount, 2) }}</td>
                    <td>{{ $donation->payment_method }}</td>
                    <td>{{ $donation->created_at->format('d M, Y h:i A') }}</td>
                    <td style="font-family: monospace; font-size: 0.85rem;">{{ $donation->transaction_id ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.donations.show', $donation->id) }}" class="btn btn-outline" style="min-block-size: unset; padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                            View Receipt
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="color: var(--text-secondary); padding: var(--space-xl);">
                        No donations recorded yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
