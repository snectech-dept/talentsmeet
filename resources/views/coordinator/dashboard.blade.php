@extends('layouts.dashboard-layout')

@section('title', 'Coordinator Dashboard')
@section('page-title', 'Welcome, ' . Auth::user()->name)

@section('content')
<div class="container py-4">

    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm text-center p-3 border-0">
                <h6 class="text-muted">Total Assigned Events</h6>
                <h2 class="fw-bold text-primary">{{ $totalAssigned ?? 0 }}</h2>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm text-center p-3 border-0">
                <h6 class="text-muted">Upcoming Assigned Events</h6>
                <h2 class="fw-bold text-success">{{ $upcomingAssigned ?? 0 }}</h2>
            </div>
        </div>
    </div>

    {{-- Upcoming Assigned Events Table --}}
    <div class="card p-3 shadow-sm">
        <h5 class="fw-bold mb-3">Upcoming Assigned Events</h5>

        @if($upcomingEvents->isEmpty())
            <p class="text-muted text-center">No upcoming events assigned yet.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Event Name</th>
                            <th>Section</th>
                            <th>Date</th>
                            <th>Mode</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($upcomingEvents as $index => $event)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <a href="{{ route('coordinator.events.view', $event->id) }}" class="text-decoration-none">
                                        {{ $event->name }}
                                    </a>
                                </td>
                                <td>@if($event->categories->count())
                                    {{ $event->categories->pluck('name')->join(', ') }}
                                @else
                                    —
                                @endif</td>
                                <td>{{ $event->date ? $event->date->format('d M Y') : '—' }}</td>
                                <td>{{ ucfirst($event->event_mode ?? 'N/A') }}</td>
                                <td>
                                    <a href="{{ route('coordinator.events.show', $event->id) }}" class="btn btn-sm btn-primary">
                                        View Participants
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new DataTable('.table', {
        responsive: true,
        order: [[0, 'asc']],
        pageLength: 10
    });
});
</script>
@endsection
