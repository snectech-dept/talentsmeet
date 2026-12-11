@extends('layouts.dashboard-layout')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <form action="{{ route('admin.points.update', $point) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name</label>
                <input type="text" name="point_category" class="form-control" 
                       value="{{ old('point_category', $point->point_category) }}" required>
            </div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">1st Place</label>
                    <input type="number" name="first" class="form-control" 
                           value="{{ old('first', $point->first) }}" min="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">2nd Place</label>
                    <input type="number" name="second" class="form-control" 
                           value="{{ old('second', $point->second) }}" min="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">3rd Place</label>
                    <input type="number" name="third" class="form-control" 
                           value="{{ old('third', $point->third) }}" min="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Participation</label>
                    <input type="number" name="participation" class="form-control" 
                           value="{{ old('participation', $point->participation) }}" min="0" required>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('admin.points.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
