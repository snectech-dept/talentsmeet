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
        <h5 class="mb-3">Current Result</h5>
        <table class="table table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>Position</th>
                    <th>Students</th>
                    <th>Reg No</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prizes as $key => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td>
                        @foreach($result->$key ?? [] as $id)
                            {{ \App\Models\Student::find($id)->name ?? '—' }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($result->$key ?? [] as $id)
                            {{ \App\Models\Student::find($id)->id ?? '—' }}<br>
                        @endforeach
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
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
