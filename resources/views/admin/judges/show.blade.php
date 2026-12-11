@extends('layouts.dashboard-layout')

@section('title', 'Judge Details')
@section('page-title', 'Judge Details')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <h4 class="text-primary mb-3">{{ $judge->name }}</h4>

        <table class="table table-bordered w-50">
            <tr>
                <th>Email</th>
                <td>{{ $judge->email }}</td>
            </tr>
            <tr>
                <th>Contact Number</th>
                <td>{{ $judge->contact_number ?? '—' }}</td>
            </tr>
            <tr>
                <th>Designation</th>
                <td>{{ $judge->designation ?? '—' }}</td>
            </tr>
            <tr>
                <th>Account Created</th>
                <td>{{ $judge->created_at->format('d M Y, h:i A') }}</td>
            </tr>
        </table>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('admin.judges.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back
            </a>
            <a href="{{ route('admin.judges.edit', $judge) }}" class="btn btn-warning text-white">
                <i class="fas fa-pen me-2"></i> Edit
            </a>
        </div>
    </div>
</div>
@endsection
