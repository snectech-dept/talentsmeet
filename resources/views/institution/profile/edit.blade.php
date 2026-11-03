@extends('layouts.dashboard-layout')

@section('title', 'Institution Profile')
@section('page-title', 'Institution Profile')

@section('content')
<div class="container mt-4">
    <div class="card p-4">
        <!-- <h4 class="mb-4 text-primary">Institution Profile Settings</h4> -->

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('institution.profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Institution Name</label>
                    <input type="text" name="name" value="{{ old('name', $institution->name) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $institution->email) }}" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number', $institution->contact_number) }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" value="{{ old('address', $institution->address) }}" class="form-control">
                </div>
            </div>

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

            <button type="submit" class="btn btn-gradient">Save Changes</button>
        </form>
    </div>
</div>
@endsection
