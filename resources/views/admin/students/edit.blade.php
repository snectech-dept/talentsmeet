@extends('layouts.dashboard-layout')

@section('title', 'Edit Student')
@section('page-title', 'Edit Student')

@section('content')
    <div class="container mt-4">
        <div class="card p-4">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <!-- <h4 class="mb-4 text-primary">Edit Student</h4> -->

            <form method="POST" action="{{ route('admin.students.update', $student->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $student->email) }}"
                            required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $student->phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Profile Photo <small class="text-muted">(Optional)</small></label>
                        <input type="file" name="profile_photo" class="form-control">
                        @if(isset($student) && $student->profile_photo)
                            <img src="{{ asset('storage/' . $student->profile_photo) }}" alt="Profile Photo" class="mt-2"
                                width="80">
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Chest No (UID) <span class="text-danger">*</span></label>
                        <input type="text" name="chest_no" class="form-control" required
                            placeholder="Enter Chest No (UID)"
                            value="{{ old('chest_no', $student->chest_no ?? '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Institution <span class="text-danger">*</span></label>
                        <select name="institution_id" class="form-select" required>
                            @foreach($institutions as $institution)
                                <option value="{{ $institution->id }}" {{ $student->institution_id == $institution->id ? 'selected' : '' }}>
                                    {{ $institution->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Select Section <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Select Section --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $student->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-gradient">Update Student</button>
                <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection