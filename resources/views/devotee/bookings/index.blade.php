@extends('layouts.app')

@section('title', 'My Darshan Bookings')

@section('content')
<div class="mb-lg" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-sm);">
    <div>
        <h1>My Darshan History</h1>
        <p style="color: var(--text-secondary);">Track your current bookings and historical visits below.</p>
    </div>
    <a href="{{ route('temples.index') }}" class="btn btn-primary">Book New Darshan</a>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Booking No.</th>
                <th>Temple</th>
                <th>Date</th>
                <th>Time Slot</th>
                <th>Devotees Count</th>
                <th>Status</th>
                <th>Remarks / Guidance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td style="font-weight: 700; font-family: monospace;">{{ $booking->booking_number }}</td>
                    <td>
                        <a href="{{ route('temples.show', $booking->temple->id) }}" style="font-weight: 600; color: var(--color-accent);">
                            {{ $booking->temple->name }}
                        </a>
                    </td>
                    <td>{{ $booking->booking_date->format('d M, Y') }}</td>
                    <td>{{ $booking->time_slot }}</td>
                    <td style="text-align: center;">{{ $booking->number_of_devotees }}</td>
                    <td>
                        @if($booking->status === 'accepted')
                            <span class="badge badge-accepted">Accepted</span>
                        @elseif($booking->status === 'rejected')
                            <span class="badge badge-rejected">Rejected</span>
                        @else
                            <span class="badge badge-pending">Pending</span>
                        @endif
                    </td>
                    <td style="font-size: 0.9rem; color: var(--text-secondary);">
                        {{ $booking->remarks ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="color: var(--text-secondary); padding: var(--space-xl);">
                        You have not made any Darshan bookings yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
