@extends('layouts.dashboard-layout')

@section('title', $event->name)
@section('page-title', $event->name)

@section('content')
<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card p-4 shadow-sm">

        {{-- 🔹 Header --}}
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
                <p><strong>Section:</strong> @if($event->categories->count())
                    {{ $event->categories->pluck('name')->join(', ') }}
                @else
                    —
                @endif</p>
                <p><strong>Event Mode:</strong> {{ ucfirst($event->event_mode) }}</p>
                <p><strong>Points:</strong>
                    @if($event->pointsCategory)
                        1st: {{ $event->pointsCategory->first ?? '—' }},
                        2nd: {{ $event->pointsCategory->second ?? '—' }},
                        3rd: {{ $event->pointsCategory->third ?? '—' }}
                    @else
                        —
                    @endif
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
                        — {{ $judge->designation }}
                    @endif
                </li>
            @empty
                <li>No judges assigned.</li>
            @endforelse
        </ul>
        <hr>
        <h5>Coordinators</h5>
        <ul>
            @forelse($event->coordinators as $coord)
                <li>
                    {{ $coord->name }}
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

        {{-- 🔹 Participants --}}
        <hr>
        <h5>Participants</h5>
        <p>Total Registered from Your Institution: <strong>{{ $registeredCount }}</strong></p>

        @if(!$event->isModeRegistrationOpen())
            <div class="alert alert-warning mb-0">
                <i class="fas fa-lock me-2"></i> Registration for <strong>{{ ucfirst($event->event_mode) }}</strong> events is currently closed by the administrator.
            </div>
        @endif

        {{-- 🔹 Actions --}}
        <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('institution.events.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Events
                </a>
                @if($registeredCount > 0)
                    <a href="{{ route('institution.events.participations', ['event_id' => $event->id]) }}" 
                    class="btn btn-outline-primary">
                        <i class="fas fa-users me-2"></i> View Registered Students
                    </a>
                @endif
            </div>

            @if($event->status === 'upcoming')
                @if($event->isModeRegistrationOpen())
                    <a href="{{ route('institution.events.registerForm', $event) }}" class="btn btn-gradient">
                        <i class="fas fa-user-plus me-2"></i> Register Student
                    </a>
                @else
                    <button class="btn btn-secondary" disabled>
                        <i class="fas fa-ban me-2"></i> Registration Closed ({{ ucfirst($event->event_mode) }})
                    </button>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
