@extends('layouts.dashboard-layout')

@section('title', 'Edit Profile')
@section('page-title', 'My Profile')

@section('content')
<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
    @endif

    <div class="card p-4 shadow-sm">
        <form method="POST" action="{{ route('coordinator.profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Contact Number</label>
                    <input type="text" name="contact_number" class="form-control"
                        value="{{ old('contact_number', auth()->user()->coordinatorAccount->contact_number ?? '') }}">
                    @error('contact_number') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Designation</label>
                    <input type="text" name="designation" class="form-control"
                        value="{{ old('designation', auth()->user()->coordinatorAccount->designation ?? '') }}">
                    @error('designation') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <hr>
            <h6 class="fw-semibold mb-3">Change Password (optional)</h6>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control">
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('coordinator.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Update Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
