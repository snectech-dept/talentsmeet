@extends('layouts.master')

@section('title', 'Videos - Talents Meet 2025')

@section('content')

<section id="videos" class="section" style="padding-top: 150px;">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>Our Videos</h2>
            <p>Watch highlights and performances from Talents Meet.</p>
        </div>

        <div class="video-grid">
            @foreach($videos as $video)
                <div class="video-item" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div class="video-wrapper">
                        @if($video->video_type === 'system')
                            <video controls autoplay muted loop>
                                <source src="{{ asset('storage/'.$video->video_path) }}" type="video/mp4">
                            </video>
                        @else
                            <iframe src="{{ $video->youtube_url }}?autoplay=0&mute=0"
                                    frameborder="0"
                                    allow="autoplay; encrypted-media"
                                    allowfullscreen>
                            </iframe>
                        @endif
                    </div>
                    <h4>{{ $video->title }}</h4>
                </div>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: 30px;" data-aos="fade-up">
            <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
        </div>
    </div>
</section>

@endsection
