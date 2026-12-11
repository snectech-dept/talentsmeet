@extends('layouts.dashboard-layout')

@section('title', 'Manage Event Result')
@section('page-title', $event->name . ' - Result')

@section('content')
<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm p-3">
        <form action="{{ route('admin.events.result.store', $event) }}" method="POST">
            @csrf

            @php
                $prizes = ['first' => 'First Place', 'second' => 'Second Place', 'third' => 'Third Place'];
            @endphp

            @foreach($prizes as $key => $label)
            <div class="mb-3">
                <label class="form-label fw-semibold">{{ $label }}:</label>
                <select name="{{ $key }}[]" class="form-select select2-prize" data-prize="{{ $key }}" multiple>
                    @foreach($participants as $p)
                        <option value="{{ $p->student->id }}"
                            @if($result && in_array($p->student->id, $result->$key ?? [])) selected @endif>
                            {{ $p->student->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endforeach

            <button type="submit" class="btn btn-gradient">Save Result</button>
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">Back</a>
        </form>
    </div>

    {{-- 🔹 Display Result --}}
    @if($result)
    <div class="card mt-4 p-3 shadow-sm">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h5 class="mb-0">Current Result</h5>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                    data-bs-target="#eventPosterPreviewModal">
                    <i class="fas fa-image me-1"></i> Preview Poster
                </button>
                <a href="{{ route('admin.results.posters.download', $event) }}" class="btn btn-sm btn-success text-white">
                    <i class="fas fa-download me-1"></i> Download Result Poster (PNG)
                </a>
            </div>
        </div>
        <table class="table table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>Position</th>
                    <th>Students &amp; College</th>
                    <th>Reg No</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prizes as $key => $label)
                <tr>
                    <td class="fw-semibold">{{ $label }}</td>
                    <td>
                        @forelse($result->$key ?? [] as $id)
                            @php $winner = \App\Models\Student::with('institution')->find($id); @endphp
                            @if($winner)
                                <div class="d-inline-flex align-items-center gap-2 my-1">
                                    @if($winner->profile_photo)
                                        <img src="{{ asset('storage/' . $winner->profile_photo) }}" alt="{{ $winner->name }}"
                                            class="rounded-circle object-fit-cover border" width="32" height="32">
                                    @endif
                                    <div class="text-start lh-sm">
                                        <div class="fw-semibold">{{ $winner->name }}</div>
                                        <small class="text-muted">{{ $winner->institution?->name ?? 'N/A' }}</small>
                                    </div>
                                </div><br>
                            @else
                                —<br>
                            @endif
                        @empty
                            —
                        @endforelse
                    </td>
                    <td>
                        @forelse($result->$key ?? [] as $id)
                            {{ $id }}<br>
                        @empty
                            —
                        @endforelse
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Poster Preview Modal --}}
    <div class="modal fade" id="eventPosterPreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $event->name }} - Result Poster</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center bg-light">
                    <img src="{{ route('admin.results.posters.preview', $event) }}?t={{ time() }}"
                        alt="Result Poster Preview" class="img-fluid rounded shadow-sm" style="max-height: 70vh;">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="{{ route('admin.results.posters.download', $event) }}" class="btn btn-success text-white">
                        <i class="fas fa-download me-1"></i> Download Poster (PNG)
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    // Initialize Select2 for prize selects
    const prizeSelects = $('.select2-prize');
    prizeSelects.select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Select students',
        allowClear: true
    });

    function updateDisabledOptions() {
        let selectedIds = {};

        // Collect selected IDs for each prize
        prizeSelects.each(function () {
            const prize = $(this).data('prize');
            selectedIds[prize] = $(this).val() || [];
        });

        // Disable students selected in other prizes
        prizeSelects.each(function () {
            const prize = $(this).data('prize');
            $(this).find('option').each(function () {
                const val = $(this).val();
                const disabled = Object.keys(selectedIds).some(key => key !== prize && selectedIds[key].includes(val));
                $(this).prop('disabled', disabled);
            });

            // Refresh Select2 UI
            $(this).select2('destroy').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Select students',
                allowClear: true
            });
        });
    }

    // Trigger update whenever selection changes
    prizeSelects.on('change', updateDisabledOptions);

    // Initial disable
    updateDisabledOptions();
});
</script>
@endsection
