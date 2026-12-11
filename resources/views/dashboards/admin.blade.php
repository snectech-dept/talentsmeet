@extends('layouts.dashboard-layout')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')
<div class="container py-4">
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card text-center shadow-sm p-4 border-0">
                <h5>Total Institutions</h5>
                <p class="fs-2 fw-bold text-primary">{{ $totalInstitutions }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm p-4 border-0">
                <h5>Total Students</h5>
                <p class="fs-2 fw-bold text-success">{{ $totalStudents }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm p-4 border-0">
                <h5>Total Events</h5>
                <p class="fs-2 fw-bold text-secondary">{{ $totalEvents }}</p>
            </div>
        </div>
    </div>

    <div class="card p-4 shadow-sm">
        <h5>Quick Links</h5>
        <a href="{{ route('admin.institutions.index') }}" class="btn btn-primary mt-3">
            <i class="fas fa-university me-2"></i> Manage Institutions
        </a>
        <a href="{{ route('admin.students.index') }}" class="btn btn-success mt-3">
            <i class="fas fa-users me-2"></i> Manage Students
        </a>
        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary mt-3">
            <i class="fas fa-calendar-alt me-2"></i> Manage Events
        </a>
    </div>
</div>
@endsection
