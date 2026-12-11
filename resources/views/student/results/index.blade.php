@extends('layouts.dashboard-layout')

@section('title', 'My Results')
@section('page-title', 'My Results')

@section('content')
<div class="container py-4">

    {{-- Filters --}}
    <div class="card shadow-sm p-4 mb-4">
        <form method="GET" class="row g-3 align-items-end">
            {{-- Points Category --}}
            <div class="col-md-3">
                <label class="form-label fw-semibold">Category</label>
                <select name="points_master_id" class="form-select">
                    <option value="">All</option>
                    @foreach($pointsCategories as $pc)
                        <option value="{{ $pc->id }}" {{ request('points_master_id') == $pc->id ? 'selected' : '' }}>
                            {{ $pc->point_category }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Event --}}
            <div class="col-md-3">
                <label class="form-label fw-semibold">Event</label>
                <select name="event_id" class="form-select">
                    <option value="">All</option>
                    @foreach($allEvents as $evt)
                        <option value="{{ $evt->id }}" {{ request('event_id') == $evt->id ? 'selected' : '' }}>
                            {{ $evt->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Position --}}
            <div class="col-md-3">
                <label class="form-label fw-semibold">Position</label>
                <select name="position" class="form-select">
                    <option value="">All</option>
                    @foreach($positions as $key => $label)
                        <option value="{{ $key }}" {{ request('position') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Buttons --}}
            <div class="col-12 d-flex justify-content-start mt-3">
                <button type="submit" class="btn btn-gradient me-2">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <a href="{{ route('student.results.my-results') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    {{-- Results Table --}}
    <div class="card shadow-sm p-3 table-responsive">
        <table id="studentResultsTable" class="table table-bordered table-striped align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Event</th>
                    <th>Section</th>
                    <th>Category</th>
                    <th>Position</th>
                </tr>
            </thead>
            <tbody>
                @php $sn = 1; @endphp
                @foreach($events as $event)
                    @php
                        $positionsArr = [];
                        if(in_array($student->id, $event->result->first ?? [])) $positionsArr[] = 'First';
                        if(in_array($student->id, $event->result->second ?? [])) $positionsArr[] = 'Second';
                        if(in_array($student->id, $event->result->third ?? [])) $positionsArr[] = 'Third';
                    @endphp

                    @foreach($positionsArr as $pos)
                        @if(request('position') && request('position') != strtolower($pos)) @continue @endif
                        <tr>
                            <td>{{ $sn++ }}</td>
                            <td>{{ $event->name }}</td>
                            <td>@if($event->categories->count())
                                {{ $event->categories->pluck('name')->join(', ') }}
                            @else
                                —
                            @endif</td>
                            <td>{{ $event->pointsCategory->point_category ?? '—' }}</td>
                            <td>{{ $pos }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new DataTable('#studentResultsTable', {
        responsive: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100, -1],[10, 25, 50, 100, 'All']],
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
            //             text: 'Talents Meet 2025 - Assigned Events List',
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
