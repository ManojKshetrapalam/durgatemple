@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div style="max-width: 600px; margin-inline: auto;">
    <h1 class="mb-md">Devotee Profile</h1>
    <p style="color: var(--text-secondary); margin-bottom: var(--space-lg);">Manage your profile details and contact information below.</p>
    
    <div class="card card-glass mb-lg">
        <form action="{{ route('profile') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="email" class="form-label">Email Address (Login ID)</label>
                <input type="email" id="email" class="form-control" value="{{ $user->email }}" disabled style="opacity: 0.7; cursor: not-allowed;">
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="mobile" class="form-label">Mobile Number</label>
                <input type="tel" id="mobile" name="mobile" class="form-control" value="{{ old('mobile', $user->mobile) }}" required>
            </div>

            <div class="form-group">
                <label for="address" class="form-label">Residential Address</label>
                <textarea id="address" name="address" class="form-control" rows="3" style="resize: vertical;">{{ old('address', $user->address) }}</textarea>
            </div>

            <div style="display: flex; gap: var(--space-sm); margin-top: var(--space-md);">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('password.change') }}" class="btn btn-outline">Change Password</a>
            </div>
        </form>
    </div>
</div>
@endsection
