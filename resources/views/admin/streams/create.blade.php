@extends('layouts.dashboard-layout')

@section('title', 'Add Stream')
@section('page-title', 'Add Stream')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <form action="{{ route('admin.streams.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Stream Name</label>
                <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.streams.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Create Stream
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
