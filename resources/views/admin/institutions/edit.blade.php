@extends('layouts.dashboard-layout')

@section('title', 'Edit Institution')
@section('page-title', 'Edit Institution')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <form action="{{ route('admin.institutions.update', $institution) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Institution Name</label>
                    <input type="text" name="name" value="{{ $institution->name }}" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ $institution->email }}" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Address</label>
                    <textarea name="address" class="form-control" rows="3">{{ $institution->address }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Contact Number</label>
                    <input type="text" name="contact_number" value="{{ $institution->contact_number }}" class="form-control">
                </div>
            </div>
            

            {{-- Stream --}}
            <div class="mb-3">
                <label class="form-label">Stream</label>
                <select name="stream_id" class="form-control">
                    <option value="">-- Select Stream --</option>
                    @foreach($streams as $stream)
                        <option value="{{ $stream->id }}" {{ (old('stream_id', $institution->stream_id ?? '') == $stream->id) ? 'selected' : '' }}>{{ $stream->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">District</label>
                    <input type="text" name="district" class="form-control" value="{{ old('district', $institution->district ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Affiliation Number</label>
                    <input type="text" name="affiliation_number" class="form-control" value="{{ old('affiliation_number', $institution->affiliation_number ?? '') }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Postal Address</label>
                <textarea name="postal_address" class="form-control" rows="3">{{ old('postal_address', $institution->postal_address ?? '') }}</textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Principal Name</label>
                    <input type="text" name="principal_name" class="form-control" value="{{ old('principal_name', $institution->principal_name ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Principal Contact</label>
                    <input type="text" name="principal_contact" class="form-control" value="{{ old('principal_contact', $institution->principal_contact ?? '') }}">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Vice Principal Name</label>
                    <input type="text" name="vice_principal_name" class="form-control" value="{{ old('vice_principal_name', $institution->vice_principal_name ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Vice Principal Contact</label>
                    <input type="text" name="vice_principal_contact" class="form-control" value="{{ old('vice_principal_contact', $institution->vice_principal_contact ?? '') }}">
                </div>
            </div>

            <div class="row"></div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.institutions.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
                <button type="submit" class="btn btn-warning text-white">
                    <i class="fas fa-save me-2"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
