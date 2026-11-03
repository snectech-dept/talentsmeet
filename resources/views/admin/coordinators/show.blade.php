@extends('layouts.dashboard-layout')

@section('title', $coordinator->name)
@section('page-title', 'Coordinator Details')

@section('content')
<div class="container py-4">
    <div class="card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">{{ $coordinator->name }}</h4>
            <a href="{{ route('admin.coordinators.edit', $coordinator) }}" class="btn btn-sm btn-gradient">
                <i class="fas fa-pen me-2"></i> Edit
            </a>
        </div>

        <table class="table table-borderless mb-4">
            <tr>
                <th>Email:</th>
                <td>{{ $coordinator->email }}</td>
            </tr>
            <tr>
                <th>Contact Number:</th>
                <td>{{ $coordinator->contact_number ?? '—' }}</td>
            </tr>
            <tr>
                <th>Designation:</th>
                <td>{{ $coordinator->designation ?? '—' }}</td>
            </tr>
            <tr>
                <th>Linked User:</th>
                <td>{{ $coordinator->user ? $coordinator->user->name . ' (' . $coordinator->user->role . ')' : 'Not linked' }}</td>
            </tr>
        </table>

        <h5 class="text-secondary mt-4">Assigned Events</h5>
        <ul>
            @forelse($coordinator->events as $event)
                <li>
                    <a href="{{ route('admin.events.show', $event) }}">{{ $event->name }}</a>
                    <span class="text-muted">({{ $event->category->name ?? 'No Category' }})</span>
                </li>
            @empty
                <li>No events assigned.</li>
            @endforelse
        </ul>

        <div class="mt-4">
            <a href="{{ route('admin.coordinators.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back
            </a>
        </div>
    </div>
</div>
@endsection
