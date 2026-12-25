@extends('layouts.master')

@section('title', "All Events - SNEC Talents' Meet 2026")

@section('content')
<div class="container">
    <div class="story-page-head">
        <div class="story-eyebrow">Competition Schedule &amp; Categories</div>
        <h1 class="story-heading">All Events</h1>
        <p class="story-lead">Explore every stage and non-stage competition with its category and section.</p>
    </div>

    <div class="story-table-wrap">
        <table class="table table-hover align-middle text-center story-table">
            <thead>
                <tr>
                    <th style="width: 7%;">#</th>
                    <th class="text-start ps-3">Event Name</th>
                    <th>Category</th>
                    <th>Section</th>
                    <th>Mode</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-start ps-3 fw-bold">{{ $event->name }}</td>
                        <td>{{ $event->pointsCategory?->point_category ?? '—' }}</td>
                        <td>
                            @if($event->categories->count())
                                {{ $event->categories->pluck('name')->join(', ') }}
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if($event->event_mode)
                                <span class="story-badge">{{ ucfirst($event->event_mode) }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted py-4">No events available yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
        <a href="{{ route('home') }}" class="story-pill story-pill-cream">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
        <a href="{{ route('leaderboard.full') }}" class="story-pill">
            <i class="fas fa-trophy"></i> Leaderboard
        </a>
    </div>
</div>
@endsection
