@extends('layouts.dashboard-layout')

@section('title', 'Institution Details')
@section('page-title', 'Institution Details')

@section('content')
    <div class="container py-4">
        <div class="card p-4 shadow-sm">
            <div class="mb-3">
                <strong>Email:</strong> {{ $institution->email }}
            </div>
            <div class="mb-3">
                <strong>Address:</strong> {{ $institution->address }}
            </div>
            <div class="mb-3">
                <strong>Contact Number:</strong> {{ $institution->contact_number }}
            </div>
            <div class="mb-3">
                <strong>Stream:</strong> {{ $institution->stream?->name ?? '-' }}
            </div>
            <div class="mb-3">
                <strong>District:</strong> {{ $institution->district ?? '-' }}
            </div>
            <div class="mb-3">
                <strong>Affiliation Number:</strong> {{ $institution->affiliation_number ?? '-' }}
            </div>
            <div class="mb-3">
                <strong>Postal Address:</strong> {{ $institution->postal_address ?? '-' }}
            </div>
            <div class="mb-3">
                <strong>Principal:</strong> {{ $institution->principal_name ?? '-' }} |
                {{ $institution->principal_contact ?? '-' }}
            </div>
            <div class="mb-3">
                <strong>Vice Principal:</strong> {{ $institution->vice_principal_name ?? '-' }} |
                {{ $institution->vice_principal_contact ?? '-' }}
            </div>
            <div class="mb-3">
                <strong>Office Incharge:</strong> {{ $institution->office_incharge_name ?? '-' }} |
                {{ $institution->office_incharge_contact ?? '-' }}
            </div>

            <div class="mb-3">
                <strong>Status:</strong>
                @if($institution->is_approved)
                    <span class="badge bg-success">Approved</span>
                @else
                    <span class="badge bg-danger">Pending</span>
                @endif
            </div>

            <hr>

            <h4 class="fw-semibold mt-4 mb-3">Students</h4>
            @if($institution->students->count())
                <ul class="list-group">
                    @foreach($institution->students as $student)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $student->name }}
                            <span class="text-muted">{{ $student->email }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">No students linked to this institution.</p>
            @endif

            <div class="mt-4 d-flex gap-2">
                <a href="{{ route('admin.institutions.attendanceSheet', $institution) }}" class="btn btn-primary">
                    <i class="fas fa-file-signature me-1"></i> Download Attendance Sheet
                </a>
                <a href="{{ route('admin.institutions.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
            </div>
        </div>
    </div>
@endsection