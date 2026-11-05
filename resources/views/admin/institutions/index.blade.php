@extends('layouts.dashboard-layout')

@section('title', 'Manage Institutions')
@section('page-title', 'Institutions')

@section('content')
    <div class="container py-4">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        {{-- Filters + Add Button --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">

            <form method="GET" action="{{ route('admin.institutions.index') }}"
                class="d-flex flex-wrap align-items-center gap-3">

                {{-- Stream Filter --}}
                <div class="d-flex align-items-center">
                    <label class="me-2 fw-semibold text-nowrap">Stream:</label>
                    <select name="stream_id" class="form-select" style="min-width: 160px;" onchange="this.form.submit()">
                        <option value="">All Streams</option>
                        @foreach($streams as $stream)
                            <option value="{{ $stream->id }}" {{ request('stream_id') == $stream->id ? 'selected' : '' }}>
                                {{ $stream->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Filter --}}
                <div class="d-flex align-items-center">
                    <label class="me-2 fw-semibold text-nowrap">Status:</label>
                    <select name="status" class="form-select" style="min-width: 140px;" onchange="this.form.submit()">
                        <option value="">All</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>

                {{-- Reset --}}
                @if(request('stream_id') || request('status'))
                    <a href="{{ route('admin.institutions.index') }}" class="btn btn-outline-secondary btn-sm text-nowrap">
                        <i class="fas fa-rotate-left me-1"></i> Reset
                    </a>
                @endif

            </form>

            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-primary text-nowrap" data-bs-toggle="modal"
                    data-bs-target="#attendanceSheetModal">
                    <i class="fas fa-file-signature me-1"></i> Download Attendance Sheet
                </button>
                <a href="{{ route('admin.institutions.create') }}" class="btn btn-gradient text-nowrap">
                    <i class="fas fa-plus me-2"></i> Add Institution
                </a>

            </div>

            <div class="card p-3 shadow-sm">
                <div class="table-responsive">
                    <table id="institutionsTable" class="table table-bordered table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Stream</th>
                                <th>Students</th>
                                <th>Status</th>
                                <th width="260">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($institutions as $institution)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $institution->name }}</td>
                                    <td>{{ $institution->email }}</td>
                                    <td>{{ $institution->stream->name ?? 'Ã¢â‚¬â€' }}</td>
                                    <td>{{ $institution->students_count }}</td>
                                    <td>
                                        @if($institution->is_approved)
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-danger">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(!$institution->is_approved)
                                            <form action="{{ route('admin.institutions.approve', $institution) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-success" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.institutions.reject', $institution) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-danger" title="Reject">
                                                    <i class="fas fa-xmark"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('admin.institutions.attendanceSheet', $institution) }}"
                                            class="btn btn-sm btn-primary text-white" title="Download Attendance Sheet">
                                            <i class="fas fa-file-signature"></i>
                                        </a>
                                        <a href="{{ route('admin.institutions.show', $institution) }}"
                                            class="btn btn-sm btn-info text-white" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.institutions.edit', $institution) }}"
                                            class="btn btn-sm btn-warning text-white" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form action="{{ route('admin.institutions.destroy', $institution) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Delete this institution?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
@endsection

    @section('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                new DataTable('#institutionsTable', {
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
                            extend: 'pdfHtml5',
                            text: '<i class="fas fa-file-pdf"></i> PDF',
                            className: 'btn btn-gradient text-white',
                            titleAttr: 'Download PDF',
                            orientation: 'landscape',
                            pageSize: 'A4',
                            exportOptions: {
                                columns: ':visible'
                            },
                            customize: function (doc) {

                                doc.content.splice(0, 1, {
                                    text: 'Talents Meet 2025 - Institutions List',
                                    fontSize: 14,
                                    bold: true,
                                    alignment: 'left',
                                    margin: [0, 0, 0, 12],
                                    color: '#000'
                                });

                                doc.styles.tableHeader = {
                                    bold: true,
                                    fontSize: 10,
                                    color: '#000',
                                    fillColor: null,
                                    alignment: 'center',
                                    margin: [0, 5, 0, 5],
                                    lineHeight: 1.2
                                };

                                doc.defaultStyle = {
                                    fontSize: 9,
                                    color: '#000',
                                    alignment: 'center'
                                };

                                const layout = {
                                    hLineWidth: function () { return 0.5; },
                                    vLineWidth: function () { return 0.5; },
                                    hLineColor: function () { return '#999'; },
                                    vLineColor: function () { return '#999'; },
                                    paddingLeft: function () { return 5; },
                                    paddingRight: function () { return 5; },
                                    paddingTop: function () { return 3; },
                                    paddingBottom: function () { return 3; }
                                };
                                doc.content[1].layout = layout;

                                doc.pageMargins = [40, 60, 40, 40];

                                doc.content[1].alignment = 'center';

                                doc['footer'] = function (page, pages) {
                                    return {
                                        columns: [
                                            { text: 'Generated on: ' + new Date().toLocaleDateString(), alignment: 'left', fontSize: 8, margin: [40, 0] },
                                            { text: 'Page ' + page.toString() + ' of ' + pages.toString(), alignment: 'right', fontSize: 8, margin: [0, 0, 40, 0] }
                                        ]
                                    };
                                };
                            }
                        }
                    ]
                });
            });
        </script>
        {{-- Attendance Sheet Selection Modal --}}
        <div class="modal fade" id="attendanceSheetModal" tabindex="-1" aria-labelledby="attendanceSheetModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="attendanceSheetModalLabel">
                            <i class="fas fa-file-signature me-2"></i>Download Attendance Sheet
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small">Select an institution below to generate and download its A4 Landscape
                            Attendance Sheet containing student photos, chest numbers, names, sections, and registered
                            items.</p>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Select Institution <span
                                    class="text-danger">*</span></label>
                            <select id="attendanceInstitutionSelect" class="form-select select2">
                                <option value="">-- Choose Institution --</option>
                                @foreach($institutions as $inst)
                                    <option value="{{ route('admin.institutions.attendanceSheet', $inst) }}">
                                        {{ $inst->name }} ({{ $inst->students_count }} students)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="downloadSelectedAttendanceSheet()">
                            <i class="fas fa-download me-1"></i> Download PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function downloadSelectedAttendanceSheet() {
                const select = document.getElementById('attendanceInstitutionSelect');
                if (!select.value) {
                    alert('Please select an institution first.');
                    return;
                }
                window.location.href = select.value;
                const modalEl = document.getElementById('attendanceSheetModal');
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            }
        </script>
    @endsection