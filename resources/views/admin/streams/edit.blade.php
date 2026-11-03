@extends('layouts.dashboard-layout')

@section('title', 'Edit Stream')
@section('page-title', 'Edit Stream')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <form action="{{ route('admin.streams.update', $stream) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Stream Name</label>
                <input type="text" name="name" class="form-control" required value="{{ old('name', $stream->name) }}">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.streams.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
                <button type="submit" class="btn btn-warning text-white">
                    <i class="fas fa-save me-2"></i> Update Stream
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
