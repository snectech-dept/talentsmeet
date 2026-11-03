@extends('layouts.dashboard-layout')

@section('title', 'Event Participants')
@section('page-title', $event->name . ' - Participants')

@section('content')
<div class="container py-4">
    {{-- ✅ Success Message --}}
    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
    @endif

    {{-- 🔹 Participants Table --}}
    <div class="card shadow-sm p-3">

        <!-- <h5 class="mb-3 text-primary">Registered Participants</h5> -->

        <div class="table-responsive">
            @php
    // ✅ Group participants by slot number
    $participantsBySlot = $participants->groupBy(fn($p) => $p->slot->slot_no ?? '—');
@endphp

<table class="table table-bordered align-middle text-center participant-table">
    <thead class="table-light">
        <tr>
            <th>Slot No</th>
            <th>Result</th>
        </tr>
    </thead>
    <tbody>
        @forelse($participantsBySlot as $slotNo => $slotParticipants)
            @php
                $anyParticipant = $slotParticipants->first();
                $studentIds = $slotParticipants->pluck('student_id')->toArray();
                $result = $event->result ?? null;
                $places = [];
                if($result){
                    if(count(array_intersect($studentIds, $result->first ?? []))) $places[] = '1st';
                    if(count(array_intersect($studentIds, $result->second ?? []))) $places[] = '2nd';
                    if(count(array_intersect($studentIds, $result->third ?? []))) $places[] = '3rd';
                }
            @endphp
            <tr>
                <td>{{ $slotNo }}</td>
                <td>
                    @if(count($places))
                        @foreach($places as $place)
                            <span class="badge bg-warning text-dark me-1">{{ $place }}</span>
                        @endforeach
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
            </tr>
        @empty
            <!-- <tr><td colspan="2" class="text-muted">No slots assigned yet.</td></tr> -->
        @endforelse
    </tbody>
</table>

{{-- 🔹 Add Result Button --}}
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('judge.events.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Events
    </a>
    <button class="btn btn-gradient"
        data-bs-toggle="modal"
        data-bs-target="#addResultModal">
        <i class="fas fa-trophy me-1"></i> Add Result
    </button>
</div>

    </div>
</div>

{{-- Result Assignment Modal --}}
{{-- ✅ Modal --}}
<div class="modal fade" id="addResultModal" tabindex="-1" aria-labelledby="addResultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-3">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-trophy me-2"></i> Set Event Results</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('judge.events.storeResult', $event) }}">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    @foreach(['first' => 'First', 'second' => 'Second', 'third' => 'Third'] as $key => $label)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ $label }} Place</label>
                            <select name="{{ $key }}[]" class="form-select select2-prize" data-prize="{{ $key }}" multiple>
                                @foreach($participantsBySlot as $slotNo => $slotParticipants)
                                    @php $firstStudent = $slotParticipants->first(); @endphp
                                    <option value="{{ $slotNo }}"
                                        @if(optional($event->result)->{$key})
                                            @php
                                                $studentIds = $slotParticipants->pluck('student_id')->toArray();
                                                $selected = count(array_intersect($studentIds, $event->result->{$key})) > 0;
                                            @endphp
                                            {{ $selected ? 'selected' : '' }}
                                        @endif>
                                        Slot: {{ $slotNo }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Select one or more slots</small>
                        </div>
                    @endforeach
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Results</button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    // ✅ Initialize DataTable
    new DataTable('.participant-table', {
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
                        text: 'Talents Meet 2025 - Participants List',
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

    // ✅ Update Status Modal
    const updateModal = document.getElementById('updateStatusModal');
    const form = document.getElementById('updateStatusForm');
    const nameSpan = document.getElementById('participantName');
    const statusSelect = document.getElementById('participantStatus');

    updateModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const participantId = button.getAttribute('data-id');
        const participantName = button.getAttribute('data-name');
        const currentStatus = button.getAttribute('data-status');

        nameSpan.textContent = participantName;
        statusSelect.value = currentStatus;
        form.action = `/judge/participants/${participantId}/update-status`;
    });

    // ✅ Initialize Select2 for prize selects
    const prizeSelects = $('.select2-prize').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Select students',
        allowClear: true
    });

    function updateDisabledOptions() {
    // Collect all selected student IDs across all prizes
    let selectedIds = {};

    $('.select2-prize').each(function() {
        const prize = $(this).data('prize');
        selectedIds[prize] = $(this).val() || [];
    });

    // Update each select's options
    $('.select2-prize').each(function() {
        const currentPrize = $(this).data('prize');
        const $select = $(this);

        $select.find('option').each(function() {
            const val = $(this).val();
            // Disable if selected in any other prize
            const disable = Object.keys(selectedIds).some(p => p !== currentPrize && selectedIds[p].includes(val));
            $(this).prop('disabled', disable);
        });

        // Use Select2's built-in method to refresh
        $select.trigger('change.select2');
    });
}

// Run on change
$('.select2-prize').on('change', updateDisabledOptions);

// Initial update
updateDisabledOptions();


});

</script>
@endsection
