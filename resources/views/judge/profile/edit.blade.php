@extends('layouts.dashboard-layout')
@section('title', 'Judge Profile')
@section('page-title', 'Profile Settings')

@section('content')
<div class="container mt-4">
    <div class="card p-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('judge.profile.update') }}">
            @csrf @method('PATCH')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Name</label>
                    <input type="text" name="name" value="{{ old('name', $judge->name) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $judge->email) }}" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Contact Number</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number', $judge->contact_number) }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Designation</label>
                    <input type="text" name="designation" value="{{ old('designation', $judge->designation) }}" class="form-control">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>New Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-gradient">Save Changes</button>
        </form>
    </div>
</div>
@endsection
