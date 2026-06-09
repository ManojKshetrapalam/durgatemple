@extends('layouts.app')

@section('title', 'Temples Directory')

@section('content')
<div class="mb-lg">
    <h1>Our Sacred Temples</h1>
    <p style="color: var(--text-secondary); max-width: 700px;">
        Browse our network of holy shrines. Click on any temple to learn about its history, view celebrated festivals, book a timed Darshan ticket, or submit a donation.
    </p>
</div>

<div class="grid-cards">
    @forelse($temples as $temple)
        <div class="card card-hover theme-{{ $temple->theme_tint }}">
            <!-- Deity-themed header banner inside card -->
            <div style="height: 120px; background-color: var(--color-accent-light); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: var(--space-md); color: var(--color-accent);">
                @if($temple->theme_tint === 'durga') 🪔
                @elseif($temple->theme_tint === 'shiva') 🔱
                @elseif($temple->theme_tint === 'vishnu') 🕉️
                @elseif($temple->theme_tint === 'ganesha') 🌺
                @else 🕌
                @endif
            </div>
            
            <h2 style="color: var(--color-accent); font-size: 1.5rem; margin-bottom: var(--space-xs);">{{ $temple->name }}</h2>
            <div style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: var(--space-sm); display: flex; align-items: center; gap: var(--space-xs);">
                <span>📍 {{ $temple->location }}</span>
            </div>
            <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.4; height: 80px; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; margin-bottom: var(--space-md);">
                {{ $temple->description }}
            </p>
            <div style="font-size: 0.85rem; font-weight: 500; color: var(--text-primary); margin-bottom: var(--space-md); border-top: 1px solid var(--border-color); padding-top: var(--space-sm); display: flex; justify-content: space-between;">
                <span>🌅 {{ date('g:i A', strtotime($temple->opening_time)) }}</span>
                <span>🌙 {{ date('g:i A', strtotime($temple->closing_time)) }}</span>
            </div>
            
            <a href="{{ route('temples.show', $temple->id) }}" class="btn btn-primary w-full">View & Book Darshan</a>
        @empty
            <div class="card w-full text-center" style="grid-column: 1 / -1;">
                <p style="color: var(--text-secondary);">No temples registered at this moment.</p>
            </div>
        @endforelse
</div>
@endsection
