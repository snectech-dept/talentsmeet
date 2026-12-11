@extends('layouts.master')

@section('title', 'Full Leaderboard - Talents Meet 2026')

@section('content')
    <section class="section" id="full-leaderboard" style="padding: 150px 0; background: #f7faff;">
        <div class="container">

            <div class="section-title text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold">Leaderboards</h2>
                <p class="text-muted">Discover the top-performing institutions and sections at Talents Meet. See who leads
                    the charts across all streams and stream-wise!</p>
            </div>

            {{-- Main Tabs --}}
            <ul class="nav nav-tabs justify-content-center mb-4" id="fullLeaderboardTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold text-uppercase px-4 py-2 rounded-pill" id="full-institution-tab"
                        data-bs-toggle="tab" data-bs-target="#full-institution" type="button" role="tab"><i
                            class="fas fa-university me-1"></i> Institutions</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold text-uppercase px-4 py-2 rounded-pill" id="full-category-tab"
                        data-bs-toggle="tab" data-bs-target="#full-category" type="button" role="tab"><i
                            class="fas fa-layer-group me-1"></i> Sections</button>
                </li>
            </ul>

            <div class="tab-content" id="fullLeaderboardTabsContent">

                {{-- ================= INSTITUTIONS ================= --}}
                <div class="tab-pane fade show active" id="full-institution" role="tabpanel">

                    {{-- Stream Sub-tabs / Pills --}}
                    @if(isset($streams) && $streams->count())
                        <ul class="nav nav-pills justify-content-center mb-4 gap-2" id="fullInstStreamTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active px-3 py-1 rounded-pill fw-semibold" id="full-stream-all-tab"
                                    data-bs-toggle="pill" data-bs-target="#full-stream-all" type="button" role="tab">
                                    <i class="fas fa-globe me-1"></i> All Streams (Overall)
                                </button>
                            </li>
                            @foreach($streams as $stream)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link px-3 py-1 rounded-pill fw-semibold"
                                        id="full-stream-{{ $stream->id }}-tab" data-bs-toggle="pill"
                                        data-bs-target="#full-stream-{{ $stream->id }}" type="button" role="tab">
                                        <i class="fas fa-stream me-1"></i> {{ $stream->name }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="tab-content" id="fullInstStreamTabsContent">
                        {{-- Overall (All Streams) Table --}}
                        <div class="tab-pane fade show active" id="full-stream-all" role="tabpanel">
                            <div class="table-responsive shadow-sm rounded bg-white p-3" data-aos="fade-up">
                                <table class="table table-hover align-middle text-center leaderboard-table">
                                    <thead
                                        style="background: linear-gradient(90deg, var(--primary, #0f766e), var(--secondary, #14b8a6)); color: #fff;">
                                        <tr>
                                            <th style="width: 10%;">Rank</th>
                                            <th style="width: 50%;" class="text-start ps-4">Institution</th>
                                            <th style="width: 20%;">Stream</th>
                                            <th style="width: 20%;">Total Points</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($institutionLeaderboard as $key => $inst)
                                            <tr class="@if($key < 3) podium-row @endif">
                                                <td>
                                                    @if($key == 0) 🥇
                                                    @elseif($key == 1) 🥈
                                                    @elseif($key == 2) 🥉
                                                    @else {{ $key + 1 }} @endif
                                                </td>
                                                <td class="text-start ps-4 fw-semibold">{{ $inst->institution->name ?? '—' }}
                                                </td>
                                                <td>
                                                    @if($inst->institution?->stream)
                                                        <span
                                                            class="badge bg-light text-dark border">{{ $inst->institution->stream->name }}</span>
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>
                                                <td><strong class="fs-6 text-primary">{{ $inst->total_points }}</strong></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Per Stream Tables --}}
                        @if(isset($streams))
                            @foreach($streams as $stream)
                                @php
                                    $streamLeaderboard = $institutionLeaderboard->filter(function ($item) use ($stream) {
                                        return $item->institution && $item->institution->stream_id == $stream->id;
                                    })->values();
                                @endphp
                                <div class="tab-pane fade" id="full-stream-{{ $stream->id }}" role="tabpanel">
                                    <div class="table-responsive shadow-sm rounded bg-white p-3">
                                        <table class="table table-hover align-middle text-center leaderboard-table">
                                            <thead
                                                style="background: linear-gradient(90deg, var(--primary, #0f766e), var(--secondary, #14b8a6)); color: #fff;">
                                                <tr>
                                                    <th style="width: 15%;">Rank</th>
                                                    <th style="width: 60%;" class="text-start ps-4">Institution
                                                        ({{ $stream->name }})</th>
                                                    <th style="width: 25%;">Total Points</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($streamLeaderboard as $sKey => $sInst)
                                                    <tr class="@if($sKey < 3) podium-row @endif">
                                                        <td>
                                                            @if($sKey == 0) 🥇
                                                            @elseif($sKey == 1) 🥈
                                                            @elseif($sKey == 2) 🥉
                                                            @else {{ $sKey + 1 }} @endif
                                                        </td>
                                                        <td class="text-start ps-4 fw-semibold">{{ $sInst->institution->name ?? '—' }}
                                                        </td>
                                                        <td><strong class="fs-6 text-primary">{{ $sInst->total_points }}</strong></td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="3" class="text-center text-muted py-4">No institutions found in
                                                            this stream.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                </div>

                {{-- ================= CATEGORIES / SECTIONS ================= --}}
                <div class="tab-pane fade" id="full-category" role="tabpanel">
                    @php
                        $allCategories = $categoryLeaderboard->pluck('category_name')->unique()->values()->toArray();
                        $allInstitutions = $institutionLeaderboard->pluck('institution', 'institution_id');
                    @endphp

                    {{-- Stream Sub-tabs / Pills for Sections --}}
                    @if(isset($streams) && $streams->count())
                        <ul class="nav nav-pills justify-content-center mb-4 gap-2" id="fullCatStreamTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active px-3 py-1 rounded-pill fw-semibold" id="full-cat-all-tab"
                                    data-bs-toggle="pill" data-bs-target="#full-cat-all" type="button" role="tab">
                                    <i class="fas fa-globe me-1"></i> All Streams
                                </button>
                            </li>
                            @foreach($streams as $stream)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link px-3 py-1 rounded-pill fw-semibold" id="full-cat-{{ $stream->id }}-tab"
                                        data-bs-toggle="pill" data-bs-target="#full-cat-{{ $stream->id }}" type="button" role="tab">
                                        <i class="fas fa-stream me-1"></i> {{ $stream->name }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="tab-content" id="fullCatStreamTabsContent">
                        {{-- Overall Sections Table --}}
                        <div class="tab-pane fade show active" id="full-cat-all" role="tabpanel">
                            <div class="table-responsive shadow-sm rounded bg-white p-3" data-aos="fade-up">
                                <table class="table table-hover align-middle text-center leaderboard-table">
                                    <thead
                                        style="background: linear-gradient(90deg, var(--primary, #0f766e), var(--secondary, #14b8a6)); color: #fff;">
                                        <tr>
                                            <th class="text-start ps-3">Institution</th>
                                            <th>Stream</th>
                                            @foreach($allCategories as $category)
                                                <th>{{ $category }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($allInstitutions as $instId => $inst)
                                            <tr>
                                                <td class="fw-bold text-start ps-3">{{ $inst->name ?? '—' }}</td>
                                                <td>
                                                    @if($inst?->stream)
                                                        <span
                                                            class="badge bg-light text-dark border">{{ $inst->stream->name }}</span>
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>
                                                @foreach($allCategories as $cat)
                                                    @php
                                                        $points = $categoryLeaderboard->where('category_name', $cat)
                                                            ->where('institution_id', $instId)
                                                            ->first()->total_points ?? 0;
                                                    @endphp
                                                    <td>{{ $points }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Per Stream Sections Tables --}}
                        @if(isset($streams))
                            @foreach($streams as $stream)
                                @php
                                    $streamInstitutions = $allInstitutions->filter(function ($inst) use ($stream) {
                                        return $inst && $inst->stream_id == $stream->id;
                                    });
                                @endphp
                                <div class="tab-pane fade" id="full-cat-{{ $stream->id }}" role="tabpanel">
                                    <div class="table-responsive shadow-sm rounded bg-white p-3">
                                        <table class="table table-hover align-middle text-center leaderboard-table">
                                            <thead
                                                style="background: linear-gradient(90deg, var(--primary, #0f766e), var(--secondary, #14b8a6)); color: #fff;">
                                                <tr>
                                                    <th class="text-start ps-3">Institution ({{ $stream->name }})</th>
                                                    @foreach($allCategories as $category)
                                                        <th>{{ $category }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($streamInstitutions as $instId => $inst)
                                                    <tr>
                                                        <td class="fw-bold text-start ps-3">{{ $inst->name ?? '—' }}</td>
                                                        @foreach($allCategories as $cat)
                                                            @php
                                                                $points = $categoryLeaderboard->where('category_name', $cat)
                                                                    ->where('institution_id', $instId)
                                                                    ->first()->total_points ?? 0;
                                                            @endphp
                                                            <td>{{ $points }}</td>
                                                        @endforeach
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="{{ count($allCategories) + 1 }}"
                                                            class="text-center text-muted py-4">No institutions found in this stream.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                </div>

            </div>
        </div>
    </section>

    <style>
        .leaderboard-table {
            border-radius: 12px;
            overflow: hidden;
        }

        .leaderboard-table tbody tr {
            background: #ffffff;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .leaderboard-table tbody tr:hover {
            transform: translateX(4px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .podium-row {
            background: linear-gradient(90deg, #fffbeb, #fef3c7) !important;
            font-weight: 700;
        }
    </style>
@endsection