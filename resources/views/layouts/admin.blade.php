<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Temple Management System</title>
    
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
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar" aria-label="Admin Navigation Sidebar">
            <div class="admin-logo">
                9JundUrga Admin
            </div>
            <nav class="admin-nav" aria-label="Admin Section Menu">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.temples.index') }}" class="admin-nav-link {{ request()->routeIs('admin.temples.*') ? 'active' : '' }}">
                    Manage Temples
                </a>
                <a href="{{ route('admin.festivals.index') }}" class="admin-nav-link {{ request()->routeIs('admin.festivals.*') ? 'active' : '' }}">
                    Manage Festivals
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="admin-nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                    Darshan Bookings
                </a>
                <a href="{{ route('admin.donations.index') }}" class="admin-nav-link {{ request()->routeIs('admin.donations.*') ? 'active' : '' }}">
                    Donations & Receipts
                </a>
                <a href="{{ route('admin.devotees.index') }}" class="admin-nav-link {{ request()->routeIs('admin.devotees.*') ? 'active' : '' }}">
                    Registered Devotees
                </a>
                <a href="{{ route('admin.reports.index') }}" class="admin-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    Reports Panel
                </a>
                <a href="{{ route('admin.search.index') }}" class="admin-nav-link {{ request()->routeIs('admin.search.*') ? 'active' : '' }}">
                    Search Center
                </a>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.pages.index') }}" class="admin-nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                    Manage Pages
                </a>
                @endif
                <a href="{{ route('profile') }}" class="admin-nav-link">
                    Profile Settings
                </a>
                <a href="{{ route('home') }}" class="admin-nav-link" style="margin-top: auto; border-top: 1px solid var(--border-color); padding-top: var(--space-md);">
                    Devotee Portal
                </a>
                <a href="{{ route('logout') }}" class="admin-nav-link" style="color: var(--color-rejected-text);">
                    Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="admin-main">
            <!-- Header bar for dark mode toggle in admin -->
            <div style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: var(--space-lg); border-bottom: 1px solid var(--border-color); padding-bottom: var(--space-sm);">
                <span style="margin-right: auto; font-weight: 600; color: var(--text-secondary);">Welcome, {{ auth()->user()->name }}</span>
                
                <button id="theme-toggle" class="btn btn-secondary" aria-label="Toggle Dark Mode" style="min-block-size: unset; padding: 0.4rem; border-radius: var(--radius-full); width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;">
                    <svg id="theme-toggle-dark-icon" class="hidden" xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M480-120q-150 0-255-105T120-480q0-150 105-255t255-105q14 0 27.5 1t26.5 3q-41 29-65.5 75.5T440-660q0 90 63 153t153 63q52 0 99-24.5t75-65.5q2 13 3 26.5t1 27.5q0 150-105 255T480-120Z"/></svg>
                    <svg id="theme-toggle-light-icon" class="hidden" xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M480-360q50 0 85-35t35-85q0-50-35-85t-85-35q-50 0-85 35t-35 85q0 50 35 85t85 35Zm0 80q-83 0-141.5-58.5T280-480q0-83 58.5-141.5T480-680q83 0 141.5 58.5T700-480q0 83-58.5 141.5T480-280ZM80-440h120v-80H80v80Zm680 0h120v-80H760v80ZM440-880h80v-120h-80v120Zm0 680h80v-120h-80v120ZM256-648l84 84 57-57-84-84-57 57Zm450 450l84 84 57-57-84-84-57 57Z"/></svg>
                </button>
            </div>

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
