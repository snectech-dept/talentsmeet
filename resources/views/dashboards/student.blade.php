@extends('layouts.dashboard-layout')

@section('title', 'Student Dashboard')
@section('page-title', 'Student Dashboard')

@section('content')
    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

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

                {{-- Welcome & ID Card Download Section --}}
                <div class="card shadow-sm p-4 border-0">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Welcome, {{ Auth::user()->name }}</h4>
                            <p class="text-muted mb-0">
                                Track your registered events, view achievements, and stay updated with Talents Meet 2025.
                            </p>
                        </div>
                        @php
                            $idCardAvailable = \App\Models\Setting::isIdCardDownloadOpen();
                        @endphp
                        <div class="mt-3 mt-md-0">
                            @if($idCardAvailable)
                                <a href="{{ route('student.idCard.download') }}" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="fas fa-id-card me-2"></i> Download My ID Card
                                </a>
                            @else
                                <button class="btn btn-secondary btn-lg shadow-sm" disabled title="ID card download is currently closed by the admin">
                                    <i class="fas fa-lock me-2"></i> ID Card Download Closed
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
@endsection