@extends('layouts.dashboard-layout')

@section('title', 'Institution Results')

@section('content')
<div class="container py-4">

    {{-- Filters --}}
    <div class="card shadow-sm p-3 mb-4">
        <h4 class="fw-bold text-center">Total Points: {{ $fixedTotalPoints }}</h4>
        <h6 class="text-center">Leaderboard Position: {{ $institutionPosition }}</h6><br>
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select name="points_master_id" class="form-select">
                    <option value="">All</option>
                    @foreach($pointsCategories as $pc)
                        <option value="{{ $pc->id }}" {{ request('points_master_id') == $pc->id ? 'selected' : '' }}>
                            {{ $pc->point_category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Section</label>
                <select name="student_category_id" class="form-select">
                    <option value="">All</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('student_category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="col-md-3">
                <label class="form-label">Event</label>
                <select name="event_id" class="form-select">
                    <option value="">All</option>
                    @foreach($allEvents as $evt)
                        <option value="{{ $evt->id }}" {{ request('event_id') == $evt->id ? 'selected' : '' }}>
                            {{ $evt->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Position</label>
                <select name="position" class="form-select">
                    <option value="">All</option>
                    @foreach($positions as $key => $label)
                        <option value="{{ $key }}" {{ request('position') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Student</label>
                <select name="student_id" class="form-select">
                    <option value="">All</option>
                    @foreach($students as $sid => $student)
                        <option value="{{ $sid }}" {{ request('student_id') == $sid ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-12 mt-2">
                <button type="submit" class="btn btn-gradient me-2">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <a href="{{ route('institution.results.institution') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    {{-- Students Table --}}
    <div class="card shadow-sm p-3 table-responsive">
        <table id="institutionResultsTable" class="table table-bordered table-striped text-center">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Student</th>
                    <th>Reg No</th>
                    <th>Chest No</th>
                    <th>Section</th>
                    <th>Event</th>
                    <th>Category</th>
                    <th>Section</th>
                    <th>Position</th>
                </tr>
            </thead>
            <tbody>
            @php $sn = 1; @endphp
            @foreach($events as $event)
                @php
                    $allPositions = [
                        'First' => $event->result->first ?? [],
                        'Second' => $event->result->second ?? [],
                        'Third' => $event->result->third ?? [],
                    ];
                @endphp

                @foreach($allPositions as $posLabel => $studentIds)
                    @foreach($studentIds as $sid)
                        @php
                            $student = $students[$sid] ?? null;
                            if (!$student) continue;
                            if(request('position') && strtolower($posLabel) != request('position')) continue;
                        @endphp
                        <tr>
                            <td>{{ $sn++ }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->chest_no }}</td>
                            <td>{{ $student->category->name }}</td>
                            <td>{{ $event->name }}</td>
                            <td>{{ $event->pointsCategory->point_category ?? '—' }}</td>
                            <td>@if($event->categories->count())
                                {{ $event->categories->pluck('name')->join(', ') }}
                            @else
                                —
                            @endif</td>
                            <td>{{ $posLabel }}</td>
                        </tr>
                    @endforeach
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
    new DataTable('#institutionResultsTable', {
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
            //             text: 'Talents Meet 2025 - Results',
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
