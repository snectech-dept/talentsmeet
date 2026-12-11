@extends('layouts.dashboard-layout')

@section('title', 'Student Profile')
@section('page-title', 'My Profile')

@section('content')
<div class="container mt-4">
    <div class="card p-4 shadow-sm">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="row mb-3">
                <div class="col-md-6 text-center">
                    <label class="form-label d-block fw-bold">Profile Photo</label>
                    <div class="mb-2">
                        @if($studentProfile && $studentProfile->profile_photo)
                            <img src="{{ asset('storage/'.$studentProfile->profile_photo) }}" alt="Profile Photo" width="100" class="rounded-circle border">
                        @else
                            <div class="d-flex justify-content-center align-items-center bg-light rounded-circle border" 
                                style="width: 100px; height: 100px;">
                                <i class="fas fa-user text-secondary" style="font-size: 48px;"></i>
                            </div>

                        @endif
                    </div>
                    <input type="file" name="profile_photo" class="form-control">
                    <small class="text-muted">Max 2MB, JPG/PNG only</small>
                </div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $studentProfile->phone ?? '') }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Chest No</label>
                    <input type="text" name="chest_no" value="{{ old('chest_no', $studentProfile->chest_no ?? '') }}" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Section</label>
                    <select name="category_id" class="form-select">
                        <option value="">Select Section</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $studentProfile->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>


            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-gradient">Save Changes</button>
        </form>
    </div>
</div>
@endsection
