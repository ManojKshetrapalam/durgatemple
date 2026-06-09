@extends('layouts.app')

@section('title', 'Recover Password')

@section('content')
<div style="max-width: 450px; margin-inline: auto; margin-block: var(--space-xl);">
    <div class="card card-glass">
        <div class="card-header text-center">
            <h2>Recover Password</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem;">Reset your devotee account credentials</p>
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

        <form action="{{ route('password.recover') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="example@domain.com" required>
            </div>

            <button type="submit" class="btn btn-primary w-full mb-md">Send Recovery Email</button>
            <a href="{{ route('login') }}" class="btn btn-secondary w-full">Back to Login</a>
        </form>
    </div>
</div>
@endsection
