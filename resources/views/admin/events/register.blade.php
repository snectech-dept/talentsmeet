@extends('layouts.dashboard-layout')

@section('title', 'Register Students')
@section('page-title', 'Register Student for ' . $event->name)

@section('content')
    <div class="container py-4">

        {{-- ✅ Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>{{ session('error') }}</div>
        @elseif(session('info'))
            <div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>{{ session('info') }}</div>
        @endif

        <div class="card p-4 shadow-sm">
            <h4 class="mb-3 text-primary">
                Event: {{ $event->name }}
            </h4>

            <p class="text-muted mb-3">
                Allowed Sections:
                <strong>{{ $event->categories->pluck('name')->join(', ') ?: 'None' }}</strong>
            </p>

            <form method="POST" action="{{ route('admin.events.register', $event) }}">
                @csrf

                {{-- ✅ Student Dropdown --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Select Student</label>
                    <select name="student_id" id="studentSelect" class="form-select" required>
                        <option value="">Search student...</option>

                        @foreach($students as $student)
                            @php
                                $isRegistered = in_array($student->id, $registeredStudentIds);
                                $isEligible = $event->isStudentEligible($student);
                                $limitError = null;
                                $canRegister = $student->canRegisterForEvent($event, $limitError)
                                    && !$event->hasReachedMaxParticipantsForStudent($student, $limitError);
                            @endphp

                            <option value="{{ $student->id }}" {{ $isRegistered || !$isEligible || !$canRegister ? 'disabled' : '' }}>
                                {{ $student->chest_no }} - {{ $student->name }}
                                ({{ $student->institution->name ?? 'No Institution' }})
                                — {{ $student->category->name ?? 'No Category' }}
                                @if($isRegistered)
                                    [Already Registered]
                                @elseif(!$isEligible)
                                    [Not Eligible]
                                @elseif(!$canRegister)
                                    [{{ $limitError }}]
                                @endif
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted d-block mt-1">
                        <span class="text-danger fw-semibold">[Not Eligible]</span> students belong to a section not allowed
                        for this event.<br>
                        <span class="text-secondary fw-semibold">[Already Registered]</span> students cannot be added again.
                    </small>
                </div>

                {{-- ✅ Action Buttons --}}
                <button class="btn btn-gradient">Register Student</button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary ms-2">Back</a>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new TomSelect("#studentSelect", {
                create: false,
                sortField: { field: "text", direction: "asc" },
                searchField: ["text"],
                placeholder: "Type student name or institution..."
            });
        });
    </script>
@endsection