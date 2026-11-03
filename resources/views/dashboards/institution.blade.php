@extends('layouts.dashboard-layout')

@section('title', 'Institution Dashboard')
@section('page-title', 'Institution Dashboard')

@section('content')
<div class="container py-4">
    <div class="row mb-4 g-3">
        <div class="col-md-6">
            <div class="card shadow-sm p-4 text-center border-0">
                <h5>My Students</h5>
                <p class="fs-2 fw-bold text-primary">{{ $totalStudents }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm p-4 text-center border-0">
                <h5>My Events</h5>
                <p class="fs-2 fw-bold text-success">{{ $totalEvents }}</p>
            </div>
        </div>
    </div>

    <div class="card shadow-sm p-4 border-0">
        <h4>Welcome, {{ Auth::user()->name }}</h4>
        <p class="text-muted">Manage your students, create and oversee events, and track your institution’s performance.</p>

        <div class="d-flex gap-3 mt-3">
            <a href="{{ route('institution.students.index') }}" class="btn btn-primary">
                <i class="fas fa-users me-2"></i> Manage Students
            </a>
            <a href="{{ route('institution.events.index') }}" class="btn btn-success">
                <i class="fas fa-calendar-alt me-2"></i> Manage Events
            </a>
        </div>
    </div>
</div>
@endsection
