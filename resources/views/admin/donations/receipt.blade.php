@extends('layouts.app')

@section('title', 'Donation Receipt #' . $donation->donation_number)

@section('content')
<div style="max-width: 650px; margin-inline: auto;">
    
    <!-- Action buttons (Hidden during printing) -->
    <div class="no-print" style="display: flex; justify-content: space-between; margin-bottom: var(--space-md);">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">&larr; Back to Ledger</a>
        @else
            <a href="{{ route('devotee.donations.index') }}" class="btn btn-secondary">&larr; Back to History</a>
        @endif
        <button onclick="window.print();" class="btn btn-primary">🖨️ Print Receipt</button>
    </div>

    <!-- Official Receipt Layout -->
    <div class="card receipt-container" style="background-color: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: var(--space-xl); box-shadow: var(--shadow-md);">
        <div class="receipt-header" style="text-align: center; border-bottom: 2px solid var(--border-color); padding-bottom: var(--space-md); margin-bottom: var(--space-lg);">
            <h1 style="margin: 0; font-size: 1.75rem; color: var(--color-accent); font-family: var(--font-title);">SACRED TEMPLE ADMINISTRATION</h1>
            <p style="color: var(--text-secondary); font-size: 0.85rem; margin-top: var(--space-xs);">Central Temple Complex, India | Support & Preservation</p>
            <h2 style="margin-top: var(--space-md); font-size: 1.25rem; font-weight: 800; letter-spacing: 0.05em; text-transform: uppercase;">Official Donation Receipt</h2>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-md); margin-bottom: var(--space-lg); font-size: 0.95rem;">
            <div>
                <span style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; font-weight: 600;">Receipt Number</span><br>
                <strong style="font-family: monospace; font-size: 1.1rem; color: var(--text-primary);">{{ $donation->donation_number }}</strong>
            </div>
            <div style="text-align: right;">
                <span style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; font-weight: 600;">Date of Contribution</span><br>
                <strong style="color: var(--text-primary);">{{ $donation->created_at->format('d F, Y h:i A') }}</strong>
            </div>
        </div>

        <div style="border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); padding-block: var(--space-md); margin-bottom: var(--space-lg); font-size: 0.95rem; display: flex; flex-direction: column; gap: var(--space-sm);">
            <div>
                <span style="color: var(--text-muted); font-size: 0.85rem;">Donor Name:</span>
                <strong style="float: right; color: var(--text-primary);">{{ $donation->devotee ? $donation->devotee->name : 'Anonymous Devotee' }}</strong>
            </div>
            @if($donation->devotee)
                <div>
                    <span style="color: var(--text-muted); font-size: 0.85rem;">Mobile Number:</span>
                    <span style="float: right; color: var(--text-primary);">{{ $donation->devotee->mobile }}</span>
                </div>
                <div>
                    <span style="color: var(--text-muted); font-size: 0.85rem;">Email Address:</span>
                    <span style="float: right; color: var(--text-primary);">{{ $donation->devotee->email }}</span>
                </div>
            @endif
            <div>
                <span style="color: var(--text-muted); font-size: 0.85rem;">Donated Sanctuary:</span>
                <strong style="float: right; color: var(--color-accent);">{{ $donation->temple->name }}</strong>
            </div>
        </div>

        <div style="background-color: var(--bg-primary); padding: var(--space-md); border-radius: var(--radius-md); text-align: center; margin-bottom: var(--space-lg);">
            <span style="color: var(--text-secondary); font-size: 0.9rem; font-weight: 600; text-transform: uppercase;">Donation Amount</span><br>
            <span style="font-size: 2.25rem; font-weight: 800; color: var(--color-accepted-text); font-family: var(--font-title);">₹{{ number_format($donation->amount, 2) }}</span>
            <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: var(--space-xs); font-style: italic;">
                (Rupees {{ Number::spell($donation->amount) }} Only)
            </p>
        </div>

        <div style="font-size: 0.9rem; display: flex; flex-direction: column; gap: var(--space-sm); border-bottom: 1px solid var(--border-color); padding-bottom: var(--space-md); margin-bottom: var(--space-lg);">
            <div>
                <span style="color: var(--text-muted);">Payment Channel:</span>
                <span style="float: right; color: var(--text-primary);">{{ $donation->payment_method }}</span>
            </div>
            <div>
                <span style="color: var(--text-muted);">Transaction Ref ID:</span>
                <span style="float: right; font-family: monospace; color: var(--text-primary);">{{ $donation->transaction_id ?? 'N/A' }}</span>
            </div>
            @if($donation->remarks)
                <div>
                    <span style="color: var(--text-muted);">Offering Remarks:</span>
                    <span style="float: right; color: var(--text-secondary); max-width: 300px; text-align: right;">{{ $donation->remarks }}</span>
                </div>
            @endif
        </div>

        <div style="text-align: center; color: var(--text-muted); font-size: 0.8rem; line-height: 1.4;">
            <p>This is a computer-generated receipt. No signature is required.</p>
            <p style="margin-top: var(--space-xs);">May the divine blessings of the deities be with you.</p>
        </div>
    </div>
</div>
@endsection
