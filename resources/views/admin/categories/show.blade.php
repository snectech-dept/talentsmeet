@extends('layouts.dashboard-layout')

@section('title', 'Section Details')
@section('page-title', 'Section Details')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <h4 class="text-primary mb-3">{{ $category->name }}</h4>

        <p><strong>Description:</strong> {{ $category->description ?? '—' }}</p>

        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary mt-3">Back</a>
    </div>
</div>
@endsection
