<div class="container">

    {{-- Tabs --}}
    <ul class="nav nav-pills justify-content-center mb-5" id="leaderboardTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active px-4 py-2" id="institution-tab" data-bs-toggle="tab" data-bs-target="#institution" type="button" role="tab">Institutions Wise</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link px-4 py-2" id="category-tab" data-bs-toggle="tab" data-bs-target="#category" type="button" role="tab">Section Wise</button>
        </li>
    </ul>

    <div class="tab-content" id="leaderboardTabsContent">

        {{-- ========== INSTITUTION LEADERBOARD ========== --}}
        <div class="tab-pane fade show active" id="institution" role="tabpanel">
            <div class="table-responsive leaderboard-table">
                <table class="table" id="institutionPointsTable">
                    <thead class="leaderboard-head">
                        <tr>
                            <th>Rank</th>
                            <th>Institution</th>
                            <th>Total Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $rank = 1; @endphp
                        @foreach($institutionPoints as $instId => $points)
                            @php $institution = $institutions[$instId] ?? null; @endphp
                            <tr class="leaderboard-row">
                                <td>
                                    @if($rank == 1) 🥇
                                    @elseif($rank == 2) 🥈
                                    @elseif($rank == 3) 🥉
                                    @else {{ $rank }} @endif
                                </td>
                                <td>{{ $institution->name ?? '—' }}</td>
                                <td><strong>{{ $points }}</strong></td>
                            </tr>
                            @php $rank++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ========== CATEGORY LEADERBOARD ========== --}}
        <div class="tab-pane fade" id="category" role="tabpanel">

            <div class="table-responsive leaderboard-table">
                <table class="table table-bordered text-center align-middle" id="categoryPointsTable">
                    <thead class="leaderboard-head">
                        <tr>
                            <th>Institution</th>
                            @foreach($allStudentCategories as $category)
                                <th>{{ $category }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($institutions as $instId => $institution)
                            <tr class="leaderboard-row">
                                <td class="fw-bold text-start ps-3">{{ $institution->name }}</td>
                                @foreach($allStudentCategories as $category)
                                    <td>{{ $categoryInstitutionPoints[$category][$instId] ?? 0 }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Institution Leaderboard
    new DataTable('#institutionPointsTable', {
        responsive: true,
        order: [[2, 'desc']], // Sort by Total Points descending
        pageLength: 10,
        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, 'All']
        ],
        dom: 'Bflrtip',
        buttons: [ { extend: 'excelHtml5', text: '<i class="fas fa-file-excel"></i> Excel', className: 'btn btn-gradient text-white me-2', titleAttr: 'Download Excel', exportOptions: { columns: ':visible' } }, { extend: 'pdfHtml5', text: '<i class="fas fa-file-pdf"></i> PDF', className: 'btn btn-gradient text-white', titleAttr: 'Download PDF', orientation: 'landscape', pageSize: 'A4', exportOptions: { columns: ':visible' }, customize: function (doc) { doc.content.splice(0, 1, { text: 'Talents Meet 2025 - Institution Wise Leaderboard', fontSize: 14, bold: true, alignment: 'left', margin: [0, 0, 0, 12], color: '#000' }); doc.styles.tableHeader = { bold: true, fontSize: 10, color: '#000', fillColor: null, alignment: 'center', margin: [0, 5, 0, 5], lineHeight: 1.2 }; doc.defaultStyle = { fontSize: 9, color: '#000', alignment: 'center' }; const layout = { hLineWidth: function () { return 0.5; }, vLineWidth: function () { return 0.5; }, hLineColor: function () { return '#999'; }, vLineColor: function () { return '#999'; }, paddingLeft: function () { return 5; }, paddingRight: function () { return 5; }, paddingTop: function () { return 3; }, paddingBottom: function () { return 3; } }; doc.content[1].layout = layout; doc.pageMargins = [40, 60, 40, 40]; doc.content[1].alignment = 'center'; doc['footer'] = function (page, pages) { return { columns: [ { text: 'Generated on: ' + new Date().toLocaleDateString(), alignment: 'left', fontSize: 8, margin: [40, 0] }, { text: 'Page ' + page.toString() + ' of ' + pages.toString(), alignment: 'right', fontSize: 8, margin: [0, 0, 40, 0] } ] }; }; } } ]
    });

    // Student Leaderboard
    new DataTable('#categoryPointsTable', {
        responsive: true,
        pageLength: 10,
        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, 'All']
        ],
        dom: 'Bflrtip',
        buttons: [ { extend: 'excelHtml5', text: '<i class="fas fa-file-excel"></i> Excel', className: 'btn btn-gradient text-white me-2', titleAttr: 'Download Excel', exportOptions: { columns: ':visible' } }, 
        // { extend: 'pdfHtml5', text: '<i class="fas fa-file-pdf"></i> PDF', className: 'btn btn-gradient text-white', titleAttr: 'Download PDF', orientation: 'landscape', pageSize: 'A4', exportOptions: { columns: ':visible' }, customize: function (doc) { doc.content.splice(0, 1, { text: 'Talents Meet 2025 - Stdent Wise Leaderboard', fontSize: 14, bold: true, alignment: 'left', margin: [0, 0, 0, 12], color: '#000' }); doc.styles.tableHeader = { bold: true, fontSize: 10, color: '#000', fillColor: null, alignment: 'center', margin: [0, 5, 0, 5], lineHeight: 1.2 }; doc.defaultStyle = { fontSize: 9, color: '#000', alignment: 'center' }; const layout = { hLineWidth: function () { return 0.5; }, vLineWidth: function () { return 0.5; }, hLineColor: function () { return '#999'; }, vLineColor: function () { return '#999'; }, paddingLeft: function () { return 5; }, paddingRight: function () { return 5; }, paddingTop: function () { return 3; }, paddingBottom: function () { return 3; } }; doc.content[1].layout = layout; doc.pageMargins = [40, 60, 40, 40]; doc.content[1].alignment = 'center'; doc['footer'] = function (page, pages) { return { columns: [ { text: 'Generated on: ' + new Date().toLocaleDateString(), alignment: 'left', fontSize: 8, margin: [40, 0] }, { text: 'Page ' + page.toString() + ' of ' + pages.toString(), alignment: 'right', fontSize: 8, margin: [0, 0, 40, 0] } ] }; }; } } 
        ]
    });

});
</script>
@endsection
