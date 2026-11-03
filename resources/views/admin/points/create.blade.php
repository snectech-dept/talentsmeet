@extends('layouts.dashboard-layout')

@section('title', 'Add Category')
@section('page-title', 'Add Category')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <form action="{{ route('admin.points.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name</label>
                <input type="text" name="point_category" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">1st Place</label>
                    <input type="number" name="first" class="form-control" value="10" min="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">2nd Place</label>
                    <input type="number" name="second" class="form-control" value="7" min="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">3rd Place</label>
                    <input type="number" name="third" class="form-control" value="5" min="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Participation</label>
                    <input type="number" name="participation" class="form-control" value="2" min="0" required>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('admin.points.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Back</a>
                <button type="submit" class="btn btn-gradient"><i class="fas fa-save me-2"></i> Save</button>
            </div>
        </form>
    </div>
</div>
@endsection
