<header>
    @php
        $showHeader = !isset($settings['section_hero_active']) || $settings['section_hero_active'] === '1' || true; // header normally always visible
    @endphp

    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold text-gradient logo-text" href="{{ route('home') }}">
                    <img src="{{ isset($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('assets/images/logo.png') }}" alt="Logo" height="70">
                    <span class="ms-2">{{ $settings['header_text'] ?? '' }}</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                  <ul class="navbar-nav ms-auto mb-2 mb-lg-0 navlinks">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('events.all') }}">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('leaderboard.full') }}">Leaderboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('gallery') }}">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('videos') }}">Videos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact">Contact</a></li>
                  </ul>

                  <div class="d-flex ms-lg-3 mt-2 mt-lg-0">
                    <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                  </div>
                </div>
            </div>
        </nav>
    </div>
</header>
