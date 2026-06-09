@extends('layouts.admin')

@section('content')
<div class="mb-lg">
    <h1>Reports Generator</h1>
    <p style="color: var(--text-secondary);">Query historical records, analyze booking queues, and compute financial collections by temple over any given period.</p>
</div>

<!-- Report Selection Filter Card -->
<div class="card mb-lg">
    <form action="{{ route('admin.reports.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--space-md); align-items: end;">
        
        <div class="form-group" style="margin-bottom: 0;">
            <label for="report_type" class="form-label">Report Type</label>
            <select id="report_type" name="report_type" class="form-control" required>
                <option value="">-- Select Report --</option>
                <option value="darshan" {{ $reportType === 'darshan' ? 'selected' : '' }}>Darshan Bookings between Dates</option>
                <option value="donation" {{ $reportType === 'donation' ? 'selected' : '' }}>Donations between Dates</option>
                <option value="collection" {{ $reportType === 'collection' ? 'selected' : '' }}>Collections by Temple</option>
                <option value="devotees" {{ $reportType === 'devotees' ? 'selected' : '' }}>Registered Devotees between Dates</option>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" id="start_date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" id="end_date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label for="temple_id" class="form-label">Filter Temple (Collections)</label>
            @if(auth()->user()->isManager())
                <input type="hidden" name="temple_id" value="{{ auth()->user()->temple_id }}">
                <input type="text" class="form-control" value="{{ auth()->user()->temple->name }}" readonly disabled>
            @else
                <select id="temple_id" name="temple_id" class="form-control">
                    <option value="">All Temples</option>
                    @foreach($temples as $temple)
                        <option value="{{ $temple->id }}" {{ $templeId == $temple->id ? 'selected' : '' }}>{{ $temple->name }}</option>
                    @endforeach
                </select>
            @endif
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Generate Report</button>
    </form>
</div>

<!-- Query Results -->
@if($reportType)
    <div class="card card-glass mb-md" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-sm);">
        <div>
            <h2 style="margin: 0; color: var(--color-accent); font-size: 1.5rem;">
                @if($reportType === 'darshan') Darshan Bookings Report
                @elseif($reportType === 'donation') Donations Report
                @elseif($reportType === 'collection') Temple Collections Summary
                @elseif($reportType === 'devotees') Registered Devotees Report
                @endif
            </h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin-top: 2px;">
                Period: <strong>{{ date('d M, Y', strtotime($startDate)) }}</strong> to <strong>{{ date('d M, Y', strtotime($endDate)) }}</strong>
            </p>
        </div>
        <button onclick="window.print();" class="btn btn-secondary no-print">🖨️ Print Report</button>
    </div>

    @if($data && $data->count() > 0)
        <!-- Dynamic Tables based on report type -->
        <div class="table-container">
            @if($reportType === 'darshan')
                <table class="table">
                    <thead>
                        <tr>
                            <th>Booking No.</th>
                            <th>Devotee</th>
                            <th>Temple</th>
                            <th>Date</th>
                            <th>Slot</th>
                            <th>Size</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                            <tr>
                                <td style="font-weight: 700; font-family: monospace;">{{ $row->booking_number }}</td>
                                <td>{{ $row->devotee->name }}</td>
                                <td>{{ $row->temple->name }}</td>
                                <td>{{ $row->booking_date->format('d M, Y') }}</td>
                                <td>{{ $row->time_slot }}</td>
                                <td style="text-align: center;">{{ $row->number_of_devotees }}</td>
                                <td>
                                    @if($row->status === 'accepted') <span class="badge badge-accepted">Accepted</span>
                                    @elseif($row->status === 'rejected') <span class="badge badge-rejected">Rejected</span>
                                    @else <span class="badge badge-pending">Pending</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="padding: var(--space-md); border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: var(--space-lg); font-weight: 700;">
                    <span>Total Bookings: {{ $data->count() }}</span>
                    <span>Total Attendees: {{ $data->sum('number_of_devotees') }}</span>
                </div>

            @elseif($reportType === 'donation')
                <table class="table">
                    <thead>
                        <tr>
                            <th>Receipt No.</th>
                            <th>Devotee</th>
                            <th>Temple</th>
                            <th>Method</th>
                            <th>Transaction ID</th>
                            <th>Date</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                            <tr>
                                <td style="font-weight: 700; font-family: monospace;">{{ $row->donation_number }}</td>
                                <td>{{ $row->devotee ? $row->devotee->name : 'Anonymous' }}</td>
                                <td>{{ $row->temple->name }}</td>
                                <td>{{ $row->payment_method }}</td>
                                <td style="font-family: monospace;">{{ $row->transaction_id }}</td>
                                <td>{{ $row->created_at->format('d M, Y h:i A') }}</td>
                                <td style="font-weight: 700; color: var(--color-accepted-text);">₹{{ number_format($row->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="padding: var(--space-md); border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: var(--space-lg); font-weight: 700; font-size: 1.15rem; color: var(--color-accepted-text);">
                    <span>Total Receipts: {{ $data->count() }}</span>
                    <span>Total Donations: ₹{{ number_format($data->sum('amount'), 2) }}</span>
                </div>

            @elseif($reportType === 'collection')
                <table class="table">
                    <thead>
                        <tr>
                            <th>Temple Shrine</th>
                            <th>Location</th>
                            <th>Number of Offerings</th>
                            <th>Total Amount Collected</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                            <tr>
                                <td><strong style="color: var(--color-accent);">{{ $row->temple->name }}</strong></td>
                                <td>{{ $row->temple->location }}</td>
                                <td>{{ $row->donation_count }}</td>
                                <td style="font-weight: 700; color: var(--color-accepted-text); font-size: 1.1rem;">₹{{ number_format($row->total_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="padding: var(--space-md); border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: var(--space-lg); font-weight: 700; font-size: 1.15rem; color: var(--color-accepted-text);">
                    <span>Aggregate Collection: ₹{{ number_format($data->sum('total_amount'), 2) }}</span>
                </div>

            @elseif($reportType === 'devotees')
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Devotee Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Registered Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                            <tr>
                                <td>{{ $row->id }}</td>
                                <td><strong>{{ $row->name }}</strong></td>
                                <td>{{ $row->email }}</td>
                                <td style="font-family: monospace;">{{ $row->mobile }}</td>
                                <td>{{ $row->created_at->format('d M, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="padding: var(--space-md); border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; font-weight: 700;">
                    <span>Total Devotees Registered: {{ $data->count() }}</span>
                </div>
            @endif
        </div>
    @else
        <div class="card text-center" style="padding-block: var(--space-xl);">
            <p style="color: var(--text-secondary);">No records found matching the criteria for the specified date range.</p>
        </div>
    @endif
@else
    <div class="card text-center" style="padding-block: var(--space-xl); border: 1px dashed var(--border-color);">
        <p style="color: var(--text-secondary);">Please select a report type and click "Generate Report" above.</p>
    </div>
@endif
@endsection
