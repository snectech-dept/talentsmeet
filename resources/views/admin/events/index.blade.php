@extends('layouts.dashboard-layout')

@section('title', 'Manage Events')
@section('page-title', 'Events Management')

@section('content')
<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- - Registration Control Card --}}
    @php
        $stageOpen = \App\Models\Setting::isStageRegistrationOpen();
        $nonStageOpen = \App\Models\Setting::isNonStageRegistrationOpen();
    @endphp
    <div class="card shadow-sm border-0 mb-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #eef2f7 100%);">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-lg-5 col-md-12 mb-2 mb-lg-0">
                    <h6 class="fw-bold mb-1 text-dark">
                        <i class="fas fa-toggle-on text-primary me-2"></i>Event Registration Controls
                    </h6>
                    <small class="text-muted">Turn ON/OFF event registration for institutions and students by event mode.</small>
                </div>
                <div class="col-lg-7 col-md-12">
                    <div class="d-flex flex-wrap gap-3 justify-content-lg-end align-items-center">
                        
                        {{-- Stage Toggle --}}
                        <div class="d-flex align-items-center bg-white px-3 py-2 rounded shadow-sm border">
                            <span class="fw-semibold me-2 text-nowrap">
                                <i class="fas fa-theater-masks me-1 text-info"></i> Stage:
                            </span>
                            <span class="badge {{ $stageOpen ? 'bg-success' : 'bg-danger' }} me-3">
                                {{ $stageOpen ? 'Open' : 'Closed' }}
                            </span>
                            <form method="POST" action="{{ route('admin.events.toggleRegistration') }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="mode" value="stage">
                                <button type="submit" class="btn btn-sm {{ $stageOpen ? 'btn-outline-danger' : 'btn-outline-success' }} text-nowrap">
                                    <i class="fas {{ $stageOpen ? 'fa-lock' : 'fa-unlock' }} me-1"></i>
                                    {{ $stageOpen ? 'Close Registration' : 'Open Registration' }}
                                </button>
                            </form>
                        </div>

                        {{-- Non-Stage Toggle --}}
                        <div class="d-flex align-items-center bg-white px-3 py-2 rounded shadow-sm border">
                            <span class="fw-semibold me-2 text-nowrap">
                                <i class="fas fa-palette me-1 text-warning"></i> Non-Stage:
                            </span>
                            <span class="badge {{ $nonStageOpen ? 'bg-success' : 'bg-danger' }} me-3">
                                {{ $nonStageOpen ? 'Open' : 'Closed' }}
                            </span>
                            <form method="POST" action="{{ route('admin.events.toggleRegistration') }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="mode" value="non-stage">
                                <button type="submit" class="btn btn-sm {{ $nonStageOpen ? 'btn-outline-danger' : 'btn-outline-success' }} text-nowrap">
                                    <i class="fas {{ $nonStageOpen ? 'fa-lock' : 'fa-unlock' }} me-1"></i>
                                    {{ $nonStageOpen ? 'Close Registration' : 'Open Registration' }}
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Create Button --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">

        <!-- Filters Form -->
        <form method="GET" action="{{ route('admin.events.index') }}" class="d-flex flex-wrap align-items-center gap-3">

            {{-- Stream Filter --}}
            <div class="d-flex align-items-center">
                <label class="me-2 fw-semibold text-nowrap">Stream:</label>
                <select name="stream_id" class="form-select" style="width: 170px;" onchange="this.form.submit()">
                    <option value="">All Events</option>
                    <option value="all" {{ request('stream_id') === 'all' ? 'selected' : '' }}>Open to All Streams Only</option>
                    @foreach($streams as $stream)
                        <option value="{{ $stream->id }}" {{ request('stream_id') == $stream->id ? 'selected' : '' }}>
                            {{ $stream->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Points Category Filter --}}
            <div class="d-flex align-items-center">
                <label class="me-2 fw-semibold text-nowrap">Category:</label>
                <select name="points_master_id" class="form-select" style="width: 160px;" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach($pointsCategories as $p)
                        <option value="{{ $p->id }}" {{ request('points_master_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->point_category }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Category Filter --}}
            <div class="d-flex align-items-center">
                <label class="me-2 fw-semibold text-nowrap">Section:</label>
                <select name="category_id" class="form-select" style="width: 160px;" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Event Mode Filter --}}
            <div class="d-flex align-items-center">
                <label class="me-2 fw-semibold text-nowrap">Mode:</label>
                <select name="event_mode" class="form-select" style="width: 130px;" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="stage" {{ request('event_mode') == 'stage' ? 'selected' : '' }}>Stage</option>
                    <option value="non-stage" {{ request('event_mode') == 'non-stage' ? 'selected' : '' }}>Non-Stage</option>
                </select>
            </div>

            {{-- Status Filter --}}
            <div class="d-flex align-items-center">
                <label class="me-2 fw-semibold text-nowrap">Status:</label>
                <select name="status" class="form-select" style="width: 180px;" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Reset Button --}}
            @if(request('stream_id') || request('category_id') || request('event_mode') || request('points_master_id') || request('status'))
                <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary btn-sm text-nowrap">
                    <i class="fas fa-rotate-left me-1"></i> Reset
                </a>
            @endif
        </form>

        <!-- - Create Event Button -->
        <div>
            <a href="{{ route('admin.events.create') }}" class="btn btn-gradient text-nowrap">
                <i class="fas fa-plus me-2"></i> Create Event
            </a>
        </div>
    </div>


    {{-- Events Table --}}
    <div class="card p-3 shadow-sm">
        <div class="table-responsive">
            <table id="eventsTable" class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Section</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Mode</th>
                        <th>Stream</th>
                        <th>Participants</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $event->name }}</td>
                            <td>{{ $event->pointsCategory->point_category ?? '-' }}</td>
                            <td>
                                @if($event->categories->count())
                                    {{ $event->categories->pluck('name')->join(', ') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $event->date ? $event->date->format('d M Y') : '-' }}</td>
                            <td>{{ $event->time ? \Carbon\Carbon::parse($event->time)->format('h:i A') : '-' }}</td>
                            <td>
                                @switch($event->status)
                                    @case('upcoming')
                                        <span class="badge bg-info text-dark">Upcoming</span>
                                        @break
                                    @case('ongoing')
                                        <span class="badge bg-primary">Ongoing</span>
                                        @break
                                    @case('completed')
                                        <span class="badge bg-secondary">Completed</span>
                                        @break
                                    @case('result_published')
                                        <span class="badge bg-success">Result Published</span>
                                        @break
                                    @case('cancelled')
                                        <span class="badge bg-danger">Cancelled</span>
                                        @break
                                    @default
                                        <span class="badge bg-light text-dark">Unknown</span>
                                @endswitch
                            </td>
                            <td>{{ ucfirst($event->event_mode) }}</td>
                            <td>
                                @if($event->streams->isNotEmpty())
                                    @foreach($event->streams as $s)
                                        <span class="badge bg-primary mb-1">{{ $s->name }}</span>
                                    @endforeach
                                @else
                                    <span class="badge bg-secondary">All Streams</span>
                                @endif
                            </td>
                            <td>
                                @if($event->participants_count > 0)
                                    <div class="fw-bold mb-1">Total: {{ $event->participants_count }}</div>
                                    @php
                                        $sectionCounts = $event->participants
                                            ->groupBy(fn($p) => $p->student?->category?->name ?? 'Unassigned')
                                            ->map->count();
                                    @endphp
                                    <div class="d-flex flex-column gap-1 align-items-center">
                                        @foreach($sectionCounts as $secName => $secCount)
                                            <span class="badge bg-light text-dark border fw-normal" style="font-size: 0.75rem;">
                                                {{ $secName }}: <strong>{{ $secCount }}</strong>
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    0
                                @endif
                            </td>
                            <td>
                                @if($event->status === 'upcoming')
                                <a href="{{ route('admin.events.registerForm', $event) }}" class="btn btn-sm btn-gradient">
                                    <i class="fas fa-user-plus"></i>
                                </a>
                                @endif
                                <a href="{{ route('admin.events.show', $event) }}" class="btn btn-sm btn-info text-white">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="{{ route('admin.events.result.form', $event) }}" class="btn btn-sm btn-info" title="Add/View Result">
                                            <i class="fas fa-trophy"></i>
                                        </a>
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this event?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <!-- <tr>
                            <td colspan="8" class="text-center text-muted">No events found.</td>
                        </tr> -->
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new DataTable('#eventsTable', {
        responsive: true,
        pageLength: 10,
        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, 'All']
        ],
        dom: 'Bflrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-gradient text-white me-2',
                titleAttr: 'Download Excel',
                exportOptions: {
                    columns: ':visible'
                }
            },
        ]
    });
});
</script>
@endsection
