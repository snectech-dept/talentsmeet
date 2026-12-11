@props([
    'institutionPoints' => [],
    'streamInstitutionPoints' => [],
    'categoryInstitutionPoints' => [],
    'institutions' => collect(),
    'streams' => collect(),
    'allStudentCategories' => [],
])

<div class="container">

    {{-- Main Tabs: Institutions Wise vs Section Wise --}}
    <ul class="nav nav-pills justify-content-center mb-4" id="leaderboardTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active px-4 py-2 fw-semibold" id="institution-tab" data-bs-toggle="tab"
                data-bs-target="#institution" type="button" role="tab">
                <i class="fas fa-university me-1"></i> Institutions Wise
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link px-4 py-2 fw-semibold" id="category-tab" data-bs-toggle="tab"
                data-bs-target="#category" type="button" role="tab">
                <i class="fas fa-layer-group me-1"></i> Section Wise
            </button>
        </li>
    </ul>

    <div class="tab-content" id="leaderboardTabsContent">

        {{-- ========== INSTITUTION LEADERBOARD ========== --}}
        <div class="tab-pane fade show active" id="institution" role="tabpanel">

            {{-- Stream Sub-tabs / Pills --}}
            @if($streams->count())
                <ul class="nav nav-pills justify-content-center mb-4 gap-2" id="instStreamTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active px-3 py-1 rounded-pill fw-semibold" id="inst-stream-all-tab"
                            data-bs-toggle="pill" data-bs-target="#inst-stream-all" type="button" role="tab">
                            <i class="fas fa-globe me-1"></i> All Streams (Overall)
                        </button>
                    </li>
                    @foreach($streams as $stream)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link px-3 py-1 rounded-pill fw-semibold" id="inst-stream-{{ $stream->id }}-tab"
                                data-bs-toggle="pill" data-bs-target="#inst-stream-{{ $stream->id }}" type="button" role="tab">
                                <i class="fas fa-stream me-1"></i> {{ $stream->name }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="tab-content" id="instStreamTabsContent">
                {{-- Overall (All Streams) Table --}}
                <div class="tab-pane fade show active" id="inst-stream-all" role="tabpanel">
                    <div class="table-responsive leaderboard-table">
                        <table class="table align-middle text-center" id="institutionPointsTable">
                            <thead class="leaderboard-head">
                                <tr>
                                    <th style="width: 10%;">Rank</th>
                                    <th style="width: 50%;" class="text-start ps-4">Institution</th>
                                    <th style="width: 20%;">Stream</th>
                                    <th style="width: 20%;">Total Points</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $rank = 1; @endphp
                                @foreach($institutionPoints as $instId => $points)
                                    @php $institution = $institutions[$instId] ?? null; @endphp
                                    <tr class="leaderboard-row">
                                        <td class="fw-bold">
                                            @if($rank == 1) 🥇
                                            @elseif($rank == 2) 🥈
                                            @elseif($rank == 3) 🥉
                                            @else {{ $rank }} @endif
                                        </td>
                                        <td class="text-start ps-4 fw-semibold">{{ $institution->name ?? '—' }}</td>
                                        <td>
                                            @if($institution?->stream)
                                                <span
                                                    class="badge bg-light text-dark border">{{ $institution->stream->name }}</span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td><strong class="text-primary fs-6">{{ $points }}</strong></td>
                                    </tr>
                                    @php $rank++; @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Per Stream Tables --}}
                @foreach($streams as $stream)
                    @php
                        $streamPoints = $streamInstitutionPoints[$stream->id] ?? [];
                    @endphp
                    <div class="tab-pane fade" id="inst-stream-{{ $stream->id }}" role="tabpanel">
                        <div class="table-responsive leaderboard-table">
                            <table class="table align-middle text-center stream-points-table"
                                id="streamPointsTable_{{ $stream->id }}">
                                <thead class="leaderboard-head">
                                    <tr>
                                        <th style="width: 15%;">Rank</th>
                                        <th style="width: 60%;" class="text-start ps-4">Institution ({{ $stream->name }})
                                        </th>
                                        <th style="width: 25%;">Total Points</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $sRank = 1; @endphp
                                    @forelse($streamPoints as $instId => $points)
                                        @php $institution = $institutions[$instId] ?? null; @endphp
                                        <tr class="leaderboard-row">
                                            <td class="fw-bold">
                                                @if($sRank == 1) 🥇
                                                @elseif($sRank == 2) 🥈
                                                @elseif($sRank == 3) 🥉
                                                @else {{ $sRank }} @endif
                                            </td>
                                            <td class="text-start ps-4 fw-semibold">{{ $institution->name ?? '—' }}</td>
                                            <td><strong class="text-primary fs-6">{{ $points }}</strong></td>
                                        </tr>
                                        @php $sRank++; @endphp
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">No institutions found in this
                                                stream.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

        {{-- ========== CATEGORY / SECTION LEADERBOARD ========== --}}
        <div class="tab-pane fade" id="category" role="tabpanel">

            {{-- Stream Sub-tabs / Pills for Section Wise --}}
            @if($streams->count())
                <ul class="nav nav-pills justify-content-center mb-4 gap-2" id="catStreamTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active px-3 py-1 rounded-pill fw-semibold" id="cat-stream-all-tab"
                            data-bs-toggle="pill" data-bs-target="#cat-stream-all" type="button" role="tab">
                            <i class="fas fa-globe me-1"></i> All Streams
                        </button>
                    </li>
                    @foreach($streams as $stream)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link px-3 py-1 rounded-pill fw-semibold" id="cat-stream-{{ $stream->id }}-tab"
                                data-bs-toggle="pill" data-bs-target="#cat-stream-{{ $stream->id }}" type="button" role="tab">
                                <i class="fas fa-stream me-1"></i> {{ $stream->name }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="tab-content" id="catStreamTabsContent">
                {{-- Overall Section Wise Table --}}
                <div class="tab-pane fade show active" id="cat-stream-all" role="tabpanel">
                    <div class="table-responsive leaderboard-table">
                        <table class="table table-bordered text-center align-middle" id="categoryPointsTable">
                            <thead class="leaderboard-head">
                                <tr>
                                    <th class="text-start ps-3">Institution</th>
                                    <th>Stream</th>
                                    @foreach($allStudentCategories as $category)
                                        <th>{{ $category }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($institutions as $instId => $institution)
                                    <tr class="leaderboard-row">
                                        <td class="fw-bold text-start ps-3">{{ $institution->name }}</td>
                                        <td>
                                            @if($institution->stream)
                                                <span
                                                    class="badge bg-light text-dark border">{{ $institution->stream->name }}</span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        @foreach($allStudentCategories as $category)
                                            <td>{{ $categoryInstitutionPoints[$category][$instId] ?? 0 }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Per Stream Section Wise Tables --}}
                @foreach($streams as $stream)
                    @php
                        $streamInsts = $institutions->where('stream_id', $stream->id);
                    @endphp
                    <div class="tab-pane fade" id="cat-stream-{{ $stream->id }}" role="tabpanel">
                        <div class="table-responsive leaderboard-table">
                            <table class="table table-bordered text-center align-middle stream-cat-table"
                                id="streamCatTable_{{ $stream->id }}">
                                <thead class="leaderboard-head">
                                    <tr>
                                        <th class="text-start ps-3">Institution ({{ $stream->name }})</th>
                                        @foreach($allStudentCategories as $category)
                                            <th>{{ $category }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($streamInsts as $instId => $institution)
                                        <tr class="leaderboard-row">
                                            <td class="fw-bold text-start ps-3">{{ $institution->name }}</td>
                                            @foreach($allStudentCategories as $category)
                                                <td>{{ $categoryInstitutionPoints[$category][$instId] ?? 0 }}</td>
                                            @endforeach
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ count($allStudentCategories) + 1 }}"
                                                class="text-center text-muted py-4">No institutions found in this stream.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

    </div>

