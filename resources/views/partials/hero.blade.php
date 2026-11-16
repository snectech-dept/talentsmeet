@php
    $heroActive = !isset($settings['section_hero_active']) ? true : ($settings['section_hero_active'] === '1');
@endphp

@if($heroActive)
    @php
        $heroBg = !empty($settings['hero_image']) ? asset('storage/' . $settings['hero_image']) : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80';
        $heroMobileBg = !empty($settings['hero_mobile_image']) ? asset('storage/' . $settings['hero_mobile_image']) : asset('assets/images/WebPhone.jpg');
    @endphp
    <style>
        .hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), url('{{ $heroBg }}');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
        }

        /* Mobile screens and small screens: use WebPhone.jpg with darker overlay / decreased image opacity */
        @media (max-width: 768px),
        (max-width: 991.98px) and (orientation: portrait) {
            .hero {
                background-image: linear-gradient(rgba(0, 0, 0, 0.72), rgba(0, 0, 0, 0.72)), url('{{ $heroMobileBg }}') !important;
                background-size: cover !important;
                background-position: center top !important;
                background-repeat: no-repeat !important;
            }
        }
    </style>
    <section class="hero" id="home" data-aos="fade-in" data-aos-duration="1200">
        <div class="container">
            <div class="hero-content">
                <h1 class="fw-bold" data-aos="fade-up" data-aos-delay="200">
                    {{ $settings['hero_title'] ?? 'SNEC Talents Meet 2025' }}
                </h1>
                <p data-aos="fade-up" data-aos-delay="300">
                    {{ $settings['hero_subtitle'] ?? 'Realizing the Best - A Platform for Young Talents to Shine' }}
                </p>

                <div class="countdown" data-aos="fade-up" data-aos-delay="400" id="countdown">
                    <div class="countdown-item">
                        <div class="countdown-number" id="days">00</div>
                        <div class="countdown-label">Days</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number" id="hours">00</div>
                        <div class="countdown-label">Hours</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number" id="minutes">00</div>
                        <div class="countdown-label">Minutes</div>
                    </div>
                    <div class="countdown-item">
                        <div class="countdown-number" id="seconds">00</div>
                        <div class="countdown-label">Seconds</div>
                    </div>
                </div>

                <a href="{{ $settings['hero_cta_link'] ?? '#events' }}" class="btn" data-aos="fade-up"
                    data-aos-delay="500">{{ $settings['hero_cta_text'] ?? 'Explore Events' }}</a>
            </div>
        </div>
    </section>

    <script>
        // Countdown script — uses server-provided hero_date (ISO string)
        (function () {
            const heroDateRaw = {!! json_encode($settings['hero_date'] ?? null) !!};
            if (!heroDateRaw) {
                // hide countdown if no date provided
                const c = document.getElementById('countdown');
                if (c) c.style.display = 'none';
                return;
            }

            // attempt to parse the server-stored date
            let eventDate = new Date(heroDateRaw).getTime();
            if (isNaN(eventDate)) {
                // fallback: attempt to parse as 'Y-m-d H:i:s' (server local)
                eventDate = new Date(heroDateRaw.replace(' ', 'T')).getTime();
            }

            function updateCountdown() {
                const now = new Date().getTime();
                const distance = eventDate - now;

                if (distance <= 0) {
                    const countdownContainer = document.getElementById('countdown');
                    if (countdownContainer) countdownContainer.style.display = 'none';
                    clearInterval(window._countdownInterval);
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById('days').innerText = String(days).padStart(2, '0');
                document.getElementById('hours').innerText = String(hours).padStart(2, '0');
                document.getElementById('minutes').innerText = String(minutes).padStart(2, '0');
                document.getElementById('seconds').innerText = String(seconds).padStart(2, '0');
            }

            window._countdownInterval = setInterval(updateCountdown, 1000);
            updateCountdown();
        })();
    </script>
@endif