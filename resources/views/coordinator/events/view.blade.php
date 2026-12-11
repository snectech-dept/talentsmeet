@extends('layouts.dashboard-layout')

@section('title', $event->name)
@section('page-title', $event->name)

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">

        {{-- 🔹 Event Header --}}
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
                @case('result_published')
                    <span class="badge bg-success">Result Published</span>
                    @break
                @case('cancelled')
                    <span class="badge bg-danger">Cancelled</span>
                    @break
                @default
                    <span class="badge bg-light text-dark">Unknown</span>
            @endswitch
        </div>

        {{-- 🔹 Poster --}}
        @if($event->poster)
            <div class="mb-3 text-center">
                <img src="{{ asset('storage/' . $event->poster) }}" alt="Event Poster"
                    class="img-fluid rounded shadow-sm" style="max-height: 300px;">
            </div>
            <div class="mt-2 text-center">
                <a href="{{ asset('storage/' . $event->poster) }}" 
                download="{{ \Illuminate\Support\Str::slug($event->name) }}-poster.jpg" 
                class="btn btn-sm btn-gradient">
                    <i class="fas fa-download me-1"></i> Download Poster
                </a>
            </div>
        @endif
        <br>
        {{-- 🔹 Basic Info --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <p><strong>Category:</strong> {{ $event->pointsCategory->point_category ?? '—' }}</p>
                <p><strong>Section:</strong> 
                    @if($event->categories->count())
                        {{ $event->categories->pluck('name')->join(', ') }}
                    @else
                        —
                    @endif
                </p>
                <p><strong>Mode:</strong> {{ ucfirst($event->event_mode) }}</p>
                <p><strong>Points:</strong> 
                    {{ $event->pointsCategory->first ?? '—' }} (1st), 
                    {{ $event->pointsCategory->second ?? '—' }} (2nd), 
                    {{ $event->pointsCategory->third ?? '—' }} (3rd)
                </p>
            </div>
            <div class="col-md-6">
                <p><strong>Date:</strong> {{ optional($event->date)->format('d M Y') ?? '—' }}</p>
                <p><strong>Time:</strong> {{ $event->time ? \Carbon\Carbon::parse($event->time)->format('h:i A') : '—' }}</p>
                <p><strong>Duration:</strong> {{ $event->duration ?? '—' }}</p>
                <p><strong>Max Participants:</strong> {{ $event->max_participants ?? 'Unlimited' }}</p>
            </div>
        </div>

        {{-- 🔹 Description --}}
        <hr>
        <h5>Description</h5>
        <p>{{ $event->description ?? 'No description provided.' }}</p>

        {{-- 🔹 Rules --}}
        <hr>
        <h5>Rules</h5>
        <ul>
            @forelse($event->rules as $rule)
                <li>{{ $rule->rule }}</li>
            @empty
                <li>No rules defined.</li>
            @endforelse
        </ul>

        {{-- 🔹 Judges --}}
        <hr>
        <h5>Judges</h5>
        <ul>
            @forelse($event->judges as $judge)
                <li>
                    <strong>{{ $judge->name }}</strong>
                    @if($judge->designation)
                        — {{ $judge->contact_number ?? '' }} — {{ $judge->email }}
                    @endif
                </li>
            @empty
                <li>No judges assigned.</li>
            @endforelse
        </ul>
        <hr>
        <h5 class="text-secondary mt-4">Coordinators</h5>
        <ul>
            @forelse($event->coordinators as $coord)
                <li>
                    <strong>{{ $coord->name }}</strong> — {{ $coord->email ?? '' }}
                    @if($coord->contact_number) — {{ $coord->contact_number }} @endif
                </li>
            @empty
                <li>No coordinators assigned.</li>
            @endforelse
        </ul>

        {{-- 🔹 Venues --}}
        <hr>
        <h5>Venues</h5>
        <ul>
            @forelse($event->venues as $venue)
                <li>
                    <strong>{{ $venue->name }}</strong>
                    — {{ $venue->address ?? '—' }}
                    (Capacity: {{ $venue->capacity ?? 'N/A' }})
                </li>
            @empty
                <li>No venues defined.</li>
            @endforelse
        </ul>

        {{-- 🔹 Eligibility --}}
        <hr>
        <h5>Eligibility</h5>
        <ul>
            @forelse($event->eligibilities as $elig)
                <li><strong>{{ $elig->type }}</strong>: {{ $elig->details }}</li>
            @empty
                <li>No eligibility restrictions.</li>
            @endforelse
        </ul>

        {{-- 🔹 View Participants & Scan QR --}}
        <div class="mt-4 text-center d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('coordinator.events.show', $event) }}" class="btn btn-gradient btn-lg">
                <i class="fas fa-users me-2"></i> View Participants
            </a>
            <a href="{{ route('coordinator.events.scan', $event) }}" class="btn btn-success btn-lg text-white">
                <i class="fas fa-qrcode me-2"></i> Scan QR &amp; Spin Slot
            </a>
        </div>

        {{-- 🔹 Back Button --}}
        <div class="mt-4 text-end">
            <a href="{{ route('coordinator.events.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Events
            </a>
        </div>

    </div>
</div>
@endsection
