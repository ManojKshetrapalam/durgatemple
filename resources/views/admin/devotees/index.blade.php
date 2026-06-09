@extends('layouts.admin')

@section('content')
<div class="mb-lg">
    <h1>Registered Devotees</h1>
    <p style="color: var(--text-secondary);">Directory of devotees registered with the temple organization.</p>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Devotee Name</th>
                <th>Email Address</th>
                <th>Mobile Number</th>
                <th>Residential Address</th>
                <th>Registered Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($devotees as $devotee)
                <tr>
                    <td>{{ $devotee->id }}</td>
                    <td>
                        <strong style="color: var(--color-accent);">{{ $devotee->name }}</strong>
                    </td>
                    <td>{{ $devotee->email }}</td>
                    <td style="font-family: monospace;">{{ $devotee->mobile }}</td>
                    <td style="font-size: 0.9rem; color: var(--text-secondary); max-width: 300px;">
                        {{ $devotee->address ?? '-' }}
                    </td>
                    <td>{{ $devotee->created_at->format('d M, Y h:i A') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="color: var(--text-secondary); padding: var(--space-xl);">
                        No devotees registered yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
