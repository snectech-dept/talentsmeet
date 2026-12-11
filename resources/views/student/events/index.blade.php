@extends('layouts.dashboard-layout')

@section('title', 'Available Events')
@section('page-title', 'All Events')

@section('content')
<div class="container py-4">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>{{ session('error') }}</div>
    @elseif(session('info'))
        <div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>{{ session('info') }}</div>
    @endif

    {{-- Registration Quota Summary --}}
    @php
        $studentUser = Auth::user()->studentProfile ?? null;
        $registeredStage = $studentUser ? $studentUser->getRegisteredStageCount() : 0;
        $registeredNonStage = $studentUser ? $studentUser->getRegisteredNonStageCount() : 0;
        $registeredGeneral = $studentUser ? $studentUser->getRegisteredGeneralCount() : 0;
    @endphp
    @if($studentUser)
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-primary">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase">Stage Programs</div>
                            <div class="fs-4 fw-bold {{ $registeredStage >= \App\Models\Student::MAX_STAGE_EVENTS ? 'text-danger' : 'text-primary' }}">
                                {{ $registeredStage }} <span class="fs-6 text-muted fw-normal">/ {{ \App\Models\Student::MAX_STAGE_EVENTS }}</span>
                            </div>
                        </div>
                        <span class="badge {{ $registeredStage >= \App\Models\Student::MAX_STAGE_EVENTS ? 'bg-danger' : 'bg-primary' }} rounded-pill">
                            {{ $registeredStage >= \App\Models\Student::MAX_STAGE_EVENTS ? 'Limit Reached' : 'Max ' . \App\Models\Student::MAX_STAGE_EVENTS }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-success">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase">Off-Stage Programs</div>
                            <div class="fs-4 fw-bold {{ $registeredNonStage >= \App\Models\Student::MAX_NON_STAGE_EVENTS ? 'text-danger' : 'text-success' }}">
                                {{ $registeredNonStage }} <span class="fs-6 text-muted fw-normal">/ {{ \App\Models\Student::MAX_NON_STAGE_EVENTS }}</span>
                            </div>
                        </div>
                        <span class="badge {{ $registeredNonStage >= \App\Models\Student::MAX_NON_STAGE_EVENTS ? 'bg-danger' : 'bg-success' }} rounded-pill">
                            {{ $registeredNonStage >= \App\Models\Student::MAX_NON_STAGE_EVENTS ? 'Limit Reached' : 'Max ' . \App\Models\Student::MAX_NON_STAGE_EVENTS }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-info">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase">General Events</div>
                            <div class="fs-4 fw-bold text-info">
                                {{ $registeredGeneral }}
                            </div>
                        </div>
                        <span class="badge bg-info text-dark rounded-pill">No Limit</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- 🔹 Filters --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <form method="GET" action="{{ route('student.events.index') }}" class="d-flex flex-wrap align-items-center gap-3">
            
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
                <select name="category_id[]" class="form-select" style="width: 160px;" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" 
                            {{ is_array(request('category_id')) && in_array($cat->id, request('category_id')) ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Event Mode Filter --}}
            <div class="d-flex align-items-center">
                <label class="me-2 fw-semibold text-nowrap">Mode:</label>
                <select name="event_mode" class="form-select" style="width: 150px;" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="stage" {{ request('event_mode') == 'stage' ? 'selected' : '' }}>Stage</option>
                    <option value="non-stage" {{ request('event_mode') == 'non-stage' ? 'selected' : '' }}>Non-Stage</option>
                </select>
            </div>

            {{-- Reset --}}
            @if(request('category_id') || request('event_mode') || request('points_master_id'))
                <a href="{{ route('student.events.index') }}" class="btn btn-outline-secondary btn-sm text-nowrap">
                    <i class="fas fa-rotate-left me-1"></i> Reset
                </a>
            @endif
        </form>
    </div>

    {{-- 🔹 Section Tabs --}}
    <ul class="nav nav-pills mb-3" id="eventTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold gradient-tab" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button">Upcoming</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold gradient-tab" id="ongoing-tab" data-bs-toggle="tab" data-bs-target="#ongoing" type="button">Ongoing</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold gradient-tab" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button">Completed</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold gradient-tab" id="results-tab" data-bs-toggle="tab" data-bs-target="#results" type="button">Results Published</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold gradient-tab" id="cancelled-tab" data-bs-toggle="tab" data-bs-target="#cancelled" type="button">Cancelled</button>
        </li>
    </ul>

    <div class="tab-content" id="eventTabsContent">

        {{-- 🟢 Upcoming Events --}}
        <div class="tab-pane fade show active" id="upcoming" role="tabpanel">
            @include('student.events.partials.table', [
                'events' => $events->where('status', 'upcoming'),
                'status' => 'upcoming'
            ])
        </div>

        {{-- 🔵 Ongoing Events --}}
        <div class="tab-pane fade" id="ongoing" role="tabpanel">
            @include('student.events.partials.table', [
                'events' => $events->where('status', 'ongoing'),
                'status' => 'ongoing'
            ])
        </div>

        {{-- ⚪ Completed Events --}}
        <div class="tab-pane fade" id="completed" role="tabpanel">
            @include('student.events.partials.table', [
                'events' => $events->where('status', 'completed'),
                'status' => 'completed'
            ])
        </div>

        {{-- 🟢 Results Published --}}
        <div class="tab-pane fade" id="results" role="tabpanel">
            @include('student.events.partials.table', [
                'events' => $events->where('status', 'result_published'),
                'status' => 'result_published'
            ])
        </div>

        {{-- 🔴 Cancelled Events --}}
        <div class="tab-pane fade" id="cancelled" role="tabpanel">
            @include('student.events.partials.table', [
                'events' => $events->where('status', 'cancelled'),
                'status' => 'cancelled'
            ])
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new DataTable('.eventsTable', {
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
