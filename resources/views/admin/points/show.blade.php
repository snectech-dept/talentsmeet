@extends('layouts.dashboard-layout')

@section('title', 'Category Details')
@section('page-title', 'Category Details')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <h4 class="text-primary">{{ $pointsMaster->point_category }}</h4>
        <hr>

        <table class="table table-bordered w-50">
            <tr>
                <th>1st Place</th>
                <td>{{ $pointsMaster->first }}</td>
            </tr>
            <tr>
                <th>2nd Place</th>
                <td>{{ $pointsMaster->second }}</td>
            </tr>
            <tr>
                <th>3rd Place</th>
                <td>{{ $pointsMaster->third }}</td>
            </tr>
            <tr>
                <th>Participation</th>
                <td>{{ $pointsMaster->participation }}</td>
            </tr>
        </table>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.points.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Back</a>
            <a href="{{ route('admin.points.edit', $pointsMaster) }}" class="btn btn-warning text-white"><i class="fas fa-edit me-2"></i> Edit</a>
        </div>
    </div>
</div>
@endsection
