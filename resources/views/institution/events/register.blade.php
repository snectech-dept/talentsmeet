@extends('layouts.dashboard-layout')

@section('title', 'Register Students')
@section('page-title', 'Register Student for ' . $event->name)

@section('content')
    <div class="container py-4">

        {{-- ✅ Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show"><i
                    class="fas fa-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button></div>
        @elseif(session('error'))
            <div class="alert alert-danger alert-dismissible fade show"><i
                    class="fas fa-times-circle me-2"></i>{{ session('error') }}<button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button></div>
        @elseif(session('info'))
            <div class="alert alert-info alert-dismissible fade show"><i
                    class="fas fa-info-circle me-2"></i>{{ session('info') }}<button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button></div>
        @endif

        @if(!$event->isModeRegistrationOpen())
            <div class="alert alert-warning mb-3">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Registration for <strong>{{ ucfirst($event->event_mode) }}</strong> events is currently closed by the
                administrator.
            </div>
        @endif

        <div class="card p-4 shadow-sm">
            <h4 class="mb-3 text-primary">Event: {{ $event->name }}</h4>

            <form method="POST" action="{{ route('institution.events.register', $event) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Select Student</label>
                    <select name="student_id" id="studentSelect" class="form-select" required {{ !$event->isModeRegistrationOpen() ? 'disabled' : '' }}>
                        <option value="">Search by name or reg no...</option>
                        @forelse($students as $student)
                            @php
                                $isRegistered = in_array($student->id, $registeredStudentIds);
                                $limitError = null;
                                $canRegister = $student->canRegisterForEvent($event, $limitError)
                                    && !$event->hasReachedMaxParticipantsForStudent($student, $limitError);
                            @endphp
                            <option value="{{ $student->id }}" {{ $isRegistered || !$canRegister ? 'disabled' : '' }}>
                                {{ $student->name }}
                                ({{ $student->chest_no ?? 'ID:' . $student->id }}){{ $student->category ? ' — ' . $student->category->name : '' }}@if($isRegistered)
                                [Already Registered]@elseif(!$canRegister) [{{ $limitError }}]@endif
                            </option>
                        @empty
                            <option value="">No eligible students found for this event.</option>
                        @endforelse
                    </select>
                </div>

                @if($event->isModeRegistrationOpen())
                    <button class="btn btn-gradient">Register Student</button>
                @else
                    <button class="btn btn-secondary" disabled>Registration Closed</button>
                @endif
                <a href="{{ route('institution.events.show', $event) }}" class="btn btn-outline-secondary ms-2">Back</a>
                <a href="{{ route('institution.events.index') }}" class="btn btn-outline-primary ms-2">
                    <i class="fas fa-list me-1"></i> Events List
                </a>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    {{-- ✅ Include TomSelect --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new TomSelect("#studentSelect", {
                create: false,
                sortField: { field: "text", direction: "asc" },
                searchField: ["text"], // allows search by text (name + reg no)
                placeholder: "Type student name or reg no..."
            });
        });
    </script>
@endsection