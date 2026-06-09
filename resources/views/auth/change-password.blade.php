@extends('layouts.app')

@section('title', 'Change Password')

@section('content')
<div style="max-width: 450px; margin-inline: auto; margin-block: var(--space-xl);">
    <div class="card card-glass">
        <div class="card-header text-center">
            <h2>Change Password</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem;">Keep your devotee account secure</p>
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

        <form action="{{ route('password.change') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="current_password" class="form-label">Current Password</label>
                <input type="password" id="current_password" name="current_password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">New Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter new password" required>
            </div>

            <button type="submit" class="btn btn-primary w-full mb-md">Update Password</button>
            <a href="{{ route('profile') }}" class="btn btn-secondary w-full">Back to Profile</a>
        </form>
    </div>
</div>
@endsection
