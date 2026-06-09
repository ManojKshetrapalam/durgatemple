@extends('layouts.app')

@yield('title', 'Welcome')

@section('content')
<div class="hero-banner">
    <span class="hero-badge">Sacred Devotion</span>
    <h1 class="hero-title">Experience the Divine at Our Sacred Temples</h1>
    <p style="color: var(--text-secondary); max-width: 600px; margin-bottom: var(--space-md);">
        Discover ancient temples, book your Darshan slots effortlessly, view festival calendars, and support the preservation of our spiritual heritage with secure donations.
    </p>
    <div style="display: flex; gap: var(--space-sm); flex-wrap: wrap;">
        <a href="{{ route('temples.index') }}" class="btn btn-primary">Explore Temples</a>
        <a href="{{ route('festivals.index') }}" class="btn btn-secondary">Upcoming Festivals</a>
    </div>
</div>

<div class="mb-lg">
    <h2 style="margin-bottom: var(--space-md);">Our Celebrated Deities & Temples</h2>
    <p style="color: var(--text-secondary); margin-bottom: var(--space-lg); max-width: 800px;">
        Each temple is dedicated to a specific deity with custom spiritual elements, represented by distinct traditional colors. Select a temple below to view details, book your special Darshan slot, or offer your donations.
    </p>
    
    <!-- We will load temples dynamically in the temples view, but let's show a beautiful promo grid here -->
    <div class="grid-cards">
        <div class="card card-hover theme-durga">
            <div style="height: 140px; background-color: var(--color-accent-light); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 3rem; margin-bottom: var(--space-md); color: var(--color-accent);">
                🪔
            </div>
            <h3 style="color: var(--color-accent);">Durga Devi Temple</h3>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: var(--space-md);">
                Dedicated to Goddess Durga, representing strength and cosmic victory. Features vibrant Saffron styling.
            </p>
            <a href="{{ route('temples.index') }}" class="btn btn-outline w-full">View Details</a>
        </div>
        
        <div class="card card-hover theme-shiva">
            <div style="height: 140px; background-color: var(--color-accent-light); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 3rem; margin-bottom: var(--space-md); color: var(--color-accent);">
                🔱
            </div>
            <h3 style="color: var(--color-accent);">Someshwara Shiva Temple</h3>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: var(--space-md);">
                Dedicated to Lord Shiva, the cosmic meditator. Features serene Blue-Black Slate styling.
            </p>
            <a href="{{ route('temples.index') }}" class="btn btn-outline w-full">View Details</a>
        </div>
        
        <div class="card card-hover theme-vishnu">
            <div style="height: 140px; background-color: var(--color-accent-light); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 3rem; margin-bottom: var(--space-md); color: var(--color-accent);">
                🕉️
            </div>
            <h3 style="color: var(--color-accent);">Padmanabha Vishnu Temple</h3>
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: var(--space-md);">
                Dedicated to Lord Vishnu, the preserver. Features traditional Gold-Yellow styling.
            </p>
            <a href="{{ route('temples.index') }}" class="btn btn-outline w-full">View Details</a>
        </div>
    </div>
</div>

<div class="card card-glass text-center" style="padding-block: var(--space-xl); margin-top: var(--space-xxl);">
    <h2 style="font-size: 2rem;">Want to Book a Darshan Slot?</h2>
    <p style="color: var(--text-secondary); max-width: 600px; margin-inline: auto; margin-bottom: var(--space-lg);">
        Registered devotees can book secure, timed slots to visit their favorite temples and avoid long waiting queues. Register today to access booking facilities and donation receipts!
    </p>
    @guest
        <div style="display: flex; gap: var(--space-sm); justify-content: center;">
            <a href="{{ route('register') }}" class="btn btn-primary">Sign Up Now</a>
            <a href="{{ route('login') }}" class="btn btn-outline">Devotee Login</a>
        </div>
    @else
        <a href="{{ route('temples.index') }}" class="btn btn-primary">Go to Temple List</a>
    @endguest
</div>
@endsection
