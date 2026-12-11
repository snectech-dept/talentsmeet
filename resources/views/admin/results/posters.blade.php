@extends('layouts.dashboard-layout')

@section('title', 'Result Posters')
@section('page-title', 'Result Posters')

@section('content')
<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}</div>
    @endif

    {{-- Header Info --}}
    <div class="card shadow-sm border-0 mb-4" style="background: linear-gradient(135deg, #f8fafc 0%, #eef2f7 100%);">
        <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold mb-1 text-dark">
                    <i class="fas fa-image text-primary me-2"></i>Event Winner Posters (Result Uploaded Events Only)
                </h6>
                <small class="text-muted">
                    Download ready-to-share winner posters with 1st, 2nd, and 3rd place student photos, positions, and colleges.
                </small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal"
                data-bs-target="#templatePreviewModal">
                <i class="fas fa-layer-group me-1"></i> View Sample Template
            </button>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card shadow-sm p-3 mb-4">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Search Event</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                    placeholder="Event name...">
            </div>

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

            <div class="col-md-2">
                <label class="form-label">Section</label>
                <select name="category_id" class="form-select">
                    <option value="">All</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Mode</label>
                <select name="event_mode" class="form-select">
                    <option value="">All</option>
                    <option value="stage" {{ request('event_mode') == 'stage' ? 'selected' : '' }}>Stage</option>
                    <option value="non-stage" {{ request('event_mode') == 'non-stage' ? 'selected' : '' }}>Non-Stage</option>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-gradient w-100">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <a href="{{ route('admin.results.posters.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    {{-- Result-Uploaded Events List --}}
    @if($events->isEmpty())
        <div class="card shadow-sm p-5 text-center border-0">
            <div class="text-muted mb-2"><i class="fas fa-images fa-3x"></i></div>
            <h5 class="fw-bold">No Result-Uploaded Events Found</h5>
            <p class="text-muted mb-0">Upload results for an event first to generate and download its winner poster.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($events as $event)
                @php
                    $result = $event->result;
                    $positions = [
                        'first' => ['label' => '1st', 'badge' => 'bg-warning text-dark'],
                        'second' => ['label' => '2nd', 'badge' => 'bg-secondary text-white'],
                        'third' => ['label' => '3rd', 'badge' => 'bg-dark text-white'],
                    ];
                @endphp
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <h5 class="fw-bold text-primary mb-1">{{ $event->name }}</h5>
                                <div class="small text-muted">
                                    @if($event->categories->isNotEmpty())
                                        <span class="badge bg-light text-dark border me-1">{{ $event->categories->pluck('name')->join(', ') }}</span>
                                    @endif
                                    @if($event->pointsCategory?->point_category)
                                        <span class="badge bg-light text-dark border me-1">{{ $event->pointsCategory->point_category }}</span>
                                    @endif
                                    <span class="badge {{ $event->event_mode === 'stage' ? 'bg-success' : 'bg-info text-dark' }} text-uppercase">
                                        {{ $event->event_mode }}
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-outline-primary preview-poster-btn"
                                    data-bs-toggle="modal" data-bs-target="#posterPreviewModal"
                                    data-event-name="{{ $event->name }}"
                                    data-preview-url="{{ route('admin.results.posters.preview', $event) }}"
                                    data-download-url="{{ route('admin.results.posters.download', $event) }}">
                                    <i class="fas fa-eye me-1"></i> Preview
                                </button>
                                <a href="{{ route('admin.results.posters.download', $event) }}"
                                    class="btn btn-sm btn-success text-white">
                                    <i class="fas fa-download me-1"></i> Download
                                </a>
                            </div>
                        </div>

                        <div class="card-body">
                            @foreach($positions as $key => $meta)
                                @php
                                    $ids = $result->$key ?? [];
                                @endphp
                                <div class="mb-2 {{ !$loop->last ? 'pb-2 border-bottom' : '' }}">
                                    <div class="d-flex align-items-start gap-2">
                                        <span class="badge {{ $meta['badge'] }} mt-1" style="min-width: 42px;">
                                            {{ $meta['label'] }}
                                        </span>
                                        <div class="flex-grow-1">
                                            @if(!empty($ids))
                                                @foreach($ids as $sid)
                                                    @php $st = $students->get($sid); @endphp
                                                    @if($st)
                                                        <div class="d-flex align-items-center gap-2 {{ !$loop->last ? 'mb-2' : '' }}">
                                                            @if($st->profile_photo)
                                                                <img src="{{ asset('storage/' . $st->profile_photo) }}" alt="{{ $st->name }}"
                                                                    class="rounded-circle object-fit-cover border" width="36" height="36">
                                                            @else
                                                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center fw-bold"
                                                                    style="width: 36px; height: 36px; font-size: 0.75rem;">
                                                                    {{ strtoupper(substr($st->name, 0, 2)) }}
                                                                </div>
                                                            @endif
                                                            <div class="lh-sm">
                                                                <div class="fw-semibold text-dark small">{{ $st->name }}</div>
                                                                <div class="text-muted" style="font-size: 0.75rem;">
                                                                    {{ $st->institution?->name ?? 'N/A' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            @else
                                                <span class="small text-muted">—</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Generated Poster Preview Modal --}}
<div class="modal fade" id="posterPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title" id="posterPreviewTitle">Poster Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center bg-light">
                <img id="posterPreviewImg" src="" alt="Result Poster Preview" class="img-fluid rounded shadow-sm"
                    style="max-height: 70vh;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <a id="posterModalDownloadBtn" href="#" class="btn btn-success text-white">
                    <i class="fas fa-download me-1"></i> Download Poster (PNG)
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Sample Template Preview Modal --}}
<div class="modal fade" id="templatePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title">Sample Poster Template</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center bg-light">
                <img src="{{ asset('assets/images/posters/result-poster-template.png') }}" alt="Sample Poster Template"
                    class="img-fluid rounded shadow-sm" style="max-height: 70vh;">
                <p class="small text-muted mt-2 mb-0">
                    Template file: <code>public/assets/images/posters/result-poster-template.png</code> (1080 &times; 1350 px)
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const previewImg = document.getElementById('posterPreviewImg');
    const previewTitle = document.getElementById('posterPreviewTitle');
    const downloadBtn = document.getElementById('posterModalDownloadBtn');

    document.querySelectorAll('.preview-poster-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            previewTitle.textContent = btn.getAttribute('data-event-name') + ' - Result Poster';
            previewImg.src = btn.getAttribute('data-preview-url') + '?t=' + Date.now();
            downloadBtn.href = btn.getAttribute('data-download-url');
        });
    });
});
</script>
@endsection
