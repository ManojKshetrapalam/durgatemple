@extends('layouts.app')

@section('title', 'Festivals Calendar')

@section('content')
<div class="mb-lg">
    <h1>Our Celebrating Festivals</h1>
    <p style="color: var(--text-secondary); max-width: 700px;">
        Explore the auspicious festivals celebrated across our temples. Select a festival to learn about its significance and plan your visits accordingly.
    </p>
</div>

<div class="grid-cards">
    @forelse($festivals as $festival)
        <div class="card card-hover theme-{{ $festival->temple->theme_tint ?? 'default' }}">
            <div style="height: 100px; background-color: var(--color-accent-light); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: var(--space-md); color: var(--color-accent);">
                🎆
            </div>

            <span class="badge badge-accepted mb-md">
                📅 {{ date('d M, Y', strtotime($festival->date)) }}
            </span>

            <h2 style="color: var(--color-accent); font-size: 1.35rem; margin-bottom: var(--space-xs);">{{ $festival->name }}</h2>
            
            @if($festival->temple)
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: var(--space-sm);">
                    📍 Celebrated at: <strong><a href="{{ route('temples.show', $festival->temple->id) }}" style="color: var(--color-accent);">{{ $festival->temple->name }}</a></strong>
                </p>
            @endif

            <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.4; margin-bottom: var(--space-md);">
                {{ $festival->description }}
            </p>

            @if($festival->temple)
                <a href="{{ route('temples.show', $festival->temple->id) }}" class="btn btn-outline w-full">View Celebrating Temple</a>
            @endif
        </div>
    @empty
        <div class="card w-full text-center" style="grid-column: 1 / -1;">
            <p style="color: var(--text-secondary);">No festivals scheduled at this time.</p>
        </div>
    @endforelse
</div>
@endsection
