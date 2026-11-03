@extends('layouts.dashboard-layout')

@section('title', 'Edit Gallery Image')
@section('page-title', 'Edit Gallery Image')

@section('content')
<div class="container mt-4">

    <!-- Success / Error Messages -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li> 
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Edit Form Card -->
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Image Title -->
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">Image Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ $gallery->title }}" placeholder="Enter image title" required>
                </div>

                <!-- Replace Image -->
                <div class="mb-3">
                    <label for="image" class="form-label fw-bold">Replace Image <small class="text-muted">(optional)</small></label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                </div>

                <!-- Current Image Preview -->
                <div class="mb-3 text-center">
                    <label class="form-label fw-bold">Current Image</label>
                    <div class="border p-3 rounded bg-light d-inline-block">
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="img-fluid" style="max-height: 200px;">
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Back
                    </a>
                    <button type="submit" class="btn btn-gradient">
                        <i class="bi bi-check-circle"></i> Update Image
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
