@extends('layouts.dashboard-layout')

@section('title', 'Add Institution')
@section('page-title', 'Add Institution')

@section('content')
<div class="container mt-4">
    <div class="card p-4 shadow-sm">
        @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <h4 class="mb-4 text-primary">Add New Institution</h4>

        <form method="POST" action="{{ route('admin.institutions.store') }}">
            @csrf

            {{-- Institution Basic Info --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Institution Name</label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                </div>
            </div>

            {{-- Address and Contact --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}">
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
                    <label class="form-label">District</label>
                    <input type="text" name="district" class="form-control" value="{{ old('district', $institution->district ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Affiliation Number</label>
                    <input type="text" name="affiliation_number" class="form-control" value="{{ old('affiliation_number', $institution->affiliation_number ?? '') }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Postal Address</label>
                <textarea name="postal_address" class="form-control" rows="3">{{ old('postal_address', $institution->postal_address ?? '') }}</textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Principal Name</label>
                    <input type="text" name="principal_name" class="form-control" value="{{ old('principal_name', $institution->principal_name ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Principal Contact</label>
                    <input type="text" name="principal_contact" class="form-control" value="{{ old('principal_contact', $institution->principal_contact ?? '') }}">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Vice Principal Name</label>
                    <input type="text" name="vice_principal_name" class="form-control" value="{{ old('vice_principal_name', $institution->vice_principal_name ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Vice Principal Contact</label>
                    <input type="text" name="vice_principal_contact" class="form-control" value="{{ old('vice_principal_contact', $institution->vice_principal_contact ?? '') }}">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Office Incharge Name</label>
                    <input type="text" name="office_incharge_name" class="form-control" value="{{ old('office_incharge_name', $institution->office_incharge_name ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Office Incharge Contact</label>
                    <input type="text" name="office_incharge_contact" class="form-control" value="{{ old('office_incharge_contact', $institution->office_incharge_contact ?? '') }}">
                </div>
            </div>

            {{-- Password Section --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.institutions.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Cancel
                </a>
                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Create Institution
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
