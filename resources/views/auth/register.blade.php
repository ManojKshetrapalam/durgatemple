@extends('layouts.app')

@section('title', 'Register Devotee')

@section('content')
<div style="max-width: 500px; margin-inline: auto; margin-block: var(--space-xl);">
    <div class="card card-glass">
        <div class="card-header text-center">
            <h2>Register Devotee</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem;">Create your account to book Darshan and view receipts</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: var(--space-md);">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Manoj Kumar" required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="manoj@example.com" required>
            </div>

            <div class="form-group">
                <label for="mobile" class="form-label">Mobile Number</label>
                <input type="tel" id="mobile" name="mobile" class="form-control" value="{{ old('mobile') }}" placeholder="9876543210" required>
            </div>

            <div class="form-group">
                <label for="address" class="form-label">Residential Address</label>
                <textarea id="address" name="address" class="form-control" rows="3" placeholder="123 Spiritual Rd, Temple Town" style="resize: vertical;">{{ old('address') }}</textarea>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
            </div>

            <button type="submit" class="btn btn-primary w-full mb-md">Create Account</button>
        </form>

        <div class="text-center" style="font-size: 0.875rem; color: var(--text-secondary); margin-top: var(--space-md); border-top: 1px solid var(--border-color); padding-top: var(--space-md);">
            <span>Already have an account? <a href="{{ route('login') }}" style="color: var(--color-accent); font-weight: 600;">Sign in here</a></span>
        </div>
    </div>
</div>
@endsection
