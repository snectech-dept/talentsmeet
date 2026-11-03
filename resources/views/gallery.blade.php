@extends('layouts.master')

@section('title', 'Gallery - Talents Meet 2025')

@section('content')

<section class="section" id="gallery" style="padding-top: 150px;">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>Gallery</h2>
            <p>Take a look at moments from previous editions of Talents Meet.</p>
        </div>
        
        <div class="gallery-grid">
            @foreach($galleries as $gallery)
                <div class="gallery-item" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}">
                    <div class="gallery-overlay">
                        <h4>{{ $gallery->title }}</h4>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: 30px;" data-aos="fade-up">
            <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
        </div>
    </div>
</section>

@endsection
