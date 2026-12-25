@php
    $siteLogoUrl = !empty($settings['logo'])
        ? asset('storage/' . $settings['logo'])
        : asset('assets/images/1-01.png');
    $siteAlt = $settings['site_name'] ?? "SNEC Talents' Meet Edition 03";
@endphp

<div class="story-topbar">
    <a href="{{ route('home') }}" class="story-logo" aria-label="{{ $siteAlt }} Home">
        <img src="{{ $siteLogoUrl }}" alt="{{ $siteAlt }}">
    </a>

    <nav class="story-nav" aria-label="Primary navigation">
        <a href="{{ route('events.all') }}" class="{{ request()->routeIs('events.*') ? 'is-active' : '' }}">
            Events<svg viewBox="0 0 26 30" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round">
                <circle cx="13" cy="4.5" r="2.8" />
                <path d="m1 21 1.500-2.500L5 20.500M25 21l-1.500-2.500-2.500 2" />
            </svg>
        </a>
        <a href="{{ route('leaderboard.full') }}" class="{{ request()->routeIs('leaderboard.*') ? 'is-active' : '' }}">
            Leaderboard<svg viewBox="0 0 26 30" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round">
                <path d="M5 10c4-4 8-3 8 3 0-6 4-7 8-3M13 13c0 7 4 10 8 10M13 13c0 7-4 10-8 10" />
            </svg>
        </a>
        <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'is-active' : '' }}">
            Gallery<svg viewBox="0 0 26 30" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round">
                <circle cx="13" cy="4.5" r="2.8" />
                <path d="m1 21 1.500-2.500L5 20.500M25 21l-1.500-2.500-2.500 2" />
            </svg>
        </a>
        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="{{ request()->routeIs('login', 'register') ? 'is-active' : '' }}">
            {{ auth()->check() ? 'Dashboard' : 'Login' }}<svg viewBox="0 0 26 30" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round">
                <circle cx="13" cy="4.5" r="2.8" />
                <path d="m1 21 1.500-2.500L5 20.500M25 21l-1.500-2.500-2.500 2" />
            </svg>
        </a>
    </nav>

    <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false">
        <span></span><span></span><span></span>
    </button>
</div>

<div class="mob-nav" id="mobNav" aria-label="Mobile navigation">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">Home</a>
    <a href="{{ route('events.all') }}" class="{{ request()->routeIs('events.*') ? 'on' : '' }}">Events</a>
    <a href="{{ route('leaderboard.full') }}" class="{{ request()->routeIs('leaderboard.*') ? 'on' : '' }}">Leaderboard</a>
    <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'on' : '' }}">Gallery</a>
    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="{{ request()->routeIs('login', 'register') ? 'on' : '' }}">
        {{ auth()->check() ? 'Dashboard' : 'Login' }}
    </a>
</div>
