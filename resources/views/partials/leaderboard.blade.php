<section class="section" id="leaderboard">
    <div class="container">

        <div class="section-title" data-aos="fade-up">
            <h2>Leaderboards</h2>
            <p>Check out the top 10 institution wise and section wise score table of Talents Meet 2025.</p>
        </div>

        {{-- Tabs --}}
        <ul class="nav nav-tabs justify-content-center mb-5" id="leaderboardTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold text-uppercase text-dark px-4 py-2 rounded-pill" id="institution-tab" data-bs-toggle="tab" data-bs-target="#institution" type="button" role="tab">Institution Wise</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold text-uppercase text-dark px-4 py-2 rounded-pill" id="category-tab" data-bs-toggle="tab" data-bs-target="#category" type="button" role="tab">Section Wise</button>
            </li>
        </ul>

        <div class="tab-content" id="leaderboardTabsContent">

            {{-- Institutions --}}
            <div class="tab-pane fade show active" id="institution" role="tabpanel">
                <div class="leaderboard-grid">
                    @foreach($institutionLeaderboard->take(10) as $key => $inst)
                        <div class="leaderboard-row d-flex align-items-center justify-content-between mb-3 @if($key<3) top-podium @endif" data-aos="fade-up" data-aos-delay="{{ $key * 100 }}">
                            {{-- Rank / Medal --}}
                            <div class="rank">
                                @if($key == 0) 🥇
                                @elseif($key == 1) 🥈
                                @elseif($key == 2) 🥉
                                @else {{ $key + 1 }} @endif
                            </div>
                            {{-- Name --}}
                            <div class="name">{{ $inst->institution->name ?? '—' }}</div>
                            {{-- Points --}}
                            <div class="points" data-points="{{ $inst->total_points }}">0 pts</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Categories --}}
            <div class="tab-pane fade" id="category" role="tabpanel">
                <div class="leaderboard-grid">
                    @php
                        $allCategories = $categoryLeaderboard->pluck('category_name')->unique()->values()->toArray();
                        $allInstitutions = $institutionLeaderboard->pluck('institution', 'institution_id');
                    @endphp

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
                        <div class="leaderboard-row d-flex align-items-center justify-content-between mb-3 @if($loop->index<3) top-podium @endif">
                            {{-- Rank --}}
                            <div class="rank">
                                @if($loop->index == 0) 🥇
                                @elseif($loop->index == 1) 🥈
                                @elseif($loop->index == 2) 🥉
                                @else {{ $loop->index + 1 }} @endif
                            </div>

                            {{-- Institution Name --}}
                            <div class="name">{{ $inst->name ?? '—' }}</div>

                            {{-- Points per category --}}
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




        </div>
        {{-- Download Button --}}
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('leaderboard.full') }}" class="btn">View Full Leaderboard</a>
        </div>

    </div>
</section>


<script>
document.addEventListener('DOMContentLoaded', function () {
    // Animate category points
    document.querySelectorAll('.category-points').forEach(el => {
        let end = parseInt(el.dataset.points);
        let start = 0;
        el.textContent = start + " pts"; // set initial
        if(end > 0){
            let duration = 1000;
            let stepTime = Math.max(Math.floor(duration / end), 1);
            let timer = setInterval(() => {
                start += 1;
                el.textContent = start + " pts";
                if(start >= end) clearInterval(timer);
            }, stepTime);
        }
    });
    // Animate institution points
    document.querySelectorAll('#institution .points').forEach(el => {
        let end = parseInt(el.dataset.points);
        let start = 0;
        el.textContent = start + " pts"; // set initial 0
        if(end > 0){
            let duration = 1500;
            let stepTime = Math.max(Math.floor(duration / end), 1);
            let timer = setInterval(() => {
                start += 1;
                el.textContent = start + " pts";
                if(start >= end) clearInterval(timer);
            }, stepTime);
        }
    });
});

</script>