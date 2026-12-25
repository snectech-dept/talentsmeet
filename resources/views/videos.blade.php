@extends('layouts.master')

@section('title', "Videos - SNEC Talents' Meet 2026")

@push('styles')
<style>
    .story-video-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 22px;
    }

    .story-video-card {
        background: var(--cream);
        border: 3.5px solid var(--line);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 0 -1px var(--paper), 0 8px 0 2px var(--line);
    }

    .story-video-frame {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        background: #092f49;
        border-bottom: 3px solid var(--line);
    }

    .story-video-frame video,
    .story-video-frame iframe {
        width: 100%;
        height: 100%;
        display: block;
        border: 0;
        object-fit: cover;
    }

    .story-video-title {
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
        <div class="story-eyebrow">Stage Highlights</div>
        <h1 class="story-heading">Our Videos</h1>
        <p class="story-lead">Watch performances and special moments from Talents' Meet.</p>
    </div>

    @if($videos->isEmpty())
        <div class="story-card text-center py-5">
            <p class="mb-0 fw-bold text-muted">No videos uploaded yet.</p>
        </div>
    @else
        <div class="story-video-grid">
            @foreach($videos as $video)
                <div class="story-video-card">
                    <div class="story-video-frame">
                        @if($video->video_type === 'system')
                            <video controls preload="metadata">
                                <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                            </video>
                        @else
                            <iframe src="{{ $video->youtube_url }}?autoplay=0&mute=0"
                                allow="autoplay; encrypted-media" allowfullscreen>
                            </iframe>
                        @endif
                    </div>
                    <div class="story-video-title">{{ $video->title }}</div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
        <a href="{{ route('home') }}" class="story-pill story-pill-cream">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
        <a href="{{ route('gallery') }}" class="story-pill">
            <i class="fas fa-images"></i> Photo Gallery
        </a>
    </div>
</div>
@endsection
