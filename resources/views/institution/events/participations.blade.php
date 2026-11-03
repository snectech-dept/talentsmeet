@extends('layouts.dashboard-layout')

@section('title', 'Students Participations')
@section('page-title', 'Students Event Participations')

@section('content')
<div class="container py-4">

    {{-- 🔹 Filters --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <form method="GET" action="{{ route('institution.events.participations') }}" class="d-flex flex-wrap align-items-center gap-3">
            
            {{-- Points Category --}}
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

            {{-- Section (Category) --}}
            <div class="d-flex align-items-center">
                <label class="me-2 fw-semibold">Section:</label>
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
            {{-- Event --}}
            <div class="d-flex align-items-center">
                <label class="me-2 fw-semibold">Event:</label>
                <select name="event_id" class="form-select" style="width: 200px;" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ request('event_id') == $ev->id ? 'selected' : '' }}>
                            {{ $ev->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Mode --}}
            <div class="d-flex align-items-center">
                <label class="me-2 fw-semibold">Mode:</label>
                <select name="event_mode" class="form-select" style="width: 150px;" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="stage" {{ request('event_mode') == 'stage' ? 'selected' : '' }}>Stage</option>
                    <option value="non-stage" {{ request('event_mode') == 'non-stage' ? 'selected' : '' }}>Non-Stage</option>
                </select>
            </div>

            {{-- Participant Status --}}
            <div class="d-flex align-items-center">
                <label class="me-2 fw-semibold">Participation Status:</label>
                <select name="participant_status" class="form-select" style="width: 180px;" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach($participantStatuses as $key => $label)
                        <option value="{{ $key }}" {{ request('participant_status') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Reset --}}
            @if(request()->hasAny(['event_id','category_id','points_master_id','event_mode','participant_status']))
                <a href="{{ route('institution.events.participations') }}" class="btn btn-outline-secondary btn-sm text-nowrap">
                    <i class="fas fa-rotate-left me-1"></i> Reset
                </a>
            @endif
        </form>
    </div>

    {{-- 🔹 Event Status Tabs --}}
    <ul class="nav nav-pills mb-3" id="eventStatusTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active gradient-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">All</button></li>
        <li class="nav-item"><button class="nav-link gradient-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button">Upcoming</button></li>
        <li class="nav-item"><button class="nav-link gradient-tab" data-bs-toggle="tab" data-bs-target="#ongoing" type="button">Ongoing</button></li>
        <li class="nav-item"><button class="nav-link gradient-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button">Completed</button></li>
        <li class="nav-item"><button class="nav-link gradient-tab" data-bs-toggle="tab" data-bs-target="#results" type="button">Results Published</button></li>
        <li class="nav-item"><button class="nav-link gradient-tab" data-bs-toggle="tab" data-bs-target="#cancelled" type="button">Cancelled</button></li>
    </ul>

    <div class="tab-content">

        {{-- ALL --}}
        <div class="tab-pane fade show active" id="all">
            @include('institution.events.partials.participation-table', ['records' => $participations])
        </div>

        {{-- UPCOMING --}}
        <div class="tab-pane fade" id="upcoming">
            @include('institution.events.partials.participation-table', ['records' => $participations->where('event.status', 'upcoming')])
        </div>

        {{-- ONGOING --}}
        <div class="tab-pane fade" id="ongoing">
            @include('institution.events.partials.participation-table', ['records' => $participations->where('event.status', 'ongoing')])
        </div>

        {{-- COMPLETED --}}
        <div class="tab-pane fade" id="completed">
            @include('institution.events.partials.participation-table', ['records' => $participations->where('event.status', 'completed')])
        </div>

        {{-- RESULTS --}}
        <div class="tab-pane fade" id="results">
            @include('institution.events.partials.participation-table', ['records' => $participations->where('event.status', 'result_published')])
        </div>

        {{-- CANCELLED --}}
        <div class="tab-pane fade" id="cancelled">
            @include('institution.events.partials.participation-table', ['records' => $participations->where('event.status', 'cancelled')])
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    new DataTable('.institutionParticipantsTable', {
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
