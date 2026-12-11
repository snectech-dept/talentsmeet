@extends('layouts.dashboard-layout')

@section('title','Manage Coordinators')
@section('page-title','Coordinators')

@section('content')
<div class="container py-4">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.coordinators.create') }}" class="btn btn-gradient"><i class="fas fa-plus me-2"></i> Add Coordinator</a>
    </div>

    <div class="card p-3 table-responsive">
        <table id="coordinatorsTable" class="table table-bordered">
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Contact</th><th>Designation</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($coordinators as $coord)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $coord->name }}</td>
                        <td>{{ $coord->email }}</td>
                        <td>{{ $coord->contact_number }}</td>
                        <td>{{ $coord->designation }}</td>
                        <td>
                            <a href="{{ route('admin.coordinators.show', $coord) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.coordinators.edit', $coord) }}" class="btn btn-sm btn-warning"><i class="fas fa-pen"></i></a>
                            <form action="{{ route('admin.coordinators.destroy', $coord) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new DataTable('#coordinatorsTable', {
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
                        text: 'Talents Meet 2025 - Events List',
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