</div>

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Common Buttons Config
            const commonButtons = [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    className: 'btn btn-gradient text-white me-2',
                    titleAttr: 'Download Excel',
                    exportOptions: { columns: ':visible' }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    className: 'btn btn-gradient text-white',
                    titleAttr: 'Download PDF',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: { columns: ':visible' }
                }
            ];

            // Main Overall Institution Leaderboard
            new DataTable('#institutionPointsTable', {
                responsive: true,
                order: [[3, 'desc']],
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
                dom: 'Bflrtip',
                buttons: commonButtons
            });

            // Stream-wise Institution Tables
            document.querySelectorAll('.stream-points-table').forEach(function (table) {
                new DataTable(table, {
                    responsive: true,
                    order: [[2, 'desc']],
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
                    dom: 'Bflrtip',
                    buttons: commonButtons
                });
            });

            // Main Category Leaderboard
            new DataTable('#categoryPointsTable', {
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
                dom: 'Bflrtip',
                buttons: commonButtons
            });

            // Stream-wise Category Tables
            document.querySelectorAll('.stream-cat-table').forEach(function (table) {
                new DataTable(table, {
                    responsive: true,
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
                    dom: 'Bflrtip',
                    buttons: commonButtons
                });
            });

            // Adjust DataTable column widths when switching tabs/pills
            document.querySelectorAll('button[data-bs-toggle="pill"], button[data-bs-toggle="tab"]').forEach(function (tabEl) {
                tabEl.addEventListener('shown.bs.tab', function () {
                    DataTable.tables({ visible: true, api: true }).columns.adjust().responsive.recalc();
                });
            });

        });
    </script>
@endsection