@extends('layouts.admin')

@section('content')
<div class="mb-lg">
    <h1>Darshan Bookings Management</h1>
    <p style="color: var(--text-secondary);">Manage devotee darshan queues, approve slots, and provide advisory remarks.</p>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Booking No.</th>
                <th>Devotee Details</th>
                <th>Temple Shrines</th>
                <th>Scheduled Date & Slot</th>
                <th>Devotees</th>
                <th>Status</th>
                <th>Action & Remarks</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td style="font-weight: 700; font-family: monospace;">{{ $booking->booking_number }}</td>
                    <td>
                        <strong>{{ $booking->devotee->name }}</strong><br>
                        <span style="font-size: 0.85rem; color: var(--text-secondary);">📧 {{ $booking->devotee->email }}</span><br>
                        <span style="font-size: 0.85rem; color: var(--text-secondary);">📞 {{ $booking->devotee->mobile }}</span>
                    </td>
                    <td>
                        <span class="badge" style="background-color: var(--color-accent-light); color: var(--color-accent);">
                            {{ $booking->temple->name }}
                        </span>
                    </td>
                    <td>
                        {{ $booking->booking_date->format('d M, Y') }}<br>
                        <span style="font-weight: 600; font-size: 0.85rem;">{{ $booking->time_slot }}</span>
                    </td>
                    <td style="text-align: center; font-weight: 700;">{{ $booking->number_of_devotees }}</td>
                    <td>
                        @if($booking->status === 'accepted')
                            <span class="badge badge-accepted">Accepted</span>
                        @elseif($booking->status === 'rejected')
                            <span class="badge badge-rejected">Rejected</span>
                        @else
                            <span class="badge badge-pending">Pending</span>
                        @endif
                    </td>
                    <td>
                        @if($booking->status === 'pending')
                            <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" style="display: flex; flex-direction: column; gap: var(--space-xs); min-width: 200px;">
                                @csrf
                                <input type="text" name="remarks" class="form-control" style="min-block-size: unset; padding: 0.25rem 0.5rem; font-size: 0.85rem;" placeholder="Add remarks/gate code...">
                                <div style="display: flex; gap: var(--space-xs);">
                                    <button type="submit" name="status" value="accepted" class="btn btn-primary" style="flex: 1; min-block-size: unset; padding: 0.35rem 0.5rem; font-size: 0.8rem;">Accept</button>
                                    <button type="submit" name="status" value="rejected" class="btn btn-danger" style="flex: 1; min-block-size: unset; padding: 0.35rem 0.5rem; font-size: 0.8rem;">Reject</button>
                                </div>
                            </form>
                        @else
                            <div style="font-size: 0.9rem; color: var(--text-secondary);">
                                <strong>Remarks:</strong> {{ $booking->remarks ?? '-' }}
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="color: var(--text-secondary); padding: var(--space-xl);">
                        No darshan bookings logged in the system.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
