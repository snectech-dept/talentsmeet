@extends('layouts.master')

@section('title', 'All Events - Talents Meet 2025')

@section('content')
<section class="section" style="padding: 150px 0;">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>All Events</h2>
            <p>List of all events with their section, mode, and category.</p>
        </div>

        <div class="table-responsive" data-aos="fade-up">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Section</th>
                        <th>Mode</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $event->name }}</td>
                        <td>
                            {{ $event->pointsCategory?->point_category ?? '—' }}
                        </td>
                        <td>
                            @if($event->categories->count())
                                {{ $event->categories->pluck('name')->join(', ') }}
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $event->event_mode ?? 'N/A' }}</td>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
