@extends('layouts.app')

@section('title', $temple->name)

@section('body-class', 'theme-' . $temple->theme_tint)

@section('content')
<!-- Temple Hero Header -->
<div class="hero-banner mb-lg">
    <span class="hero-badge">📍 {{ $temple->location }}</span>
    <h1 class="hero-title" style="color: var(--color-accent);">{{ $temple->name }}</h1>
    <p style="font-weight: 500; margin-top: var(--space-xs);">
        Daily Timings: 🌅 {{ date('g:i A', strtotime($temple->opening_time)) }} - 🌙 {{ date('g:i A', strtotime($temple->closing_time)) }}
    </p>
</div>

<!-- Main Split Layout -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: var(--space-xl); align-items: start;">
    
    <!-- Left Side: Description and Festivals -->
    <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
        <div class="card card-glass">
            <h2 style="border-bottom: 1px solid var(--border-color); padding-bottom: var(--space-sm); color: var(--color-accent);">Temple Sanctuary & Heritage</h2>
            <p style="color: var(--text-secondary); line-height: 1.6; margin-top: var(--space-md); white-space: pre-line;">
                {{ $temple->description }}
            </p>
        </div>

        <div class="card">
            <h3 style="color: var(--color-accent); border-bottom: 1px solid var(--border-color); padding-bottom: var(--space-sm);">Celebrated Festivals</h3>
            @if($temple->festivals->count() > 0)
                <div style="display: flex; flex-direction: column; gap: var(--space-md); margin-top: var(--space-md);">
                    @foreach($temple->festivals as $festival)
                        <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px dashed var(--border-color); padding-bottom: var(--space-sm);">
                            <div>
                                <h4 style="margin: 0; font-size: 1.05rem;">{{ $festival->name }}</h4>
                                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 2px;">{{ $festival->description }}</p>
                            </div>
                            <span class="badge badge-accepted" style="white-space: nowrap;">
                                📅 {{ date('d M, Y', strtotime($festival->date)) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: var(--text-secondary); margin-top: var(--space-md);">No upcoming specific festivals logged for this temple.</p>
            @endif
        </div>
    </div>

    <!-- Right Side: Forms (Booking & Donations) -->
    <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
        @auth
            <!-- Darshan Booking Card -->
            <div class="card card-glass">
                <h2 style="color: var(--color-accent); margin-bottom: var(--space-md); border-bottom: 1px solid var(--border-color); padding-bottom: var(--space-sm);">Book Darshan Slot</h2>
                <form action="{{ route('devotee.bookings.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="temple_id" value="{{ $temple->id }}">

                    <div class="form-group">
                        <label for="booking_date" class="form-label">Select Date</label>
                        <input type="date" id="booking_date" name="booking_date" class="form-control" min="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="time_slot" class="form-label">Preferred Time Slot</label>
                        <select id="time_slot" name="time_slot" class="form-control" required>
                            <option value="">-- Select Slot --</option>
                            <option value="Morning">Morning (06:00 AM - 12:00 PM)</option>
                            <option value="Afternoon">Afternoon (12:00 PM - 04:00 PM)</option>
                            <option value="Evening">Evening (04:00 PM - 09:00 PM)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="number_of_devotees" class="form-label">Number of Devotees</label>
                        <input type="number" id="number_of_devotees" name="number_of_devotees" class="form-control" min="1" max="20" value="1" required>
                        <small style="color: var(--text-muted);">Max 20 members per booking ticket.</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-full">Request Darshan Booking</button>
                </form>
            </div>

            <!-- Send Donation Card -->
            <div class="card card-glass">
                <h2 style="color: var(--color-accent); margin-bottom: var(--space-md); border-bottom: 1px solid var(--border-color); padding-bottom: var(--space-sm);">Send Devotional Donation</h2>
                <form action="{{ route('devotee.donations.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="temple_id" value="{{ $temple->id }}">

                    <div class="form-group">
                        <label for="amount" class="form-label">Donation Amount (INR)</label>
                        <input type="number" id="amount" name="amount" class="form-control" min="10" placeholder="e.g. 501" required>
                    </div>

                    <div class="form-group">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select id="payment_method" name="payment_method" class="form-control" required>
                            <option value="">-- Choose Payment --</option>
                            <option value="UPI">UPI / QR Code</option>
                            <option value="Card">Credit / Debit Card</option>
                            <option value="Net Banking">Net Banking</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="remarks" class="form-label">Donation Cause / Remarks (Optional)</label>
                        <input type="text" id="remarks" name="remarks" class="form-control" placeholder="e.g. For festival decoration">
                    </div>

                    <button type="submit" class="btn btn-primary w-full" style="background-color: var(--color-accent);">Proceed & Donate</button>
                </form>
            </div>
        @else
            <!-- Guest login notice card -->
            <div class="card card-glass text-center" style="padding-block: var(--space-xl); border: 2px dashed var(--color-accent);">
                <span style="font-size: 3rem;">🔒</span>
                <h3 style="color: var(--color-accent); margin-block: var(--space-sm);">Members-Only Access</h3>
                <p style="color: var(--text-secondary); font-size: 0.95rem; margin-bottom: var(--space-lg);">
                    Booking Darshan slots and donating online require a registered devotee account.
                </p>
                <div style="display: flex; flex-direction: column; gap: var(--space-sm);">
                    <a href="{{ route('login') }}" class="btn btn-primary w-full">Sign In</a>
                    <a href="{{ route('register') }}" class="btn btn-outline w-full">Register Account</a>
                </div>
            </div>
        @endauth
    </div>
</div>
@endsection
