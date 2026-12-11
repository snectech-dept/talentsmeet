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
        <h4 class="mb-3 text-primary">Event: {{ $event->name }}</h4>

        <form method="POST" action="{{ route('institution.events.register', $event) }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Select Student</label>
                <select name="student_id" id="studentSelect" class="form-select" required>
                    <option value="">Search by name or reg no...</option>
                    @forelse($students as $student)
                        <option value="{{ $student->id }}" 
                            {{ in_array($student->id, $registeredStudentIds) ? 'disabled' : '' }}>
                            {{ $student->name }} ({{ $student->chest_no ?? 'ID:'.$student->id }})
                        </option>
                    @empty
                        <option value="">No eligible students found for this event.</option>
                    @endforelse
                </select>
            </div>

            <button class="btn btn-gradient">Register Student</button>
            <a href="{{ route('institution.events.show', $event) }}" class="btn btn-outline-secondary ms-2">Back</a>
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
