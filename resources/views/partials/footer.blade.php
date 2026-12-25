@php
    $footerText = $settings['footer_text'] ?? \App\Models\Setting::get('footer_text', "SNEC Talents' Meet • Edition 03");
@endphp

<footer class="story-footer">
    <div class="beach-footer-wave" aria-hidden="true">
        <svg viewBox="0 0 1600 90" preserveAspectRatio="none">
            <defs>
                <linearGradient id="storyWetSand" x2="0" y2="1">
                    <stop stop-color="#f7ce88" />
                    <stop offset="0.7" stop-color="#ffe6ab" />
                </linearGradient>
                <path id="storyTideline"
                    d="M-10 38 Q120 14 260 40 T540 35 T840 34 T1120 29 T1400 42 Q1510 56 1610 26 V95 H-10Z" />
            </defs>
            <use href="#storyTideline" fill="#57d6d5" transform="translate(0 -12)" opacity="0.75" />
            <use href="#storyTideline" fill="url(#storyWetSand)" stroke="#fffdf1" stroke-width="6" />
        </svg>
    </div>

    <div class="story-footer-bar">
        <div class="story-footer-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('events.all') }}">Events</a>
            <a href="{{ route('leaderboard.live') }}">Live Leaderboard</a>
            <a href="{{ route('leaderboard.full') }}">Full Leaderboard</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('videos') }}">Videos</a>
        </div>
        <div class="story-footer-copy">
            &copy; {{ date('Y') }} {{ $footerText }}
        </div>
    </div>
</footer>
