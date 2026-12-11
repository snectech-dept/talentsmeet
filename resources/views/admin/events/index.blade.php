@extends('layouts.dashboard-layout')

@section('title', 'Manage Events')
@section('page-title', 'Events Management')

@section('content')
<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i> {{ session('success') }}</div>
    @endif

    {{-- Filter & Create Button --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">

        <!-- Filters Form -->
        <form method="GET" action="{{ route('admin.events.index') }}" class="d-flex flex-wrap align-items-center gap-3">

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
            @if(request('category_id') || request('event_mode') || request('points_master_id') || request('status'))
                <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary btn-sm text-nowrap">
                    <i class="fas fa-rotate-left me-1"></i> Reset
                </a>
            @endif
        </form>

        <!-- 🔹 Create Event Button -->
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
                        <th>Participants</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $event->name }}</td>
                            <td>{{ $event->pointsCategory->point_category ?? '—' }}</td>
                            <td>
                                @if($event->categories->count())
                                    {{ $event->categories->pluck('name')->join(', ') }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $event->date ? $event->date->format('d M Y') : '—' }}</td>
                            <td>{{ $event->time ? \Carbon\Carbon::parse($event->time)->format('h:i A') : '—' }}</td>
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
                                {{ $event->participants_count }}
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
            // {
            //     extend: 'pdfHtml5',
            //     text: '<i class="fas fa-file-pdf"></i> PDF',
            //     className: 'btn btn-gradient text-white',
            //     titleAttr: 'Download PDF',
            //     orientation: 'landscape',
            //     pageSize: 'A4',
            //     exportOptions: {
            //         columns: ':visible'
            //     },
            //     customize: function (doc) {

            //         doc.content.splice(0, 1, {
            //             text: 'Talents Meet 2025 - Events List',
            //             fontSize: 14,
            //             bold: true,
            //             alignment: 'left',
            //             margin: [0, 0, 0, 12],
            //             color: '#000'
            //         });

            //         doc.styles.tableHeader = {
            //             bold: true,
            //             fontSize: 10,
            //             color: '#000',
            //             fillColor: null,     
            //             alignment: 'center',
            //             margin: [0, 5, 0, 5],
            //             lineHeight: 1.2
            //         };

            //         doc.defaultStyle = {
            //             fontSize: 9,
            //             color: '#000',
            //             alignment: 'center'
            //         };

            //         const layout = {
            //             hLineWidth: function () { return 0.5; },
            //             vLineWidth: function () { return 0.5; },
            //             hLineColor: function () { return '#999'; },
            //             vLineColor: function () { return '#999'; },
            //             paddingLeft: function () { return 5; },
            //             paddingRight: function () { return 5; },
            //             paddingTop: function () { return 3; },
            //             paddingBottom: function () { return 3; }
            //         };
            //         doc.content[1].layout = layout;

            //         doc.pageMargins = [40, 60, 40, 40];

            //         doc.content[1].alignment = 'center';

            //         doc['footer'] = function (page, pages) {
            //             return {
            //                 columns: [
            //                     { text: 'Generated on: ' + new Date().toLocaleDateString(), alignment: 'left', fontSize: 8, margin: [40, 0] },
            //                     { text: 'Page ' + page.toString() + ' of ' + pages.toString(), alignment: 'right', fontSize: 8, margin: [0, 0, 40, 0] }
            //                 ]
            //             };
            //         };
            //     }
            // }
        ]
    });
});
</script>
@endsection
