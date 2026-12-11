@extends('layouts.dashboard-layout')

@section('title', 'Add Section')
@section('page-title', 'Add New Section')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Section Name</label>
                <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Description (optional)</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3 form-check form-switch">
                <input type="checkbox" name="is_starred" id="is_starred" value="1" class="form-check-input" {{ old('is_starred') ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="is_starred">
                    &#9733; Starred Section <small class="text-muted">(Admin only: allows separate max participants count in events)</small>
                </label>
            </div>

            <button type="submit" class="btn btn-gradient">Create Section</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
