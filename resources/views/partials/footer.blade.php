@php
    // Footer usually shown, but keep ability to hide via contact/sections
    $footerText = $settings['footer_text'] ?? 'Talents Meet 2025';
@endphp

<!-- Footer -->
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-column" data-aos="fade-up" data-aos-delay="100">
                <h3>{{ $footerText }}</h3>
                <p>Where Creativity Meets Opportunity - A Platform for Young Talents to Shine</p>
                <div class="social-links">
                    @if(!empty($settings['facebook']))
                        <a href="{{ $settings['facebook'] }}" target="_blank" class="text-white mx-2"><i class="fab fa-facebook"></i></a>
                    @endif
                    @if(!empty($settings['twitter']))
                        <a href="{{ $settings['twitter'] }}" target="_blank" class="text-white mx-2"><i class="fab fa-youtube"></i></a>
                    @endif
                    @if(!empty($settings['instagram']))
                        <a href="{{ $settings['instagram'] }}" target="_blank" class="text-white mx-2"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if(empty($settings['facebook']) && empty($settings['twitter']) && empty($settings['instagram']))
                        {{-- placeholders --}}
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    @endif
                </div>
            </div>

            <div class="footer-column" data-aos="fade-up" data-aos-delay="300">
                <h3>Contact</h3>
                <div class="contact-details">
                    <div>
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:{{ $settings['contact_phone'] ?? '+91 9876543210' }}">{{ $settings['contact_phone'] ?? '+91 9876543210' }}</a>
                    </div>
                    <div>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:{{ $settings['contact_email'] ?? 'info@talentsmeet.com' }}">{{ $settings['contact_email'] ?? 'info@talentsmeet.com' }}</a>
                    </div>
                </div>
            </div>

            <div class="footer-column" data-aos="fade-up" data-aos-delay="200">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ route('events.all') }}">Events</a></li>
                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    <li><a href="{{ route('videos') }}">Videos</a></li>
                    <li><a href="{{ route('leaderboard.full') }}">Leaderboard</a></li>
                </ul>
            </div>
        </div>

        <div class="copyright">
            <p>&copy; {{ date('Y') }} {{ $footerText }}. All Rights Reserved.</p>
        </div>
    </div>
</footer>
