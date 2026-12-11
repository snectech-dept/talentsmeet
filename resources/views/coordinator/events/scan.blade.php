@extends('layouts.dashboard-layout')

@section('title', 'Scan QR & Assign Slot')
@section('page-title', 'QR Scan & Slot Spinner')

@section('content')
<div class="container py-4">
    {{-- Event Header & Switcher --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h4 class="fw-bold text-primary mb-0">{{ $event->name }}</h4>
                    <span class="badge {{ $event->event_mode === 'stage' ? 'bg-success' : 'bg-secondary' }} text-uppercase">
                        {{ $event->event_mode }}
                    </span>
                </div>
                <div class="small text-muted">
                    Total Participants: <strong id="statTotal">{{ $participants->count() }}</strong>
                    &bull; Assigned: <strong id="statAssigned">{{ $participants->count() - count($availableSlots) }}</strong>
                    &bull; Remaining in Spinner: <strong id="statRemaining">{{ count($availableSlots) }}</strong>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                @if($assignedEvents->count() > 1)
                    <select id="eventSwitcher" class="form-select form-select-sm" style="min-width: 220px;">
                        @foreach($assignedEvents as $ev)
                            <option value="{{ route('coordinator.events.scan', $ev) }}"
                                {{ $ev->id === $event->id ? 'selected' : '' }}>
                                {{ $ev->name }} ({{ ucfirst($ev->event_mode) }})
                            </option>
                        @endforeach
                    </select>
                @endif
                <a href="{{ route('coordinator.events.show', $event) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-users me-1"></i> Participants
                </a>
                <a href="{{ route('coordinator.events.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column: Slot Spinner Wheel --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-dharmachakra text-primary me-2"></i>Slot Spinner
                    </h6>
                    <span class="badge bg-light text-dark border" id="poolBadge">
                        Pool: {{ count($allSlots) ? implode(', ', $allSlots) : 'None' }}
                    </span>
                </div>
                <div class="card-body text-center d-flex flex-column align-items-center justify-content-center p-4">
                    <div class="position-relative d-inline-block mb-3">
                        {{-- Pointer Arrow --}}
                        <div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); z-index: 5; width: 0; height: 0; border-left: 14px solid transparent; border-right: 14px solid transparent; border-top: 22px solid #dc2626; filter: drop-shadow(0 2px 3px rgba(0,0,0,0.3));"></div>
                        <canvas id="slotWheel" width="300" height="300" style="max-width: 100%; height: auto;"></canvas>
                    </div>

                    <div class="w-100 mt-2">
                        <div class="small fw-semibold text-muted mb-2">Available Slots in Spinner:</div>
                        <div id="availableSlotsPills" class="d-flex flex-wrap justify-content-center gap-2"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: QR Scanner & Scan Result --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-qrcode text-success me-2"></i>Scan Student Stage QR
                    </h6>
                    <div class="d-flex align-items-center gap-3">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="markAttendedToggle">
                            <label class="form-check-label small" for="markAttendedToggle">Mark Attended</label>
                        </div>
                        <button type="button" id="toggleCameraBtn" class="btn btn-sm btn-primary">
                            <i class="fas fa-camera me-1"></i> Start Camera
                        </button>
                    </div>
                </div>
                <div class="card-body p-4">
                    {{-- Live Camera Container --}}
                    <div id="qrReaderWrapper" class="mb-3 d-none">
                        <div id="qrReader" style="width: 100%; max-width: 420px; margin: 0 auto;"></div>
                    </div>

                    {{-- Manual / USB Scanner Input --}}
                    <form id="manualScanForm" class="mb-3">
                        <label for="qrInput" class="form-label small fw-semibold text-muted">
                            Scan with USB QR Scanner or Paste QR Link / Token
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-barcode"></i></span>
                            <input type="text" id="qrInput" class="form-control"
                                placeholder="Scan student QR code or paste /stage-pass/... token" autocomplete="off" autofocus>
                            <button type="submit" id="scanSubmitBtn" class="btn btn-success text-white">
                                <i class="fas fa-bolt me-1"></i> Scan &amp; Spin
                            </button>
                        </div>
                    </form>

                    {{-- Feedback / Result Area --}}
                    <div id="scanFeedback" class="d-none"></div>
                </div>
            </div>

            {{-- Participants & Manual Slot Control --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-list-ol text-info me-2"></i>Participants &amp; Manual Slot Assignment
                    </h6>
                    <small class="text-muted">Manual selection removes the letter from the spinner</small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">#</th>
                                    <th>Chest No</th>
                                    <th>Student</th>
                                    <th>Slot</th>
                                    <th class="pe-3" style="min-width: 220px;">Manual Slot</th>
                                </tr>
                            </thead>
                            <tbody id="participantsTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = '{{ csrf_token() }}';
    const scanAssignUrl = '{{ route("coordinator.events.scanAssign", $event) }}';

    let availableSlots = @json($availableSlots);
    let participants = @json($participantsPayload);
    let isSpinning = false;
    let currentRotation = 0;
    let lastScannedText = '';
    let lastScannedAt = 0;
    let html5QrCode = null;
    let cameraActive = false;

    const wheelCanvas = document.getElementById('slotWheel');
    const ctx = wheelCanvas.getContext('2d');
    const pillsContainer = document.getElementById('availableSlotsPills');
    const tbody = document.getElementById('participantsTableBody');
    const feedbackEl = document.getElementById('scanFeedback');
    const qrInput = document.getElementById('qrInput');
    const markAttendedToggle = document.getElementById('markAttendedToggle');
    const statTotal = document.getElementById('statTotal');
    const statAssigned = document.getElementById('statAssigned');
    const statRemaining = document.getElementById('statRemaining');
    const eventSwitcher = document.getElementById('eventSwitcher');

    if (eventSwitcher) {
        eventSwitcher.addEventListener('change', (e) => {
            window.location.href = e.target.value;
        });
    }

    const wheelColors = [
        '#0d9488', '#2563eb', '#d97706', '#dc2626',
        '#7c3aed', '#059669', '#db2777', '#0284c7',
        '#65a30d', '#ea580c', '#4f46e5', '#0f766e'
    ];

    function drawWheel(slots, rotation = currentRotation) {
        const w = wheelCanvas.width;
        const h = wheelCanvas.height;
        const cx = w / 2;
        const cy = h / 2;
        const radius = Math.min(cx, cy) - 10;

        ctx.clearRect(0, 0, w, h);

        if (!slots || slots.length === 0) {
            ctx.beginPath();
            ctx.arc(cx, cy, radius, 0, 2 * Math.PI);
            ctx.fillStyle = '#e2e8f0';
            ctx.fill();
            ctx.lineWidth = 4;
            ctx.strokeStyle = '#94a3b8';
            ctx.stroke();

            ctx.fillStyle = '#334155';
            ctx.font = 'bold 16px sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('All Slots Assigned', cx, cy);
            return;
        }

        const n = slots.length;
        const sliceAngle = (2 * Math.PI) / n;

        for (let i = 0; i < n; i++) {
            const start = rotation + i * sliceAngle;
            const end = start + sliceAngle;

            ctx.beginPath();
            ctx.moveTo(cx, cy);
            ctx.arc(cx, cy, radius, start, end);
            ctx.closePath();
            ctx.fillStyle = wheelColors[i % wheelColors.length];
            ctx.fill();
            ctx.lineWidth = 2;
            ctx.strokeStyle = '#ffffff';
            ctx.stroke();

            // Label
            ctx.save();
            ctx.translate(cx, cy);
            ctx.rotate(start + sliceAngle / 2);
            ctx.textAlign = 'right';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = '#ffffff';
            ctx.font = n > 14 ? 'bold 13px sans-serif' : 'bold 20px sans-serif';
            ctx.fillText(slots[i], radius - 22, 0);
            ctx.restore();
        }

        // Center cap
        ctx.beginPath();
        ctx.arc(cx, cy, 24, 0, 2 * Math.PI);
        ctx.fillStyle = '#ffffff';
        ctx.fill();
        ctx.lineWidth = 3;
        ctx.strokeStyle = '#0f172a';
        ctx.stroke();

        ctx.fillStyle = '#0f172a';
        ctx.font = 'bold 11px sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('SPIN', cx, cy);
    }

    function spinWheelToSlot(slotsBefore, targetSlot, onComplete) {
        const targetIndex = slotsBefore.indexOf(targetSlot);
        if (targetIndex === -1 || slotsBefore.length <= 1) {
            drawWheel(slotsBefore, 0);
            setTimeout(onComplete, 250);
            return;
        }

        isSpinning = true;
        const n = slotsBefore.length;
        const sliceAngle = (2 * Math.PI) / n;
        const desiredBase = -Math.PI / 2 - (targetIndex + 0.5) * sliceAngle;
        const delta = (((desiredBase - currentRotation) % (2 * Math.PI)) + (2 * Math.PI)) % (2 * Math.PI);
        const startRotation = currentRotation;
        const finalRotation = startRotation + (5 * 2 * Math.PI) + delta;
        const duration = 2200;
        const startTime = performance.now();

        function animate(now) {
            const elapsed = now - startTime;
            const t = Math.min(elapsed / duration, 1);
            // Cubic ease-out
            const easeOut = 1 - Math.pow(1 - t, 3);
            currentRotation = startRotation + (finalRotation - startRotation) * easeOut;
            drawWheel(slotsBefore, currentRotation);

            if (t < 1) {
                requestAnimationFrame(animate);
            } else {
                currentRotation = finalRotation % (2 * Math.PI);
                isSpinning = false;
                onComplete();
            }
        }

        requestAnimationFrame(animate);
    }

    function renderStatsAndPills() {
        const total = participants.length;
        const assigned = participants.filter(p => p.slot_no).length;
        statTotal.textContent = total;
        statAssigned.textContent = assigned;
        statRemaining.textContent = availableSlots.length;

        pillsContainer.innerHTML = '';
        if (availableSlots.length === 0) {
            pillsContainer.innerHTML = '<span class="badge bg-secondary">None left</span>';
        } else {
            availableSlots.forEach(slot => {
                const span = document.createElement('span');
                span.className = 'badge bg-primary fs-6 px-3 py-2';
                span.textContent = slot;
                pillsContainer.appendChild(span);
            });
        }
    }

    function renderParticipantsTable() {
        tbody.innerHTML = '';
        if (participants.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No participants registered for this event.</td></tr>';
            return;
        }

        participants.forEach((p) => {
            const tr = document.createElement('tr');
            const options = [...availableSlots];
            if (p.slot_no && !options.includes(p.slot_no)) {
                options.unshift(p.slot_no);
            }

            const optionsHtml = ['<option value="">Select slot...</option>']
                .concat(options.map(s => `<option value="${s}" ${p.slot_no === s ? 'selected' : ''}>Slot ${s}</option>`))
                .join('');

            tr.innerHTML = `
                <td class="ps-3">${p.index}</td>
                <td><span class="fw-semibold">${escapeHtml(p.chest_no)}</span></td>
                <td>
                    <div class="fw-semibold">${escapeHtml(p.name)}</div>
                    <small class="text-muted">${escapeHtml(p.institution)}</small>
                </td>
                <td>
                    ${p.slot_no
                        ? `<span class="badge bg-success fs-6 px-3 py-2">Slot ${escapeHtml(p.slot_no)}</span>`
                        : `<span class="badge bg-light text-muted border">Unassigned</span>`}
                </td>
                <td class="pe-3">
                    <div class="d-flex align-items-center gap-1">
                        <select class="form-select form-select-sm manual-slot-select" data-participant-id="${p.participant_id}">
                            ${optionsHtml}
                        </select>
                        <button type="button" class="btn btn-sm btn-outline-success assign-manual-btn" data-participant-id="${p.participant_id}" title="Assign Slot">
                            <i class="fas fa-check"></i>
                        </button>
                        ${p.slot_no ? `
                            <button type="button" class="btn btn-sm btn-outline-danger clear-slot-btn" data-participant-id="${p.participant_id}" title="Clear Slot">
                                <i class="fas fa-times"></i>
                            </button>
                        ` : ''}
                    </div>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }

    function showFeedback(type, title, subtitle = '', autoLast = null) {
        const cls = type === 'success'
            ? 'alert-success'
            : (type === 'warning' ? 'alert-warning' : 'alert-danger');
        const icon = type === 'success'
            ? 'fa-check-circle'
            : (type === 'warning' ? 'fa-exclamation-triangle' : 'fa-times-circle');

        let autoHtml = '';
        if (autoLast) {
            autoHtml = `
                <div class="mt-2 pt-2 border-top border-success-subtle fw-semibold">
                    <i class="fas fa-wand-magic-sparkles me-1"></i>
                    Balance participant <strong>${escapeHtml(autoLast.student_name)}</strong>
                    ${autoLast.chest_no ? `(Chest No: ${escapeHtml(autoLast.chest_no)})` : ''}
                    was automatically assigned the last slot:
                    <span class="badge bg-dark fs-6 ms-1">Slot ${escapeHtml(autoLast.slot_no)}</span>
                </div>
            `;
        }

        feedbackEl.className = `alert ${cls} mb-0 shadow-sm`;
        feedbackEl.innerHTML = `
            <div class="d-flex align-items-start gap-2">
                <i class="fas ${icon} fs-4 mt-1"></i>
                <div>
                    <div class="fw-bold fs-5">${escapeHtml(title)}</div>
                    ${subtitle ? `<div class="small mt-1">${escapeHtml(subtitle)}</div>` : ''}
                    ${autoHtml}
                </div>
            </div>
        `;
        feedbackEl.classList.remove('d-none');
    }

    async function processScan(rawInput) {
        const trimmed = (rawInput || '').trim();
        if (!trimmed || isSpinning) return;

        try {
            const res = await fetch(scanAssignUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    qr_input: trimmed,
                    mark_attended: markAttendedToggle.checked,
                }),
            });

            const data = await res.json();

            if (!res.ok || data.status === 'error') {
                showFeedback('error', data.message || 'Failed to process QR code.');
                return;
            }

            if (data.status === 'already_assigned') {
                availableSlots = data.available_slots;
                participants = data.participants;
                renderStatsAndPills();
                renderParticipantsTable();
                drawWheel(availableSlots);
                showFeedback(
                    'warning',
                    `${data.student.name} already has Slot ${data.assigned_slot}`,
                    `Chest No: ${data.student.chest_no || 'N/A'} | ${data.student.institution || ''}`
                );
                return;
            }

            // Status === 'assigned'
            const slotsBefore = data.slots_before || [];
            showFeedback('warning', `Spinning slot for ${data.student.name}...`, 'Assigning random available letter');

            spinWheelToSlot(slotsBefore, data.assigned_slot, () => {
                availableSlots = data.available_slots;
                participants = data.participants;
                currentRotation = 0;
                drawWheel(availableSlots, 0);
                renderStatsAndPills();
                renderParticipantsTable();

                showFeedback(
                    'success',
                    `${data.student.name} assigned Slot ${data.assigned_slot}!`,
                    `Chest No: ${data.student.chest_no || 'N/A'} | ${data.student.institution || ''}`,
                    data.auto_assigned_last || null
                );
            });
        } catch (err) {
            showFeedback('error', 'Network error while assigning slot. Please try again.');
        } finally {
            qrInput.value = '';
            if (!cameraActive) {
                qrInput.focus();
            }
        }
    }

    document.getElementById('manualScanForm').addEventListener('submit', (e) => {
        e.preventDefault();
        processScan(qrInput.value);
    });

    tbody.addEventListener('click', async (e) => {
        const assignBtn = e.target.closest('.assign-manual-btn');
        const clearBtn = e.target.closest('.clear-slot-btn');

        if (assignBtn) {
            if (isSpinning) return;
            const participantId = assignBtn.getAttribute('data-participant-id');
            const selectEl = tbody.querySelector(`.manual-slot-select[data-participant-id="${participantId}"]`);
            const slotNo = selectEl ? selectEl.value : '';
            if (!slotNo) {
                showFeedback('error', 'Please select a slot letter before assigning.');
                return;
            }

            try {
                const res = await fetch(`/coordinator/participants/${participantId}/update-slot`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ slot_no: slotNo }),
                });
                const data = await res.json();
                if (!res.ok || data.status === 'error') {
                    showFeedback('error', data.message || 'Could not assign manual slot.');
                    return;
                }

                availableSlots = data.available_slots;
                participants = data.participants;
                currentRotation = 0;
                drawWheel(availableSlots, 0);
                renderStatsAndPills();
                renderParticipantsTable();
                showFeedback('success', data.message, '', data.auto_assigned_last || null);
            } catch (err) {
                showFeedback('error', 'Network error while saving manual slot.');
            }
        }

        if (clearBtn) {
            if (isSpinning) return;
            const participantId = clearBtn.getAttribute('data-participant-id');
            try {
                const res = await fetch(`/coordinator/participants/${participantId}/clear-slot`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });
                const data = await res.json();
                if (!res.ok) {
                    showFeedback('error', data.message || 'Could not clear slot.');
                    return;
                }

                availableSlots = data.available_slots;
                participants = data.participants;
                currentRotation = 0;
                drawWheel(availableSlots, 0);
                renderStatsAndPills();
                renderParticipantsTable();
                showFeedback('warning', data.message);
            } catch (err) {
                showFeedback('error', 'Network error while clearing slot.');
            }
        }
    });

    // Camera QR Scanner toggle
    const toggleCameraBtn = document.getElementById('toggleCameraBtn');
    const qrReaderWrapper = document.getElementById('qrReaderWrapper');

    toggleCameraBtn.addEventListener('click', async () => {
        if (cameraActive) {
            await stopCamera();
            return;
        }

        if (typeof Html5Qrcode === 'undefined') {
            showFeedback('error', 'QR camera library could not load. Use the manual/USB scanner input.');
            return;
        }

        qrReaderWrapper.classList.remove('d-none');
        html5QrCode = new Html5Qrcode('qrReader');

        try {
            await html5QrCode.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (decodedText) => {
                    const now = Date.now();
                    if (isSpinning) return;
                    if (decodedText === lastScannedText && (now - lastScannedAt) < 3500) {
                        return;
                    }
                    lastScannedText = decodedText;
                    lastScannedAt = now;
                    processScan(decodedText);
                }
            );
            cameraActive = true;
            toggleCameraBtn.innerHTML = '<i class="fas fa-stop me-1"></i> Stop Camera';
            toggleCameraBtn.classList.replace('btn-primary', 'btn-danger');
        } catch (err) {
            qrReaderWrapper.classList.add('d-none');
            showFeedback('error', 'Unable to start camera. Check browser camera permissions or use USB/manual input.');
        }
    });

    async function stopCamera() {
        if (html5QrCode && cameraActive) {
            try {
                await html5QrCode.stop();
                html5QrCode.clear();
            } catch (e) {}
        }
        cameraActive = false;
        qrReaderWrapper.classList.add('d-none');
        toggleCameraBtn.innerHTML = '<i class="fas fa-camera me-1"></i> Start Camera';
        toggleCameraBtn.classList.replace('btn-danger', 'btn-primary');
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    drawWheel(availableSlots, 0);
    renderStatsAndPills();
    renderParticipantsTable();
});
</script>
@endsection
