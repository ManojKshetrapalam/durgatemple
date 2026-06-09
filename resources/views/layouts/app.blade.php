<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sacred Temples') - Temple Management System</title>
    
    <!-- CSS Design System -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <!-- Theme Detection Script -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
    </script>
</head>
<body class="@yield('body-class')">
    <div class="app-container">
        <!-- Header & Nav -->
        <header class="navbar">
            <div class="navbar-container">
                <a href="{{ route('home') }}" class="navbar-brand">
                    <svg xmlns="http://www.w3.org/2000/svg" height="28px" viewBox="0 -960 960 960" width="28px"><path d="M480-80 120-360v-400h720v400L480-80Zm0-116 260-204v-280H220v280l260 204Zm0-244Zm-60-240h120v-80H420v80Z"/></svg>
                    <span>9JundUrga</span>
                </a>
                
                <nav class="navbar-menu" aria-label="Main Navigation">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('temples.index') }}" class="nav-link {{ request()->routeIs('temples.*') ? 'active' : '' }}">Temples</a>
                    <a href="{{ route('festivals.index') }}" class="nav-link {{ request()->routeIs('festivals.index') ? 'active' : '' }}">Festivals</a>
                    <a href="{{ route('pages.show', 'about_us') }}" class="nav-link {{ request()->is('pages/about_us') ? 'active' : '' }}">About Us</a>
                    <a href="{{ route('pages.show', 'contact_us') }}" class="nav-link {{ request()->is('pages/contact_us') ? 'active' : '' }}">Contact</a>
                    
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="nav-link" style="color: var(--color-accent);">Admin Dashboard</a>
                        @else
                            <a href="{{ route('devotee.bookings.index') }}" class="nav-link {{ request()->routeIs('devotee.bookings.*') ? 'active' : '' }}">My Bookings</a>
                            <a href="{{ route('devotee.donations.index') }}" class="nav-link {{ request()->routeIs('devotee.donations.*') ? 'active' : '' }}">My Donations</a>
                            <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">Profile</a>
                        @endif
                        <a href="{{ route('logout') }}" class="btn btn-outline" style="min-block-size: unset; padding: 0.25rem 0.75rem;">Logout</a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary" style="min-block-size: unset; padding: 0.4rem 1rem;">Register</a>
                    @endauth

                    <!-- Theme Toggle Button -->
                    <button id="theme-toggle" class="btn btn-secondary" aria-label="Toggle Dark Mode" style="min-block-size: unset; padding: 0.4rem; border-radius: var(--radius-full); width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;">
                        <svg id="theme-toggle-dark-icon" class="hidden" xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M480-120q-150 0-255-105T120-480q0-150 105-255t255-105q14 0 27.5 1t26.5 3q-41 29-65.5 75.5T440-660q0 90 63 153t153 63q52 0 99-24.5t75-65.5q2 13 3 26.5t1 27.5q0 150-105 255T480-120Z"/></svg>
                        <svg id="theme-toggle-light-icon" class="hidden" xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M480-360q50 0 85-35t35-85q0-50-35-85t-85-35q-50 0-85 35t-35 85q0 50 35 85t85 35Zm0 80q-83 0-141.5-58.5T280-480q0-83 58.5-141.5T480-680q83 0 141.5 58.5T700-480q0 83-58.5 141.5T480-280ZM80-440h120v-80H80v80Zm680 0h120v-80H760v80ZM440-880h80v-120h-80v120Zm0 680h80v-120h-80v120ZM256-648l84 84 57-57-84-84-57 57Zm450 450l84 84 57-57-84-84-57 57Z"/></svg>
                    </button>
                </nav>
            </div>
        </header>

        <!-- Main Content Slot -->
        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-container">
                <div class="footer-section">
                    <h3>9JundUrga</h3>
                    <p>Connecting devotees to sacred temples. Book your darshan online and support temple preservation initiatives securely.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('temples.index') }}">Temples</a></li>
                        <li><a href="{{ route('festivals.index') }}">Our Festivals</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Support & Policies</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('pages.show', 'about_us') }}">About Us</a></li>
                        <li><a href="{{ route('pages.show', 'contact_us') }}">Contact Us</a></li>
                        <li><a href="{{ route('pages.show', 'privacy_policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.show', 'terms_of_service') }}">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Sacred Temple Administration. All rights reserved.</p>
                <p>Built with Laravel & SQLite</p>
            </div>
        </footer>
    </div>

    <!-- Theme Toggle Logic Script -->
    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const darkIcon = document.getElementById('theme-toggle-dark-icon');
        const lightIcon = document.getElementById('theme-toggle-light-icon');

        function updateIcons() {
            if (document.documentElement.getAttribute('data-theme') === 'dark') {
                darkIcon.style.display = 'none';
                lightIcon.style.display = 'block';
            } else {
                darkIcon.style.display = 'block';
                lightIcon.style.display = 'none';
            }
        }

        updateIcons();

        themeToggleBtn.addEventListener('click', function() {
            if (document.documentElement.getAttribute('data-theme') === 'dark') {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
            }
            updateIcons();
        });
    </script>
    @yield('scripts')
</body>
</html>
