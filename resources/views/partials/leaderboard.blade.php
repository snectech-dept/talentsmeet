<section class="section" id="leaderboard">
    <div class="container">

        <div class="section-title" data-aos="fade-up">
            <h2>Leaderboards</h2>
            <p>Check out the top institution wise and section wise score table of Talents Meet.</p>
        </div>

        {{-- Main Tabs --}}
        <ul class="nav nav-tabs justify-content-center mb-4" id="leaderboardTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold text-uppercase text-dark px-4 py-2 rounded-pill"
                    id="institution-tab" data-bs-toggle="tab" data-bs-target="#institution" type="button"
                    role="tab">Institution Wise</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold text-uppercase text-dark px-4 py-2 rounded-pill" id="category-tab"
                    data-bs-toggle="tab" data-bs-target="#category" type="button" role="tab">Section Wise</button>
            </li>
        </ul>

        <div class="tab-content" id="leaderboardTabsContent">

            {{-- ================= INSTITUTIONS ================= --}}
            <div class="tab-pane fade show active" id="institution" role="tabpanel">

                {{-- Stream Sub-tabs / Pills --}}
                @if(isset($streams) && $streams->count())
                    <ul class="nav nav-pills justify-content-center mb-4 gap-2" id="homeInstStreamTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active px-3 py-1 rounded-pill fw-semibold" id="home-stream-all-tab"
                                data-bs-toggle="pill" data-bs-target="#home-stream-all" type="button" role="tab">
                                All Streams
                            </button>
                        </li>
                        @foreach($streams as $stream)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link px-3 py-1 rounded-pill fw-semibold"
                                    id="home-stream-{{ $stream->id }}-tab" data-bs-toggle="pill"
                                    data-bs-target="#home-stream-{{ $stream->id }}" type="button" role="tab">
                                    {{ $stream->name }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="tab-content" id="homeInstStreamTabsContent">
                    {{-- Overall (All Streams) Grid --}}
                    <div class="tab-pane fade show active" id="home-stream-all" role="tabpanel">
                        <div class="leaderboard-grid">
                            @foreach($institutionLeaderboard->take(10) as $key => $inst)
                                <div class="leaderboard-row d-flex align-items-center justify-content-between mb-3 @if($key < 3) top-podium @endif"
                                    data-aos="fade-up" data-aos-delay="{{ $key * 100 }}">
                                    {{-- Rank / Medal --}}
                                    <div class="rank">
                                        @if($key == 0) 🥇
                                        @elseif($key == 1) 🥈
                                        @elseif($key == 2) 🥉
                                        @else {{ $key + 1 }} @endif
                                    </div>
                                    {{-- Name & Stream --}}
                                    <div class="name">
                                        {{ $inst->institution->name ?? '—' }}
                                        @if($inst->institution?->stream)
                                            <span class="badge bg-light text-dark border ms-2"
                                                style="font-size: 0.75rem;">{{ $inst->institution->stream->name }}</span>
                                        @endif
                                    </div>
                                    {{-- Points --}}
                                    <div class="points" data-points="{{ $inst->total_points }}">0 pts</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Per Stream Grids --}}
                    @if(isset($streams))
                        @foreach($streams as $stream)
                            @php
                                $streamLeaderboard = $institutionLeaderboard->filter(function ($item) use ($stream) {
                                    return $item->institution && $item->institution->stream_id == $stream->id;
                                })->values()->take(10);
                            @endphp
                            <div class="tab-pane fade" id="home-stream-{{ $stream->id }}" role="tabpanel">
                                <div class="leaderboard-grid">
                                    @forelse($streamLeaderboard as $sKey => $sInst)
                                        <div
                                            class="leaderboard-row d-flex align-items-center justify-content-between mb-3 @if($sKey < 3) top-podium @endif">
                                            {{-- Rank / Medal --}}
                                            <div class="rank">
                                                @if($sKey == 0) 🥇
                                                @elseif($sKey == 1) 🥈
                                                @elseif($sKey == 2) 🥉
                                                @else {{ $sKey + 1 }} @endif
                                            </div>
                                            {{-- Name --}}
                                            <div class="name">{{ $sInst->institution->name ?? '—' }}</div>
                                            {{-- Points --}}
                                            <div class="points" data-points="{{ $sInst->total_points }}">0 pts</div>
                                        </div>
                                    @empty
                                        <div class="text-center text-muted py-4">No institutions found in this stream.</div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

            </div>

            {{-- ================= CATEGORIES / SECTIONS ================= --}}
            <div class="tab-pane fade" id="category" role="tabpanel">
                @php
                    $allCategories = $categoryLeaderboard->pluck('category_name')->unique()->values()->toArray();
                    $allInstitutions = $institutionLeaderboard->pluck('institution', 'institution_id');
                @endphp

                {{-- Stream Sub-tabs / Pills for Sections --}}
                @if(isset($streams) && $streams->count())
                    <ul class="nav nav-pills justify-content-center mb-4 gap-2" id="homeCatStreamTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active px-3 py-1 rounded-pill fw-semibold" id="home-cat-all-tab"
                                data-bs-toggle="pill" data-bs-target="#home-cat-all" type="button" role="tab">
                                All Streams
                            </button>
                        </li>
                        @foreach($streams as $stream)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link px-3 py-1 rounded-pill fw-semibold" id="home-cat-{{ $stream->id }}-tab"
                                    data-bs-toggle="pill" data-bs-target="#home-cat-{{ $stream->id }}" type="button" role="tab">
                                    {{ $stream->name }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="tab-content" id="homeCatStreamTabsContent">
                    {{-- Overall Sections Grid --}}
                    <div class="tab-pane fade show active" id="home-cat-all" role="tabpanel">
                        <div class="leaderboard-grid">
                            {{-- Header Row --}}
                            <div class="leaderboard-row header-row d-flex align-items-center mb-2">
                                <div class="rank fw-bold">#</div>
                                <div class="name fw-bold">Institution</div>
                                @foreach($allCategories as $cat)
                                    <div class="category-name fw-bold text-center">{{ $cat }}</div>
                                @endforeach
                            </div>

                            {{-- Institution Rows --}}
                            @foreach($allInstitutions as $instId => $inst)
                                <div
                                    class="leaderboard-row d-flex align-items-center justify-content-between mb-3 @if($loop->index < 3) top-podium @endif">
                                    <div class="rank">
                                        @if($loop->index == 0) 🥇
                                        @elseif($loop->index == 1) 🥈
                                        @elseif($loop->index == 2) 🥉
                                        @else {{ $loop->index + 1 }} @endif
                                    </div>
                                    <div class="name">
                                        {{ $inst->name ?? '—' }}
                                        @if($inst?->stream)
                                            <span class="badge bg-light text-dark border ms-2"
                                                style="font-size: 0.75rem;">{{ $inst->stream->name }}</span>
                                        @endif
                                    </div>
                                    @foreach($allCategories as $cat)
                                        @php
                                            $points = $categoryLeaderboard
                                                ->where('institution_id', $instId)
                                                ->where('category_name', $cat)
                                                ->first()->total_points ?? 0;
                                        @endphp
                                        <div class="category-points text-center" data-points="{{ $points }}">0 pts</div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Per Stream Sections Grids --}}
                    @if(isset($streams))
                        @foreach($streams as $stream)
                            @php
                                $streamInstitutions = $allInstitutions->filter(function ($inst) use ($stream) {
                                    return $inst && $inst->stream_id == $stream->id;
                                });
                            @endphp
                            <div class="tab-pane fade" id="home-cat-{{ $stream->id }}" role="tabpanel">
                                <div class="leaderboard-grid">
                                    {{-- Header Row --}}
                                    <div class="leaderboard-row header-row d-flex align-items-center mb-2">
                                        <div class="rank fw-bold">#</div>
                                        <div class="name fw-bold">Institution ({{ $stream->name }})</div>
                                        @foreach($allCategories as $cat)
                                            <div class="category-name fw-bold text-center">{{ $cat }}</div>
                                        @endforeach
                                    </div>

                                    {{-- Institution Rows --}}
                                    @forelse($streamInstitutions as $instId => $inst)
                                        <div
                                            class="leaderboard-row d-flex align-items-center justify-content-between mb-3 @if($loop->index < 3) top-podium @endif">
                                            <div class="rank">
                                                @if($loop->index == 0) 🥇
                                                @elseif($loop->index == 1) 🥈
                                                @elseif($loop->index == 2) 🥉
                                                @else {{ $loop->index + 1 }} @endif
                                            </div>
                                            <div class="name">{{ $inst->name ?? '—' }}</div>
                                            @foreach($allCategories as $cat)
                                                @php
                                                    $points = $categoryLeaderboard
                                                        ->where('institution_id', $instId)
                                                        ->where('category_name', $cat)
                                                        ->first()->total_points ?? 0;
                                                @endphp
                                                <div class="category-points text-center" data-points="{{ $points }}">0 pts</div>
                                            @endforeach
                                        </div>
                                    @empty
                                        <div class="text-center text-muted py-4">No institutions found in this stream.</div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

            </div>

        </div>

        {{-- Download Button --}}
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('leaderboard.full') }}" class="btn">View Full Leaderboard</a>
        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        function animateCounters() {
            // Animate category points
            document.querySelectorAll('.category-points').forEach(el => {
                let end = parseInt(el.dataset.points) || 0;
                let start = 0;
                el.textContent = start + " pts";
                if (end > 0) {
                    let duration = 1000;
                    let stepTime = Math.max(Math.floor(duration / end), 1);
                    let timer = setInterval(() => {
                        start += 1;
                        el.textContent = start + " pts";
                        if (start >= end) clearInterval(timer);
                    }, stepTime);
                }
            });

            // Animate institution points
            document.querySelectorAll('.points').forEach(el => {
                let end = parseInt(el.dataset.points) || 0;
                let start = 0;
                el.textContent = start + " pts";
                if (end > 0) {
                    let duration = 1200;
                    let stepTime = Math.max(Math.floor(duration / end), 1);
                    let timer = setInterval(() => {
                        start += 1;
                        el.textContent = start + " pts";
                        if (start >= end) clearInterval(timer);
                    }, stepTime);
                }
            });
        }

        animateCounters();

        // Re-run animation when switching tabs
        document.querySelectorAll('button[data-bs-toggle="pill"], button[data-bs-toggle="tab"]').forEach(btn => {
            btn.addEventListener('shown.bs.tab', function () {
                animateCounters();
            });
        });
    });
</script>