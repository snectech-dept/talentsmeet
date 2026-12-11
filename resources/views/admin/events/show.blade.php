@extends('layouts.dashboard-layout')

@section('title', $event->name)
@section('page-title', 'Event Details')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="text-primary mb-0">{{ $event->name }}</h3>
            @switch($event->status)
                @case('upcoming')
                    <span class="badge bg-info text-dark">Upcoming</span>
                    @break

                @case('ongoing')
                    <span class="badge bg-primary">Ongoing</span>
                    @break

                @case('completed')
                    <span class="badge bg-secondary">Completed</span>
                    @break
                @case('cancelled')
                    <span class="badge bg-danger">Cancelled</span>      
                    @break
                @case('result_published')
                    <span class="badge bg-success">Result Published</span>
                    @break

                @default
                    <span class="badge bg-light text-dark">Unknown</span>
            @endswitch

        </div>

        @if($event->poster)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $event->poster) }}" alt="Event Poster" class="img-fluid rounded" style="max-height: 250px;">
            </div>
            <div class="mt-2">
                <a href="{{ asset('storage/' . $event->poster) }}" 
                download="{{ \Illuminate\Support\Str::slug($event->name) }}-poster.jpg" 
                class="btn btn-sm btn-gradient">
                    <i class="fas fa-download me-1"></i> Download Poster
                </a>
            </div>
        @endif
        <br>
        <p><strong>Category:</strong> {{ $event->pointsCategory->point_category ?? '-' }}</p>
        <p><strong>Section:</strong> @if($event->categories->count())
                            {{ $event->categories->pluck('name')->join(', ') }}
                        @else
                            -
                        @endif</p>
        <p><strong>Date:</strong> {{ $event->date ? $event->date->format('d M Y') : '-' }}</p>
        <p><strong>Time:</strong> {{ $event->time ? \Carbon\Carbon::parse($event->time)->format('h:i A') : '-' }}</p>
        @if($event->categories->isEmpty() || $event->hasNormalSection())
            <p><strong>Max Participants (Normal Section):</strong> {{ $event->max_participants ?? 'Unlimited' }}</p>
        @endif
        @if($event->hasStarredSection())
            <p><strong>Max Participants (&#9733; Starred Section):</strong> {{ $event->starred_max_participants ?? 'Unlimited' }}</p>
        @endif
        <p><strong>Duration:</strong> {{ $event->duration ?? '-' }}</p>
        <p><strong>Description:</strong><br>{{ $event->description ?? '-' }}</p>
        <p><strong>Event Mode:</strong> {{ ucfirst($event->event_mode) }}</p>
        <p><strong>Points:</strong> {{ $event->pointsCategory->first ?? '-' }} (First) {{ $event->pointsCategory->second ?? '-' }} (Second) {{ $event->pointsCategory->third ?? '-' }} (Third)</p>
        

        <hr>
        <h5 class="text-secondary">Rules</h5>
        <ul>
            @forelse($event->rules as $rule)
                <li>{{ $rule->rule }}</li>
            @empty
                <li>No rules defined.</li>
            @endforelse
        </ul>

        <h5 class="text-secondary mt-4">Judges</h5>
        <ul>
            @forelse($event->judges as $judge)
                <li><strong>{{ $judge->name }}</strong> - {{ $judge->designation }}</li>
            @empty
                <li>No judges assigned.</li>
            @endforelse
        </ul>
        <h5 class="text-secondary mt-4">Coordinators</h5>
        <ul>
            @forelse($event->coordinators as $coord)
                <li>
                    <strong>{{ $coord->name }}</strong> - {{ $coord->email ?? '' }}
                    @if($coord->contact_number) - {{ $coord->contact_number }} @endif
                </li>
            @empty
                <li>No coordinators assigned.</li>
            @endforelse
        </ul>

        <h5 class="text-secondary mt-4">Venues</h5>
        <ul>
            @forelse($event->venues as $venue)
                <li>{{ $venue->name }} - {{ $venue->address ?? '' }} (Capacity: {{ $venue->capacity ?? '-' }})</li>
            @empty
                <li>No venues defined.</li>
            @endforelse
        </ul>

        <h5 class="text-secondary mt-4">Eligibility</h5>
        <ul>
            @forelse($event->eligibilities as $elig)
                <li><strong>{{ $elig->type }}</strong>: {{ $elig->details }}</li>
            @empty
                <li>No eligibility restrictions.</li>
            @endforelse
        </ul>

        <div class="mt-4 d-flex justify-content-between">
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back
            </a>
            <x-print-button />
            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-gradient">
                <i class="fas fa-pen me-2"></i> Edit
            </a>
        </div>
    </div>
</div>
@endsection
