@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div style="max-width: 450px; margin-inline: auto; margin-block: var(--space-xl);">
    <div class="card card-glass">
        <div class="card-header text-center">
            <h2>Devotee Login</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem;">Access your darshan bookings and donation history</p>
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

        <form action="{{ route('login') }}" method="POST" autocomplete="on">
            @csrf
            
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="example@domain.com" required>
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            
            <div class="form-group" style="flex-direction: row; align-items: center; gap: var(--space-sm); margin-block: var(--space-md);">
                <input type="checkbox" id="remember" name="remember" style="width: auto; cursor: pointer;">
                <label for="remember" style="font-weight: 500; font-size: 0.875rem; cursor: pointer; user-select: none;">Remember Me</label>
            </div>
            
            <button type="submit" class="btn btn-primary w-full mb-md">Sign In</button>
        </form>
        
        <div class="text-center" style="font-size: 0.875rem; color: var(--text-secondary); margin-top: var(--space-md); border-top: 1px solid var(--border-color); padding-top: var(--space-md); display: flex; flex-direction: column; gap: var(--space-xs);">
            <a href="{{ route('password.recover') }}" style="color: var(--color-accent); font-weight: 500;">Forgot your password?</a>
            <span>Don't have an account? <a href="{{ route('register') }}" style="color: var(--color-accent); font-weight: 600;">Register here</a></span>
        </div>
    </div>
</div>
@endsection
