@extends('layouts.admin')

@section('content')
<div class="mb-lg">
    <h1>Search Center</h1>
    <p style="color: var(--text-secondary);">Lookup records instantly by Booking number, Donation Receipt number, or Devotee mobile number.</p>
</div>

<!-- Search Inputs Card -->
<div class="card mb-lg">
    <form action="{{ route('admin.search.index') }}" method="GET" style="display: flex; gap: var(--space-md); flex-wrap: wrap; align-items: end;">
        
        <div class="form-group" style="flex: 1; min-width: 200px; margin-bottom: 0;">
            <label for="type" class="form-label">Search Category</label>
            <select id="type" name="type" class="form-control" required>
                <option value="">-- Choose Category --</option>
                <option value="booking" {{ $queryType === 'booking' ? 'selected' : '' }}>Darshan Booking Number</option>
                <option value="receipt" {{ $queryType === 'receipt' ? 'selected' : '' }}>Donation Receipt Number</option>
                <option value="devotee" {{ $queryType === 'devotee' ? 'selected' : '' }}>Registered Devotee Mobile Number</option>
            </select>
        </div>

        <div class="form-group" style="flex: 2; min-width: 250px; margin-bottom: 0;">
            <label for="query" class="form-label">Search Query (Number / Keywords)</label>
            <input type="text" id="query" name="query" class="form-control" value="{{ $queryValue }}" placeholder="Type search term here..." required>
        </div>

        <button type="submit" class="btn btn-primary" style="height: 44px; min-width: 120px;">Search</button>
    </form>
</div>

<!-- Results Panel -->
@if($queryType && $queryValue)
    <h2 class="mb-md">Search Results for "{{ $queryValue }}"</h2>

    @if($results && $results->count() > 0)
        <!-- Case 1: Booking Search -->
        @if($queryType === 'booking')
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Booking No.</th>
                            <th>Devotee Name</th>
                            <th>Temple</th>
                            <th>Date</th>
                            <th>Time Slot</th>
                            <th>Size</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($results as $booking)
                            <tr>
                                <td style="font-weight: 700; font-family: monospace;">{{ $booking->booking_number }}</td>
                                <td>{{ $booking->devotee->name }}</td>
                                <td>{{ $booking->temple->name }}</td>
                                <td>{{ $booking->booking_date->format('d M, Y') }}</td>
                                <td>{{ $booking->time_slot }}</td>
                                <td style="text-align: center;">{{ $booking->number_of_devotees }}</td>
                                <td>
                                    @if($booking->status === 'accepted') <span class="badge badge-accepted">Accepted</span>
                                    @elseif($booking->status === 'rejected') <span class="badge badge-rejected">Rejected</span>
                                    @else <span class="badge badge-pending">Pending</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        <!-- Case 2: Donation Receipt Search -->
        @elseif($queryType === 'receipt')
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Receipt No.</th>
                            <th>Devotee Name</th>
                            <th>Temple</th>
                            <th>Amount (INR)</th>
                            <th>Payment Method</th>
                            <th>Transaction ID</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($results as $donation)
                            <tr>
                                <td style="font-weight: 700; font-family: monospace;">{{ $donation->donation_number }}</td>
                                <td>{{ $donation->devotee ? $donation->devotee->name : 'Anonymous' }}</td>
                                <td>{{ $donation->temple->name }}</td>
                                <td style="font-weight: 700; color: var(--color-accepted-text);">₹{{ number_format($donation->amount, 2) }}</td>
                                <td>{{ $donation->payment_method }}</td>
                                <td style="font-family: monospace;">{{ $donation->transaction_id }}</td>
                                <td>
                                    <a href="{{ route('admin.donations.show', $donation->id) }}" class="btn btn-outline" style="min-block-size: unset; padding: 0.25rem 0.5rem; font-size: 0.8rem;">Receipt</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        <!-- Case 3: Devotee Search by Mobile -->
        @elseif($queryType === 'devotee')
            @foreach($results as $devotee)
                <div class="card mb-lg">
                    <h3 style="color: var(--color-accent); border-bottom: 1px solid var(--border-color); padding-bottom: var(--space-sm); margin-bottom: var(--space-md);">Devotee Profile</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-md); margin-bottom: var(--space-lg);">
                        <div>
                            <span style="color: var(--text-muted); font-size: 0.85rem;">Name:</span><br>
                            <strong>{{ $devotee->name }}</strong>
                        </div>
                        <div>
                            <span style="color: var(--text-muted); font-size: 0.85rem;">Mobile:</span><br>
                            <strong style="font-family: monospace;">{{ $devotee->mobile }}</strong>
                        </div>
                        <div>
                            <span style="color: var(--text-muted); font-size: 0.85rem;">Email:</span><br>
                            <strong>{{ $devotee->email }}</strong>
                        </div>
                        <div>
                            <span style="color: var(--text-muted); font-size: 0.85rem;">Address:</span><br>
                            <strong>{{ $devotee->address ?? '-' }}</strong>
                        </div>
                    </div>

                    <!-- Bookings subtable -->
                    <h4 class="mb-sm" style="color: var(--text-primary);">Darshan History</h4>
                    <div class="table-container mb-md">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Booking No.</th>
                                    <th>Temple</th>
                                    <th>Date</th>
                                    <th>Slot</th>
                                    <th>Size</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($devotee->bookings as $bk)
                                    <tr>
                                        <td style="font-family: monospace; font-weight: 700;">{{ $bk->booking_number }}</td>
                                        <td>{{ $bk->temple->name }}</td>
                                        <td>{{ $bk->booking_date->format('d M, Y') }}</td>
                                        <td>{{ $bk->time_slot }}</td>
                                        <td>{{ $bk->number_of_devotees }}</td>
                                        <td>
                                            @if($bk->status === 'accepted') <span class="badge badge-accepted">Accepted</span>
                                            @elseif($bk->status === 'rejected') <span class="badge badge-rejected">Rejected</span>
                                            @else <span class="badge badge-pending">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center" style="color: var(--text-secondary);">No bookings recorded.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Donations subtable -->
                    <h4 class="mb-sm" style="color: var(--text-primary);">Donation History</h4>
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Receipt No.</th>
                                    <th>Temple</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Date</th>
                                    <th>Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($devotee->donations as $dn)
                                    <tr>
                                        <td style="font-family: monospace; font-weight: 700;">{{ $dn->donation_number }}</td>
                                        <td>{{ $dn->temple->name }}</td>
                                        <td style="font-weight: 700; color: var(--color-accepted-text);">₹{{ number_format($dn->amount, 2) }}</td>
                                        <td>{{ $dn->payment_method }}</td>
                                        <td>{{ $dn->created_at->format('d M, Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.donations.show', $dn->id) }}" class="btn btn-outline" style="min-block-size: unset; padding: 0.25rem 0.5rem; font-size: 0.8rem;">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center" style="color: var(--text-secondary);">No donations recorded.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        @endif
    @else
        <div class="card text-center" style="padding-block: var(--space-xl);">
            <p style="color: var(--text-secondary);">No matching records found for the query in this category.</p>
        </div>
    @endif
@endif
@endsection
