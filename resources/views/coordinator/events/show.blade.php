@extends('layouts.dashboard-layout')

@section('title', 'Event Participants')
@section('page-title', $event->name . ' - Participants')

@section('content')
<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="small text-muted">
            Available Slots in Spinner:
            @if(count($availableSlots))
                @foreach($availableSlots as $slotLetter)
                    <span class="badge bg-primary ms-1">{{ $slotLetter }}</span>
                @endforeach
            @else
                <span class="badge bg-secondary ms-1">All Assigned</span>
            @endif
        </div>
        <a href="{{ route('coordinator.events.scan', $event) }}" class="btn btn-success text-white">
            <i class="fas fa-qrcode me-2"></i> Scan QR &amp; Spin Slot
        </a>
    </div>

    <div class="card shadow-sm p-3">
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center participant-table">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Participant</th>
                        <th>Reg No</th>
                        <th>Chest No</th>
                        <th>Institution</th>
                        <th>Slot</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($participants as $participant)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $participant->student->name ?? '—' }}</td>
                            <td>{{ $participant->student->id ?? '—' }}</td>
                            <td>{{ $participant->student->chest_no ?? '—' }}</td>
                            <td>{{ $participant->institution->name ?? '—' }}</td>
                            <td>
                                @if(optional($participant->slot)->slot_no)
                                    <span class="badge bg-success fs-6">{{ strtoupper($participant->slot->slot_no) }}</span>
                                @else
                                    <span class="badge bg-light text-muted border">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge 
                                    @if($participant->status == 'registered') bg-primary
                                    @elseif($participant->status == 'attended') bg-success
                                    @elseif($participant->status == 'absent') bg-warning text-dark
                                    @elseif($participant->status == 'disqualified') bg-danger
                                    @endif">
                                    {{ ucfirst($participant->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <!-- Update Status -->
                                <button 
                                    class="btn btn-sm btn-gradient me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#updateStatusModal"
                                    data-id="{{ $participant->id }}"
                                    data-name="{{ $participant->student->name }}"
                                    data-status="{{ $participant->status }}">
                                    <i class="fas fa-edit me-1"></i>
                                </button>

                                <!-- Assign Slot -->
                                <button 
                                    class="btn btn-sm btn-outline-success"
                                    data-bs-toggle="modal"
                                    data-bs-target="#assignSlotModal"
                                    data-id="{{ $participant->id }}"
                                    data-name="{{ $participant->student->name }}"
                                    data-slot="{{ optional($participant->slot)->slot_no }}">
                                    <i class="fas fa-list-ol me-1"></i>
                                </button>
                            </td>

                        </tr>
                    @empty
                        <!-- <tr><td colspan="6" class="text-muted">No participants registered yet.</td></tr> -->
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <a href="{{ route('coordinator.events.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Events
            </a>
        </div>
    </div>
</div>
{{-- 🔹 Assign Slot Modal --}}
<div class="modal fade" id="assignSlotModal" tabindex="-1" aria-labelledby="assignSlotModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title" id="assignSlotModalLabel">Assign Slot Number</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="assignSlotForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <p class="fw-semibold mb-2">Participant: <span id="slotParticipantName" class="text-secondary"></span></p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Available Slot</label>
                        <select name="slot_no" id="slotNumber" class="form-select" required></select>
                        <small class="text-muted d-block mt-1">
                            Selecting a slot manually removes it from the spinner pool.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success text-white">Save Slot</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Status Modal --}}
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title" id="updateStatusModalLabel">Update Participant Status</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="updateStatusForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <p class="fw-semibold mb-2">Participant: <span id="participantName" class="text-secondary"></span></p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Status</label>
                        <select name="status" id="participantStatus" class="form-select" required>
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient text-white">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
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
        form.action = `/coordinator/participants/${participantId}/update-status`;
    });

    // New Slot Modal
    const slotModal = document.getElementById('assignSlotModal');
    const slotForm = document.getElementById('assignSlotForm');
    const slotName = document.getElementById('slotParticipantName');
    const slotInput = document.getElementById('slotNumber');
    const availableSlots = @json($availableSlots);

    slotModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const currentSlot = (button.getAttribute('data-slot') || '').trim().toUpperCase();
        slotName.textContent = button.getAttribute('data-name');
        slotForm.action = `/coordinator/participants/${button.getAttribute('data-id')}/update-slot`;

        const options = [...availableSlots];
        if (currentSlot && !options.includes(currentSlot)) {
            options.unshift(currentSlot);
        }

        slotInput.innerHTML = '';
        if (options.length === 0) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'No available slots left';
            slotInput.appendChild(opt);
        } else {
            options.forEach(letter => {
                const opt = document.createElement('option');
                opt.value = letter;
                opt.textContent = `Slot ${letter}`;
                if (letter === currentSlot) {
                    opt.selected = true;
                }
                slotInput.appendChild(opt);
            });
        }
    });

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
