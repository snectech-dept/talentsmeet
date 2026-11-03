@extends('layouts.dashboard-layout')
@section('title', 'Judge Dashboard')
@section('page-title', 'Judge Dashboard')

@section('content')
<div class="container py-4">

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm text-center p-4 border-0">
                <h6 class="text-muted">Total Assigned Events</h6>
                <h2 class="fw-bold text-primary">{{ $totalAssigned ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm text-center p-4 border-0">
                <h6 class="text-muted">Upcoming Events</h6>
                <h2 class="fw-bold text-success">{{ $upcomingAssigned ?? 0 }}</h2>
            </div>
        </div>
    </div>

    {{-- Upcoming Events Table --}}
    <div class="card shadow-sm p-4">
        <h4 class="mb-3">Welcome, {{ Auth::user()->name }}</h4>
        <p class="text-muted">Below are the upcoming events assigned to you for judging:</p>

        @if($assignedEvents->isEmpty())
            <p class="text-muted text-center">No upcoming events assigned yet.</p>
        @else
            <div class="table-responsive mt-3">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Event Name</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignedEvents as $index => $event)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><a href="{{ route('judge.events.view', $event->id) }}" class="text-decoration-none">{{ $event->name ?? '—' }}</a></td>
                                <td>@if($event->categories->count())
                                {{ $event->categories->pluck('name')->join(', ') }}
                            @else
                                —
                            @endif</td>
                                <td>{{ $event->date ? $event->date->format('d M Y') : '—' }}</td>
                                <td>
                                    <a href="{{ route('judge.events.show', $event->id) }}" class="btn btn-sm btn-primary">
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