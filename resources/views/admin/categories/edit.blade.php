@extends('layouts.dashboard-layout')

@section('title', 'Edit Section')
@section('page-title', 'Edit Section')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Section Name</label>
                <input type="text" name="name" class="form-control" required value="{{ old('name', $category->name) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="mb-3 form-check form-switch">
                <input type="checkbox" name="is_starred" id="is_starred" value="1" class="form-check-input" {{ old('is_starred', $category->is_starred) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="is_starred">
                    &#9733; Starred Section <small class="text-muted">(Admin only: allows separate max participants count in events)</small>
                </label>
            </div>

            <button type="submit" class="btn btn-gradient">Update Section</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
