@extends('layouts.master')

@section('title', 'Stage Pass - ' . $student->name . ' | ' . $siteName)

@push('styles')
<style>
    .pass-card {
        max-width: 720px;
        margin: 0 auto;
        background: var(--cream);
        border: 3.5px solid var(--line);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 9px 0 -1px var(--paper), 0 9px 0 2px var(--line);
    }

    .pass-banner {
        background: linear-gradient(135deg, #1DB0A8 0%, #106E69 100%);
        color: #ffffff;
        padding: 22px 24px;
        border-bottom: 3.5px solid var(--line);
    }

    .student-avatar {
        width: 88px;
        height: 104px;
        object-fit: cover;
        border-radius: 12px;
        border: 3px solid var(--line);
        background: #ffffff;
    }

    .avatar-placeholder {
        width: 88px;
        height: 104px;
        border-radius: 12px;
        border: 3px solid var(--line);
        background: var(--ink);
        color: var(--gold);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
    }

    .chest-pill {
        display: inline-block;
        background: var(--gold);
        border: 2.5px solid var(--line);
        color: var(--ink);
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.85rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .info-grid {
        background: #ffffff;
        border: 2.5px solid var(--line);
        border-radius: 14px;
        padding: 14px 16px;
    }

    .info-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--teal-dark);
        font-weight: 700;
    }

    .info-value {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--ink);
    }

    .program-item {
        border: 2.5px solid var(--line);
        border-left: 7px solid var(--teal);
        border-radius: 12px;
        padding: 12px 14px;
        background: #ffffff;
    }
</style>
@endpush

@section('content')
<div class="container px-3">
    <div class="pass-card">
        <div class="pass-banner">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <div class="small text-uppercase opacity-90 fw-bold" style="letter-spacing: 0.14em;">{{ $siteName }}</div>
                    <h4 class="mb-0 fw-bold" style="font-family: 'Goudy Bookletter 1911', 'Sorts Mill Goudy', serif; letter-spacing: 0.02em;">
                        <i class="fas fa-id-badge me-2"></i>Official Stage Participant Pass
                    </h4>
                </div>
                <span class="story-badge">
                    <i class="fas fa-check-circle me-1 text-success"></i>Verified
                </span>
            </div>

            <div class="d-flex align-items-center gap-3">
                @if($student->profile_photo)
                    <img src="{{ asset('storage/' . $student->profile_photo) }}" alt="{{ $student->name }}"
                        class="student-avatar">
                @else
                    <div class="avatar-placeholder">
                        <i class="fas fa-user"></i>
                    </div>
                @endif
                <div>
                    <div class="chest-pill mb-2">
                        Chest No: {{ $student->chest_no ?? 'N/A' }}
                    </div>
                    <h4 class="fw-bold mb-1 text-uppercase">{{ $student->name }}</h4>
                    <div class="small opacity-90 fw-semibold">
                        Reg No: #{{ $student->id }} &bull; {{ $student->category?->name ?? 'General' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="p-4">
            {{-- Student Details --}}
            <div class="info-grid mb-4">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="info-label">Chest No (UID)</div>
                        <div class="info-value">{{ $student->chest_no ?? 'N/A' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-label">Section</div>
                        <div class="info-value">{{ $student->category?->name ?? 'N/A' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="info-label">Institution</div>
                        <div class="info-value">
                            @if($student->institution)
                                {{ $student->institution->code ? $student->institution->code . ' - ' : '' }}{{ $student->institution->name }}
                                @if($student->institution->stream?->name)
                                    <span class="text-muted fw-normal">({{ $student->institution->stream->name }})</span>
                                @endif
                            @else
                                N/A
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stage Programs --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 0.08em;">
                    <i class="fas fa-microphone-lines text-success me-2"></i>Registered Stage Programs
                </h6>
                <span class="story-badge">
                    {{ $stageParticipations->count() }} Program{{ $stageParticipations->count() === 1 ? '' : 's' }}
                </span>
            </div>

            @if($stageParticipations->isNotEmpty())
                <div class="d-flex flex-column gap-2">
                    @foreach($stageParticipations as $participation)
                        @php
                            $event = $participation->event;
                            $venues = $event?->venues?->pluck('name')->filter()->join(', ');
                        @endphp
                        <div class="program-item">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                <div>
                                    <div class="fw-bold">
                                        {{ $loop->iteration }}. {{ $event?->name ?? 'Unknown Event' }}
                                    </div>
                                    <div class="small text-muted mt-1 d-flex flex-wrap gap-3">
                                        @if($event?->date)
                                            <span><i class="far fa-calendar me-1"></i>{{ $event->date->format('d M Y') }}</span>
                                        @endif
                                        @if($event?->time)
                                            <span><i class="far fa-clock me-1"></i>{{ $event->time }}</span>
                                        @endif
                                        @if($venues)
                                            <span><i class="fas fa-location-dot me-1"></i>{{ $venues }}</span>
                                        @endif
                                        @if($participation->slot?->slot_no)
                                            <span class="text-primary fw-bold">
                                                <i class="fas fa-hashtag me-1"></i>Slot: {{ $participation->slot->slot_no }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                @if($participation->status)
                                    <span class="story-badge text-capitalize">
                                        {{ str_replace('_', ' ', $participation->status) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-warning mb-0">
                    <i class="fas fa-circle-info me-2"></i>No active stage programs registered for this student.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
