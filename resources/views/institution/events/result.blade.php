@extends('layouts.dashboard-layout')

@section('title', 'Event Result')
@section('page-title', $event->name . ' - Result')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm p-3">
        <h5 class="mb-3">Results</h5>
        <table class="table table-bordered text-center resultTable">
            <thead class="table-light">
                <tr>
                    <th>Position</th>
                    <th>Students</th>
                    <th>Reg No</th>
                    <th>Chest No</th>
                    <th>Institution</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>First</td>
                    <td>
                        @foreach($event->result->first ?? [] as $id)
                            {{ $students[$id]->name ?? '—' }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->first ?? [] as $id)
                            {{ $students[$id]->id ?? '—' }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->first ?? [] as $id)
                            {{ $students[$id]->chest_no ?? '—' }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->first ?? [] as $id)
                            {{ $students[$id]->institution->name ?? '—' }}<br>
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <td>Second</td>
                    <td>
                        @foreach($event->result->second ?? [] as $id)
                            {{ $students[$id]->name ?? '—' }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->second ?? [] as $id)
                            {{ $students[$id]->id ?? '—' }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->second ?? [] as $id)
                            {{ $students[$id]->chest_no ?? '—' }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->second ?? [] as $id)
                            {{ $students[$id]->institution->name ?? '—' }}<br>
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <td>Third</td>
                    <td>
                        @foreach($event->result->third ?? [] as $id)
                            {{ $students[$id]->name ?? '—' }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->third ?? [] as $id)
                            {{ $students[$id]->id ?? '—' }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->third ?? [] as $id)
                            {{ $students[$id]->chest_no ?? '—' }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->third ?? [] as $id)
                            {{ $students[$id]->institution->name ?? '—' }}<br>
                        @endforeach
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    new DataTable('.resultTable', {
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
                        text: 'Talents Meet 2025 - Result',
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

