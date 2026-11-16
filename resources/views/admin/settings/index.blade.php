@extends('layouts.dashboard-layout')
@section('title', 'Website Settings')
@section('page-title', 'Website Settings')
@section('content')
    <div class="card p-4 shadow">
        <!-- <h2>Website Settings</h2> -->

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <ul class="nav nav-tabs mb-4" id="settingsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general"
                        type="button">General</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="registration-tab" data-bs-toggle="tab" data-bs-target="#registration"
                        type="button">
                        <i class="fas fa-toggle-on me-1 text-primary"></i> Event Registration & ID Cards
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="hero-tab" data-bs-toggle="tab" data-bs-target="#hero" type="button">Hero /
                        Countdown</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="about-tab" data-bs-toggle="tab" data-bs-target="#about"
                        type="button">About</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="footer-tab" data-bs-toggle="tab" data-bs-target="#footer"
                        type="button">Footer / Contact</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="visibility-tab" data-bs-toggle="tab" data-bs-target="#visibility"
                        type="button">Sections Visibility</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo"
                        type="button">SEO</button>
                </li>
            </ul>

            <div class="tab-content">

                <!-- GENERAL -->
                <div class="tab-pane fade show active" id="general">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Site Name</label>
                            <input class="form-control" name="site_name"
                                value="{{ old('site_name', $settings['site_name'] ?? '') }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Header Text (displayed beside logo)</label>
                            <input class="form-control" name="header_text"
                                value="{{ old('header_text', $settings['header_text'] ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Logo (recommended height: 70px)</label>
                            <input type="file" name="logo" class="form-control">
                            @if(!empty($settings['logo']))
                                <img src="{{ asset('storage/' . $settings['logo']) }}" width="140" class="mt-2">
                            @endif
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Favicon (ico/png)</label>
                            <input type="file" name="favicon" class="form-control">
                            @if(!empty($settings['favicon']))
                                <img src="{{ asset('storage/' . $settings['favicon']) }}" width="32" class="mt-2">
                            @endif
                        </div>
                    </div>
                </div>

                <!-- EVENT REGISTRATION -->
                <div class="tab-pane fade" id="registration">
                    <div class="mb-4">
                        <h5 class="fw-bold mb-1 text-dark">Event Registration Controls</h5>
                        <p class="text-muted small">Control whether institutions and students can register for events. Use
                            separate toggles for Stage and Non-Stage events. When a toggle is turned OFF, registration is
                            locked.</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border shadow-sm h-100 p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark">
                                            <i class="fas fa-theater-masks me-2 text-info"></i>Stage Events Registration
                                        </h6>
                                        <p class="text-muted small mb-0">Allow institutions and students to register for
                                            stage events.</p>
                                    </div>
                                    <div class="form-check form-switch fs-4 ms-3">
                                        <input class="form-check-input" type="checkbox" name="stage_registration_active"
                                            id="s_stage_reg" {{ (isset($settings['stage_registration_active']) && $settings['stage_registration_active'] === '0') ? '' : 'checked' }}>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card border shadow-sm h-100 p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark">
                                            <i class="fas fa-palette me-2 text-warning"></i>Non-Stage Events Registration
                                        </h6>
                                        <p class="text-muted small mb-0">Allow institutions and students to register for
                                            non-stage events.</p>
                                    </div>
                                    <div class="form-check form-switch fs-4 ms-3">
                                        <input class="form-check-input" type="checkbox" name="non_stage_registration_active"
                                            id="s_non_stage_reg" {{ (isset($settings['non_stage_registration_active']) && $settings['non_stage_registration_active'] === '0') ? '' : 'checked' }}>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-2">
                            <hr>
                            <h5 class="fw-bold mb-1 text-dark">Student ID Card Downloads</h5>
                            <p class="text-muted small">Control whether students and institutions are allowed to download
                                student ID cards.</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card border shadow-sm h-100 p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark">
                                            <i class="fas fa-id-card me-2 text-primary"></i>ID Card Download
                                        </h6>
                                        <p class="text-muted small mb-0">Allow students and institutions to download
                                            participant ID cards.</p>
                                    </div>
                                    <div class="form-check form-switch fs-4 ms-3">
                                        <input class="form-check-input" type="checkbox" name="id_card_download_active"
                                            id="s_id_card_download" {{ (isset($settings['id_card_download_active']) && $settings['id_card_download_active'] === '0') ? '' : 'checked' }}>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HERO -->
                <div class="tab-pane fade" id="hero">
                    <div class="mb-3">
                        <label>Hero Title</label>
                        <input class="form-control" name="hero_title"
                            value="{{ old('hero_title', $settings['hero_title'] ?? 'SNEC Talents Meet 2025') }}">
                    </div>

                    <div class="mb-3">
                        <label>Hero Subtitle</label>
                        <textarea class="form-control"
                            name="hero_subtitle">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? 'Realizing the Best - A Platform for Young Talents to Shine') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>CTA Text</label>
                            <input class="form-control" name="hero_cta_text"
                                value="{{ old('hero_cta_text', $settings['hero_cta_text'] ?? 'Explore Events') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>CTA Link (internal or external)</label>
                            <input class="form-control" name="hero_cta_link"
                                value="{{ old('hero_cta_link', $settings['hero_cta_link'] ?? '#events') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Countdown Date (date & time)</label>
                        <input type="datetime-local" class="form-control" name="hero_date"
                            value="{{ old('hero_date', isset($settings['hero_date']) ? \Carbon\Carbon::parse($settings['hero_date'])->format('Y-m-d\TH:i') : '') }}">
                        <small class="text-muted">Set the date/time for the hero countdown (server timezone).</small>
                    </div>
                    <div class="mb-3">
                        <label>Hero Desktop Background Image (recommended 1920x1080)</label>
                        <input type="file" name="hero_image" class="form-control">
                        @if(!empty($settings['hero_image']))
                            <img src="{{ asset('storage/' . $settings['hero_image']) }}" width="200" class="mt-2 rounded">
                        @endif
                    </div>

                    <div class="mb-3">
                        <label>Hero Mobile Background Image (for mobile and small screens)</label>
                        <input type="file" name="hero_mobile_image" class="form-control">
                        @if(!empty($settings['hero_mobile_image']))
                            <img src="{{ asset('storage/' . $settings['hero_mobile_image']) }}" width="120"
                                class="mt-2 rounded d-block">
                        @else
                            <div class="mt-2">
                                <small class="text-muted d-block">Default active:
                                    <code>assets/images/WebPhone.jpg</code></small>
                                <img src="{{ asset('assets/images/WebPhone.jpg') }}" width="100"
                                    class="mt-1 d-block rounded border">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- ABOUT -->
                <div class="tab-pane fade" id="about">
                    <div class="mb-3">
                        <label>About Intro (short)</label>
                        <textarea class="form-control"
                            name="about_intro">{{ old('about_intro', $settings['about_intro'] ?? 'Talents Meet is a premier inter-collegiate festival...') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>About Highlight Text</label>
                        <input class="form-control" name="about_highlight"
                            value="{{ old('about_highlight', $settings['about_highlight'] ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label>Feature Items (up to 4) â€” fill each and leave blank to skip</label>
                        @php
                            $features = old('about_features', $settings['about_features'] ?? []);
                            if (!is_array($features)) {
                                $features = json_decode($features, true) ?: [];
                            }
                        @endphp
                        <div class="row">
                            @for($i = 0; $i < 4; $i++)
                                <div class="col-md-6 mb-2">
                                    <input class="form-control" name="about_features[]" value="{{ $features[$i] ?? '' }}"
                                        placeholder="Feature {{ $i + 1 }}">
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Recognition & Awards (short list / paragraph)</label>
                        <textarea class="form-control"
                            name="about_recognition">{{ old('about_recognition', $settings['about_recognition'] ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Community & Growth (short list / paragraph)</label>
                        <textarea class="form-control"
                            name="about_community">{{ old('about_community', $settings['about_community'] ?? '') }}</textarea>
                    </div>
                </div>

                <!-- FOOTER -->
                <div class="tab-pane fade" id="footer">
                    <div class="mb-3">
                        <label>Footer Text (heading)</label>
                        <input class="form-control" name="footer_text"
                            value="{{ old('footer_text', $settings['footer_text'] ?? 'Talents Meet 2025') }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Contact Email</label>
                            <input type="email" class="form-control" name="contact_email"
                                value="{{ old('contact_email', $settings['contact_email'] ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Contact Phone</label>
                            <input class="form-control" name="contact_phone"
                                value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Facebook URL</label>
                        <input type="url" class="form-control" name="facebook"
                            value="{{ old('facebook', $settings['facebook'] ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label>YouTube URL</label>
                        <input type="url" class="form-control" name="twitter"
                            value="{{ old('twitter', $settings['twitter'] ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label>Instagram URL</label>
                        <input type="url" class="form-control" name="instagram"
                            value="{{ old('instagram', $settings['instagram'] ?? '') }}">
                    </div>
                </div>

                <!-- VISIBILITY -->
                <div class="tab-pane fade" id="visibility">
                    <p>Toggle which front-end sections are visible. Uncheck to hide from the public site.</p>
                    @php
                        $toggle = function ($key) use ($settings) {
                            return (isset($settings[$key]) && $settings[$key] === '0') ? false : true;
                        };
                    @endphp

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="section_hero_active" id="s_hero" {{ $toggle('section_hero_active') ? 'checked' : '' }}>
                        <label class="form-check-label" for="s_hero">Hero Section</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="section_about_active" id="s_about" {{ $toggle('section_about_active') ? 'checked' : '' }}>
                        <label class="form-check-label" for="s_about">About Section</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="section_events_active" id="s_events" {{ $toggle('section_events_active') ? 'checked' : '' }}>
                        <label class="form-check-label" for="s_events">Events Section</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="section_leaderboard_active" id="s_leaderboard"
                            {{ $toggle('section_leaderboard_active') ? 'checked' : '' }}>
                        <label class="form-check-label" for="s_leaderboard">Leaderboard</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="section_gallery_active" id="s_gallery" {{ $toggle('section_gallery_active') ? 'checked' : '' }}>
                        <label class="form-check-label" for="s_gallery">Gallery</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="section_videos_active" id="s_videos" {{ $toggle('section_videos_active') ? 'checked' : '' }}>
                        <label class="form-check-label" for="s_videos">Videos</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="section_faq_active" id="s_faq" {{ $toggle('section_faq_active') ? 'checked' : '' }}>
                        <label class="form-check-label" for="s_faq">FAQ</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="section_contact_active" id="s_contact" {{ $toggle('section_contact_active') ? 'checked' : '' }}>
                        <label class="form-check-label" for="s_contact">Contact</label>
                    </div>
                </div>

                <!-- SEO -->
                <div class="tab-pane fade" id="seo">
                    <div class="mb-3">
                        <label>Meta Title</label>
                        <input class="form-control" name="meta_title"
                            value="{{ old('meta_title', $settings['meta_title'] ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label>Meta Description</label>
                        <textarea class="form-control"
                            name="meta_description">{{ old('meta_description', $settings['meta_description'] ?? '') }}</textarea>
                    </div>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-gradient">Save Settings</button>
            </div>
        </form>
    </div>
@endsection