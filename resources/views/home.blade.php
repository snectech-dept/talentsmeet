@extends('layouts.master')

@section('title', 'Talents Meet 2025')

@section('content')
    @include('partials.hero')
    @include('partials.about')
    @if(!isset($settings['section_events_active']) || $settings['section_events_active'] === '1')
        @include('partials.events')
    @endif

    @if(!isset($settings['section_leaderboard_active']) || $settings['section_leaderboard_active'] === '1')
        @include('partials.leaderboard')
    @endif

    @if(!isset($settings['section_gallery_active']) || $settings['section_gallery_active'] === '1')
        @include('partials.gallery')
    @endif

    @if(!isset($settings['section_videos_active']) || $settings['section_videos_active'] === '1')
        @include('partials.videos')
    @endif

    @if(!isset($settings['section_faq_active']) || $settings['section_faq_active'] === '1')
        @include('partials.faq')
    @endif

    @if(!isset($settings['section_contact_active']) || $settings['section_contact_active'] === '1')
        @include('partials.contact')
    @endif

@endsection
