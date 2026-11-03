@php
    $aboutActive = !isset($settings['section_about_active']) ? true : ($settings['section_about_active'] === '1');
@endphp

@if($aboutActive)
<section class="section" id="about">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>About The Event</h2>
            <p class="subtitle">{{ $settings['about_intro'] ?? 'Talents Meet 2025 is a premier inter-collegiate festival that brings together the brightest minds and most talented individuals from across the region.' }}</p>
        </div>

        <div class="about-content">
            <div class="about-text" data-aos="fade-up" data-aos-delay="200">
                <div class="text-highlight">
                    <p>{{ $settings['about_highlight'] ?? ($settings['about_intro'] ?? '') }}</p>
                </div>

                <div class="feature-grid-single-row">
                    @php
                        $features = [];
                        if(!empty($settings['about_features'])) {
                            $features = json_decode($settings['about_features'], true);
                            if(!is_array($features)) {
                                $features = explode('|', $settings['about_features']);
                            }
                        }
                        // fallback default features
                        $defaultFeatures = ['Stage Events','Off-Stage Events','Zonal Events','Inter-Zonal'];
                        $features = array_pad($features, 4, null);
                    @endphp

                    @for($i=0;$i<4;$i++)
                        <div class="feature-card" data-aos="zoom-in" data-aos-delay="{{ 300 + ($i * 50) }}">
                            <div class="feature-icon-wrapper">
                                <div class="feature-icon">
                                    @php
                                        $icons = ['fas fa-microphone-alt','fas fa-paint-brush','fas fa-calendar-alt','fas fa-trophy'];
                                    @endphp
                                    <i class="{{ $icons[$i] }}"></i>
                                </div>
                                <div class="icon-bg"></div>
                            </div>
                            <h3>{{ $features[$i] ?: $defaultFeatures[$i] }}</h3>
                            <div class="feature-number">{{ str_pad($i+1,2,'0',STR_PAD_LEFT) }}</div>
                        </div>
                    @endfor
                </div>

                <div class="stats-row">
                    <div class="stat-column">
                        <div class="stat-content">
                            <div class="stat-icon">
                                <i class="fas fa-microphone-alt"></i>
                            </div>
                            <div class="stat-number" data-count="{{ $totalEvents ?? 0 }}">0</div>
                            <div class="stat-label">Competitions</div>
                        </div>
                    </div>

                    <div class="stat-column">
                        <div class="stat-content">
                            <div class="stat-icon">
                                <i class="fas fa-university"></i>
                            </div>
                            <div class="stat-number" data-count="{{ $totalInstitutions ?? 0 }}">0</div>
                            <div class="stat-label">Institutions</div>
                        </div>
                    </div>
                </div>

                <div class="about-banners-enhanced">
                    <div class="banner-enhanced" data-aos="fade-right" data-aos-delay="550">
                        <div class="banner-visual">
                            <div class="banner-icon-large">
                                <i class="fas fa-award"></i>
                            </div>
                            <div class="banner-graphic"></div>
                        </div>
                        <div class="banner-content-enhanced">
                            <h3>Recognition & Awards</h3>
                            <p>{{ $settings['about_recognition'] ?? 'Outstanding performers receive certificates, special awards, and championship titles' }}</p>
                            <ul class="feature-list">
                                <li><i class="fas fa-star"></i> Talent of the Meet</li>
                                <li><i class="fas fa-star"></i> Nalimul Allam Award</li>
                                <li><i class="fas fa-star"></i> College Championship</li>
                                <li><i class="fas fa-star"></i> Special Category Awards</li>
                            </ul>
                        </div>
                    </div>

                    <div class="banner-enhanced" data-aos="fade-left" data-aos-delay="600">
                        <div class="banner-content-enhanced">
                            <h3>Community & Growth</h3>
                            <p>{{ $settings['about_community'] ?? 'Connect with talented peers and enhance your skills through healthy competition' }}</p>
                            <ul class="feature-list">
                                <li><i class="fas fa-users"></i> Networking opportunities</li>
                                <li><i class="fas fa-globe"></i> Cultural exchange</li>
                                <li><i class="fas fa-handshake"></i> Collaborative projects</li>
                                <li><i class="fas fa-chart-line"></i> Leadership development</li>
                            </ul>
                        </div>
                        <div class="banner-visual">
                            <div class="banner-icon-large">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="banner-graphic"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif



<script>
// Simple counter animation for stats
document.addEventListener('DOMContentLoaded', function() {
    const statNumbers = document.querySelectorAll('.stat-number');
    
    statNumbers.forEach(stat => {
        const target = parseInt(stat.getAttribute('data-count'));
        const duration = 2000; // 2 seconds
        const step = target / (duration / 16);
        
        let current = 0;
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            stat.textContent = Math.floor(current);
        }, 16);
    });
});

</script>