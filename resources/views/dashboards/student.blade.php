@extends('layouts.dashboard-layout')

@section('title', 'Student Dashboard')
@section('page-title', 'Student Dashboard')

@section('content')
<div class="container py-4">
    {{-- Dashboard Summary Cards --}}
    <div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="card text-center shadow-sm p-4 border-0">
            <h5>Total Events</h5>
            <p class="fs-2 fw-bold text-primary">{{ $totalEvents ?? 0 }}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow-sm p-4 border-0">
            <h5>My Events</h5>
            <p class="fs-2 fw-bold text-success">{{ $myEvents ?? 0 }}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow-sm p-4 border-0">
            <h5>My Winnings</h5>
            <p class="fs-2 fw-bold text-warning">{{ $myWinnings ?? 0 }}</p>
        </div>
    </div>
</div>

</div>

    {{-- Welcome Section --}}
    <div class="card shadow-sm p-4 border-0">
        <h4>Welcome, {{ Auth::user()->name }}</h4>
        <p class="text-muted">
            Track your registered events, view achievements, and stay updated with Talents Meet 2025.
        </p>
    </div>
</div>
@endsection
