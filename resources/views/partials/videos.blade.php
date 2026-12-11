<!-- ==================== Videos Section ==================== -->
<section id="videos" class="section py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <h2>Our Videos</h2>
            <p>Watch highlights, performances, and event moments from Talents Meet.</p>
        </div>

        <div class="video-grid" data-aos="fade-up" data-aos-delay="200">
            @foreach($videos as $video)
                <div class="video-item" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div class="video-wrapper">
                        @if($video->video_type === 'system')
                            <video controls autoplay muted loop>
                                <source src="{{ asset('storage/'.$video->video_path) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @else
                            <iframe
                                src="{{ str_replace('watch?v=', 'embed/', $video->youtube_url) }}?autoplay=1&mute=1"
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
    <a href="{{ route('videos') }}" class="btn">View All Videos</a>
</div>

    </div>
</section>



