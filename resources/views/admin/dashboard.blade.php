@extends('layouts.admin')

@section('content')
<div class="mb-lg">
    <h1>Administrative Dashboard</h1>
    <p style="color: var(--text-secondary);">Overview of bookings, donations, and management statistics.</p>
</div>

<!-- Metrics Summary Grid -->
<div class="metrics-grid">
    <div class="metric-card">
        <span class="metric-value">{{ $stats['pending_bookings'] }}</span>
        <span class="metric-label">New Darshan Bookings</span>
        <a href="{{ route('admin.bookings.index') }}" style="font-size: 0.85rem; color: var(--color-accent); font-weight: 600; margin-top: var(--space-xs);">Review Bookings &rarr;</a>
    </div>
    
    <div class="metric-card">
        <span class="metric-value" style="color: var(--color-accepted-text);">{{ $stats['accepted_bookings'] }}</span>
        <span class="metric-label">Accepted Bookings</span>
        <a href="{{ route('admin.bookings.index') }}" style="font-size: 0.85rem; color: var(--text-secondary);">View All</a>
    </div>

    <div class="metric-card">
        <span class="metric-value" style="color: var(--color-rejected-text);">{{ $stats['rejected_bookings'] }}</span>
        <span class="metric-label">Rejected Bookings</span>
        <a href="{{ route('admin.bookings.index') }}" style="font-size: 0.85rem; color: var(--text-secondary);">View All</a>
    </div>

    <div class="metric-card">
        <span class="metric-value" style="color: var(--color-accepted-text);">₹{{ number_format($stats['total_donation'], 2) }}</span>
        <span class="metric-label">Total Donations</span>
        <a href="{{ route('admin.donations.index') }}" style="font-size: 0.85rem; color: var(--color-accent); font-weight: 600; margin-top: var(--space-xs);">View Ledger &rarr;</a>
    </div>

    <div class="metric-card">
        <span class="metric-value">{{ $stats['total_temples'] }}</span>
        <span class="metric-label">Total Temples</span>
        <a href="{{ route('admin.temples.index') }}" style="font-size: 0.85rem; color: var(--color-accent); font-weight: 600; margin-top: var(--space-xs);">Manage &rarr;</a>
    </div>

    <div class="metric-card">
        <span class="metric-value">{{ $stats['total_festivals'] }}</span>
        <span class="metric-label">Total Festivals</span>
        <a href="{{ route('admin.festivals.index') }}" style="font-size: 0.85rem; color: var(--color-accent); font-weight: 600; margin-top: var(--space-xs);">Manage &rarr;</a>
    </div>
</div>

<!-- Quick Actions Panel -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--space-lg); margin-top: var(--space-xl);">
    <div class="card">
        <h3 style="color: var(--color-accent); border-bottom: 1px solid var(--border-color); padding-bottom: var(--space-sm); margin-bottom: var(--space-md);">Quick Actions</h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-sm);">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.temples.create') }}" class="btn btn-primary" style="font-size: 0.9rem;">+ Add Temple</a>
                <a href="{{ route('admin.festivals.index') }}" class="btn btn-outline" style="font-size: 0.9rem;">+ Add Festival</a>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary" style="grid-column: span 2; font-size: 0.9rem;">Run Financial & Booking Reports</a>
            @else
                <a href="{{ route('admin.festivals.index') }}" class="btn btn-primary" style="grid-column: span 2; font-size: 0.9rem;">+ Add Festival</a>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary" style="grid-column: span 2; font-size: 0.9rem;">Run Reports for Temple</a>
            @endif
        </div>
    </div>
    
    <div class="card">
        <h3 style="color: var(--color-accent); border-bottom: 1px solid var(--border-color); padding-bottom: var(--space-sm); margin-bottom: var(--space-md);">Database Status</h3>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">
            The system is running on a highly optimized, lightweight **SQLite** database. It takes minimal server storage space and runs without separate service memory overhead.
        </p>
        <div style="margin-top: var(--space-md); padding: var(--space-sm); background-color: var(--bg-tertiary); border-radius: var(--radius-md); font-family: monospace; font-size: 0.8rem; color: var(--text-secondary);">
            Connection: SQLite<br>
            File path: database/database.sqlite
        </div>
    </div>
</div>
@endsection
