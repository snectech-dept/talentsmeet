@extends('layouts.dashboard-layout')

@section('title', 'Results')

@section('content')
<div class="container py-4">

    {{-- Filters --}}
    <div class="card shadow-sm p-3">
        <form method="GET" class="row g-3 mb-3">
            {{-- Points Category --}}
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select name="points_master_id" class="form-select">
                    <option value="">All</option>
                    @foreach($pointsCategories as $pc)
                        <option value="{{ $pc->id }}" {{ request('points_master_id') == $pc->id ? 'selected' : '' }}>
                            {{ $pc->point_category }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Event Category --}}
            <div class="col-md-3">
                <label class="form-label">Section</label>
                <select name="category_id" class="form-select">
                    <option value="">All</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Event --}}
            <div class="col-md-3">
                <label class="form-label">Event</label>
                <select name="event_id" class="form-select">
                    <option value="">All</option>
                    @foreach($allEvents as $evt)
                        <option value="{{ $evt->id }}" {{ request('event_id') == $evt->id ? 'selected' : '' }}>
                            {{ $evt->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Buttons --}}
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-gradient w-100">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <a href="{{ route(auth()->user()->role.'.results.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-undo me-1"></i> Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Header & Print --}}
    <div class="mt-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Results</h5>
        <a href="{{ route(auth()->user()->role.'.results.print', request()->all()) }}" 
           target="_blank" 
           class="btn btn-gradient">
           <i class="fas fa-print me-2"></i> Print
        </a>
    </div>

    {{-- Results Table --}}
    <x-results.table :events="$events" :students="$students"/>

</div>
@endsection
