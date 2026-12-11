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

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.institutions.create') }}" class="btn btn-gradient">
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
                        <th>Students</th>
                        <th>Status</th>
                        <th width="220">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($institutions as $institution)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $institution->name }}</td>
                            <td>{{ $institution->email }}</td>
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
                                    <form action="{{ route('admin.institutions.approve', $institution) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-success" title="Approve">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.institutions.reject', $institution) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-danger" title="Reject">
                                            <i class="fas fa-xmark"></i>
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.institutions.show', $institution) }}" class="btn btn-sm btn-info text-white" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.institutions.edit', $institution) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.institutions.destroy', $institution) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this institution?')">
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
@endsection
