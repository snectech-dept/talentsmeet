@extends('layouts.dashboard-layout')

@section('title', 'Edit Coordinator')
@section('page-title', 'Edit Coordinator')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <form method="POST" action="{{ route('admin.coordinators.update', $coordinator) }}">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $coordinator->name) }}" required>
                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $coordinator->email) }}" required>
                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Contact Number</label>
                <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number', $coordinator->contact_number) }}">
                @error('contact_number') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Designation</label>
                <input type="text" name="designation" class="form-control" value="{{ old('designation', $coordinator->designation) }}">
                @error('designation') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <hr>
            <h6 class="text-muted mb-3">Change Password (optional)</h6>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.coordinators.index') }}" class="btn btn-outline-secondary">Back</a>
                <button type="submit" class="btn btn-gradient">Update Coordinator</button>
            </div>
        </form>
    </div>
</div>
@endsection
