@extends('layouts.master')

@section('title', "Gallery - SNEC Talents' Meet 2026")

@push('styles')
<style>
    .story-gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 22px;
    }

    .story-gallery-card {
        background: var(--cream);
        border: 3.5px solid var(--line);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 0 -1px var(--paper), 0 8px 0 2px var(--line);
        transition: transform 0.22s, box-shadow 0.22s;
    }

    .story-gallery-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 11px 0 -1px var(--paper), 0 11px 0 2px var(--line);
    }

    .story-gallery-thumb {
        width: 100%;
        height: 220px;
        object-fit: cover;
        display: block;
        border-bottom: 3px solid var(--line);
    }

    .story-gallery-caption {
        padding: 13px 16px;
        font-family: "Goudy Bookletter 1911", "Sorts Mill Goudy", serif;
        font-size: 20px;
        line-height: 1.2;
        color: var(--ink);
        text-align: center;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="story-page-head">
        <div class="story-eyebrow">Captured Moments</div>
        <h1 class="story-heading">Gallery</h1>
        <p class="story-lead">Highlights and memories from SNEC Talents' Meet.</p>
    </div>

    @if($galleries->isEmpty())
        <div class="story-card text-center py-5">
            <p class="mb-0 fw-bold text-muted">No gallery photos uploaded yet.</p>
        </div>
    @else
        <div class="story-gallery-grid">
            @foreach($galleries as $gallery)
                <div class="story-gallery-card">
                    <img class="story-gallery-thumb" src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}">
                    <div class="story-gallery-caption">{{ $gallery->title }}</div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
        <a href="{{ route('home') }}" class="story-pill story-pill-cream">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
        <a href="{{ route('videos') }}" class="story-pill">
            <i class="fas fa-video"></i> Watch Videos
        </a>
    </div>
</div>
@endsection
