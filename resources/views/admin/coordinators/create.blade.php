@extends('layouts.dashboard-layout')

@section('title', 'Add Coordinator')
@section('page-title', 'Add New Coordinator')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <form method="POST" action="{{ route('admin.coordinators.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Contact Number</label>
                <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}">
                @error('contact_number') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Designation</label>
                <input type="text" name="designation" class="form-control" value="{{ old('designation') }}">
                @error('designation') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control">
                    @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.coordinators.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-gradient">Save Coordinator</button>
            </div>
        </form>
    </div>
</div>
@endsection
