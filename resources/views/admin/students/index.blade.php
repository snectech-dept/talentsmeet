@extends('layouts.dashboard-layout')

@section('title', 'Manage Students')
@section('page-title', 'Manage Students')

@section('content')
    <div class="container mt-4">
        @php
            $idCardOpen = \App\Models\Setting::isIdCardDownloadOpen();
        @endphp

        {{-- ID Card Download Control Card --}}
        <div class="card shadow-sm border-0 mb-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #eef2f7 100%);">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12 mb-2 mb-lg-0">
                        <h6 class="fw-bold mb-1 text-dark">
                            <i class="fas fa-id-card text-primary me-2"></i>Student ID Card Download Control
                        </h6>
                        <small class="text-muted">Turn ON/OFF ID card downloading for students and institutions.</small>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="d-flex flex-wrap gap-3 justify-content-lg-end align-items-center">
                            <div class="d-flex align-items-center bg-white px-3 py-2 rounded shadow-sm border">
                                <span class="fw-semibold me-2 text-nowrap">Status:</span>
                                <span class="badge {{ $idCardOpen ? 'bg-success' : 'bg-danger' }} me-3">
                                    {{ $idCardOpen ? 'Enabled' : 'Disabled' }}
                                </span>
                                <form method="POST" action="{{ route('admin.students.toggleIdCardDownload') }}"
                                    class="d-inline">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-sm {{ $idCardOpen ? 'btn-outline-danger' : 'btn-outline-success' }} text-nowrap">
                                        <i class="fas {{ $idCardOpen ? 'fa-lock' : 'fa-unlock' }} me-1"></i>
                                        {{ $idCardOpen ? 'Disable Download' : 'Enable Download' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <a href="{{ route('admin.students.create') }}" class="btn btn-gradient">
                <i class="fas fa-plus me-2"></i> Add Student
            </a>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.students.idCards.downloadAll') }}" class="btn btn-outline-primary">
                    <i class="fas fa-id-card me-2"></i> Download All ID Cards (PDF)
                </a>
                <a href="{{ route('admin.students.stageIdCards.downloadAll') }}" class="btn btn-outline-success">
                    <i class="fas fa-id-badge me-2"></i> Download All Stage ID Cards (PDF)
                </a>
            </div>
        </div>
        <div class="card p-4">


            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table id="studentsTable" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Chest No (UID)</th>
                            <th>Reg No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Institution</th>
                            <th>Section</th>
                            <th>Phone</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $student->chest_no ?? '-' }}</td>
                                <td>{{ $student->id }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->institution?->name ?? 'N/A' }}</td>
                                <td>{{ $student->category?->name ?? 'N/A' }}</td>
                                <td>{{ $student->phone ?? '-' }}</td>
                                <td>{{ $student->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.students.idCard.download', $student->id) }}"
                                        class="btn btn-sm btn-primary text-white" title="Download ID Card">
                                        <i class="fas fa-id-card"></i>
                                    </a>
                                    @if($student->stage_participations_count > 0)
                                        <a href="{{ route('admin.students.stageIdCard.download', $student->id) }}"
                                            class="btn btn-sm btn-success text-white"
                                            title="Download Stage ID Card ({{ $student->stage_participations_count }} stage event{{ $student->stage_participations_count > 1 ? 's' : '' }})">
                                            <i class="fas fa-id-badge"></i>
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                            title="No stage events registered">
                                            <i class="fas fa-id-badge"></i>
                                        </button>
                                    @endif
                                    <a href="{{ route('admin.students.show', $student->id) }}"
                                        class="btn btn-sm btn-info text-white" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.students.edit', $student->id) }}"
                                        class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this student?')" title="Delete">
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
            new DataTable('#studentsTable', {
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
                                text: 'Talents Meet 2025 - Students List',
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
@endsection