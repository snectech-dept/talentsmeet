@extends('layouts.dashboard-layout')

@section('title', 'Event Participants')
@section('page-title', 'Manage Event Participants')

@section('content')
    <div class="container py-4">

        {{-- ✅ Flash Message --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        {{-- 🔹 Filters --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <form method="GET" action="{{ route('admin.participants.index') }}"
                class="d-flex flex-wrap align-items-center gap-3">
                {{-- Event Filter --}}
                <div class="d-flex align-items-center">
                    <label class="me-2 fw-semibold">Event:</label>
                    <select name="event_id" class="form-select" style="width: 180px;" onchange="this.form.submit()">
                        <option value="">All</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Stream Filter --}}
                <div class="d-flex align-items-center">
                    <label class="me-2 fw-semibold">Stream:</label>
                    <select name="stream_id" class="form-select" style="width: 160px;" onchange="this.form.submit()">
                        <option value="">All</option>
                        @foreach($streams as $stream)
                            <option value="{{ $stream->id }}" {{ request('stream_id') == $stream->id ? 'selected' : '' }}>
                                {{ $stream->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Institution Filter --}}
                <div class="d-flex align-items-center">
                    <label class="me-2 fw-semibold">Institution:</label>
                    <select name="institution_id" class="form-select" style="width: 180px;" onchange="this.form.submit()">
                        <option value="">All</option>
                        @foreach($institutions as $inst)
                            <option value="{{ $inst->id }}" {{ request('institution_id') == $inst->id ? 'selected' : '' }}>
                                {{ $inst->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Points Category Filter --}}
                <div class="d-flex align-items-center">
                    <label class="me-2 fw-semibold">Category:</label>
                    <select name="points_master_id" class="form-select" style="width: 160px;" onchange="this.form.submit()">
                        <option value="">All</option>
                        @foreach($pointsCategories as $p)
                            <option value="{{ $p->id }}" {{ request('points_master_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->point_category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Section Filter --}}
                <div class="d-flex align-items-center">
                    <label class="me-2 fw-semibold">Section:</label>
                    <select name="category_id" class="form-select" style="width: 150px;" onchange="this.form.submit()">
                        <option value="">All</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Mode Filter --}}
                <div class="d-flex align-items-center">
                    <label class="me-2 fw-semibold">Mode:</label>
                    <select name="event_mode" class="form-select" style="width: 150px;" onchange="this.form.submit()">
                        <option value="">All</option>
                        <option value="stage" {{ request('event_mode') == 'stage' ? 'selected' : '' }}>Stage</option>
                        <option value="non-stage" {{ request('event_mode') == 'non-stage' ? 'selected' : '' }}>Non-Stage
                        </option>
                    </select>
                </div>

                {{-- Participant Status Filter --}}
                <div class="d-flex align-items-center">
                    <label class="me-2 fw-semibold">Participant Status:</label>
                    <select name="status" class="form-select" style="width: 180px;" onchange="this.form.submit()">
                        <option value="">All</option>
                        @foreach($participantStatuses as $key => $label)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Reset --}}
                @if(request()->hasAny(['event_id', 'stream_id', 'institution_id', 'category_id', 'points_master_id', 'event_mode', 'status', 'event_status']))
                    <a href="{{ route('admin.participants.index') }}" class="btn btn-outline-secondary btn-sm text-nowrap">
                        <i class="fas fa-rotate-left me-1"></i> Reset
                    </a>
                @endif

                    {{-- PDF Download Button --}}
                    <a href="{{ route('admin.participants.pdf', request()->query()) }}"
                        class="btn btn-danger btn-sm text-nowrap"
                        title="Download Program-wise Participants PDF (Chest No / College only)">
                        <i class="fas fa-file-pdf me-1"></i> PDF Download
                    </a>
            </form>
        </div>

        {{-- 🔹 Tabs for Event Status --}}
        <ul class="nav nav-pills mb-3" id="eventTabs" role="tablist">
            @foreach($eventStatuses as $key => $label)
                <li class="nav-item" role="presentation">
                    <a class="nav-link fw-semibold {{ request('event_status', 'all') === $key ? 'active gradient-tab' : '' }}"
                        href="{{ route('admin.participants.index', array_merge(request()->query(), ['event_status' => $key])) }}">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- 🔹 Participants Table --}}
        <div class="card p-3 shadow-sm">
            <div class="table-responsive">
                <table id="participantsTable" class="table table-bordered align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Chest No</th>
                            <th>Reg No</th>
                            <th>Student Name</th>
                            <th>Student Section</th>
                            <th>Institution</th>
                            <th>Event</th>
                            <th>Category</th>
                            <th>Section</th>
                            <th>Mode</th>
                            <th>Participation Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($participants as $participant)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $participant->student->chest_no ?? '—' }}</td>
                                <td>{{ $participant->student->id ?? '—' }}</td>
                                <td>{{ $participant->student->name ?? '—' }}</td>
                                <td>{{ $participant->student->category->name ?? '—' }}</td>
                                <td>
                                    {{ $participant->institution->name ?? '—' }}
                                    @if($participant->institution?->stream)
                                        <br><span
                                            class="badge bg-light text-dark border mt-1">{{ $participant->institution->stream->name }}</span>
                                    @endif
                                </td>
                                <td>{{ $participant->event->name ?? '—' }}</td>
                                <td>{{ $participant->event->pointsCategory->point_category ?? '—' }}</td>
                                <td>@if($participant->event->categories->count())
                                    {{ $participant->event->categories->pluck('name')->join(', ') }}
                                @else
                                        —
                                    @endif
                                </td>
                                <td>{{ ucfirst($participant->event->event_mode ?? '—') }}</td>

                                {{-- Status Column --}}
                                <td>
                                    <span class="badge 
                                            @if($participant->status == 'registered') bg-primary
                                            @elseif($participant->status == 'attended') bg-success
                                            @elseif($participant->status == 'absent') bg-warning text-dark
                                            @elseif($participant->status == 'disqualified') bg-danger
                                            @endif">
                                        {{ ucfirst($participant->status) }}
                                    </span>
                                </td>

                                {{-- Action Column --}}
                                <td class="d-flex justify-content-center gap-2">
                                    {{-- 🔹 Update Status Button --}}
                                    <button class="btn btn-sm btn-gradient" data-bs-toggle="modal"
                                        data-bs-target="#updateStatusModal" data-id="{{ $participant->id }}"
                                        data-status="{{ $participant->status }}">
                                        <i class="fas fa-edit me-1"></i>
                                    </button>

                                    {{-- Delete Button --}}
                                    <form action="{{ route('admin.participants.destroy', $participant) }}" method="POST"
                                        onsubmit="return confirm('Delete this participant?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <!-- <tr><td colspan="10" class="text-muted">No participants found.</td></tr> -->
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 🔹 Update Status Modal --}}
    <div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="updateStatusModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 shadow-lg">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateStatusModalLabel"><i class="fas fa-edit me-2"></i> Update Participant
                        Status</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <form method="POST" id="updateStatusForm">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="participantStatus" class="form-label fw-semibold">Select Status:</label>
                            <select name="status" id="participantStatus" class="form-select" required>
                                @foreach($participantStatuses as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-gradient">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Handle passing data to modal
            const statusModal = document.getElementById('updateStatusModal');
            statusModal.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget;
                const participantId = button.getAttribute('data-id');
                const currentStatus = button.getAttribute('data-status');

                const form = document.getElementById('updateStatusForm');
                form.action = `/admin/participants/${participantId}/update-status`; // route
                document.getElementById('participantStatus').value = currentStatus;
            });
            new DataTable('#participantsTable', {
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
                    {
                        text: '<i class="fas fa-file-pdf"></i> PDF Download',
                        className: 'btn btn-danger text-white me-2',
                        titleAttr: 'Download Program-wise Participants PDF (Chest No / College only)',
                        action: function (e, dt, node, config) {
                            window.location.href = '{{ route('admin.participants.pdf', request()->query()) }}';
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
                    //             text: 'Talents Meet 2025 - Participants List',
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