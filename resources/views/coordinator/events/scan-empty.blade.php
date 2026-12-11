@extends('layouts.dashboard-layout')

@section('title', 'Scan QR & Assign Slot')
@section('page-title', 'QR Scan & Slot Spinner')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0 p-5 text-center">
        <div class="mb-3 text-muted">
            <i class="fas fa-calendar-xmark fa-3x"></i>
        </div>
        <h5 class="fw-bold">No Events Assigned Yet</h5>
        <p class="text-muted mb-3">You do not have any events assigned to scan QR codes and assign slots.</p>
        <div>
            <a href="{{ route('coordinator.dashboard') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
