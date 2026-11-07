<!-- Events Section -->
<section class="section events" id="events">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>Events & Competitions</h2>
            <p>Explore our diverse range of stage and non-stage events that cater to various talents and interests.</p>
        </div>

        <div class="events-wrapper" style="position: relative;">
            <div class="event-nav prev" id="eventPrev">
                <i class="fas fa-chevron-left"></i>
            </div>

            <div class="events-container" id="eventsContainer">
                @foreach($events as $event)
                    <div class="event-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                        <div class="event-image d-flex align-items-center justify-content-center p-3"
                            style="background: #f8fafc; height: 180px;">
                            <img src="{{ asset('assets/images/1-01.png') }}" alt="{{ $event->name }}"
                            style="max-height: 120px; max-width: 80%; width: auto; height: auto; object-fit: contain
                            !important;">
                        </div>
                        <div class="event-details">
                            <h3>{{ $event->name }}</h3>
                            <p></p>
                            <p>Section: @if($event->categories->count())
                                {{ $event->categories->pluck('name')->join(', ') }}
                            @else
                                    —
                                @endif
                            </p>
                            <p>Mode: {{ $event->event_mode ?? 'N/A' }}</p>
                            <!-- <div class="event-meta">
                                        <span><i class="far fa-calendar"></i> {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}</span>
                                        <span><i class="fas fa-map-marker-alt"></i> {{ $event->venue ?? 'Venue TBD' }}</span>
                                    </div> -->
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="event-nav next" id="eventNext">
                <i class="fas fa-chevron-right"></i>
            </div>
        </div>

        <!-- <div style="text-align: center; margin-top: 30px;" data-aos="fade-up">
            <a href="{{ route('events.download') }}" class="btn">Download All Events</a>
        </div> -->

        <div style="text-align: center; margin-top: 30px;" data-aos="fade-up">
            <a href="{{ route('events.all') }}" class="btn">View All Events</a>
        </div>

    </div>
</section>