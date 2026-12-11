@extends('layouts.dashboard-layout')

@section('title', 'My Events')
@section('page-title', 'Assigned Events')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm p-3">
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center assigned-events-table">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Event</th>
                        <th>Category</th>
                        <th>Section</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Mode</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $event->name }}</td>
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
                            <td>{{ ucfirst($event->event_mode) }}</td>
                            <td>
                                <a href="{{ route('coordinator.events.view', $event) }}" class="btn btn-sm btn-gradient me-1" title="View Event">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('coordinator.events.show', $event) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="fas fa-users me-1"></i> Participants
                                </a>
                                <a href="{{ route('coordinator.events.scan', $event) }}" class="btn btn-sm btn-success text-white">
                                    <i class="fas fa-qrcode me-1"></i> Scan QR
                                </a>
                            </td>
                        </tr>
                    @empty
                        <!-- <tr><td colspan="8" class="text-muted">No assigned events.</td></tr> -->
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    new DataTable('.assigned-events-table', {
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
