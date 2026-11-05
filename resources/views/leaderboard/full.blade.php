@extends('layouts.master')

@section('title', 'Full Leaderboard - Talents Meet 2025')

@section('content')
<section class="section" id="full-leaderboard" style="padding: 150px 0; background: #f7faff;">
    <div class="container">

        <div class="section-title" data-aos="fade-up">
            <h2>Leaderboards</h2>
            <p>Discover the top-performing institutions and categories at Talents Meet 2025. See who leads the charts
                and celebrates their achievements!</p>
        </div>


        {{-- Download Current Table Button --}}
        <!-- <div class="text-center mb-5" data-aos="fade-up">
            <button id="downloadCurrentTable" class="btn btn-outline-primary btn-lg px-5 py-3">
                Download Current Table
            </button>
        </div> -->


        {{-- Tabs --}}
        <ul class="nav nav-tabs justify-content-center mb-5" id="fullLeaderboardTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold text-uppercase text-dark px-4 py-2 rounded-pill"
                    id="full-institution-tab" data-bs-toggle="tab" data-bs-target="#full-institution" type="button"
                    role="tab">Institutions</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold text-uppercase text-dark px-4 py-2 rounded-pill" id="full-category-tab"
                    data-bs-toggle="tab" data-bs-target="#full-category" type="button" role="tab">Sections</button>
            </li>
        </ul>

        <div class="tab-content" id="fullLeaderboardTabsContent">

            {{-- Institutions --}}
            <div class="tab-pane fade show active" id="full-institution" role="tabpanel">
                <div class="table-responsive" data-aos="fade-up">
                    <table class="table table-hover align-middle text-center leaderboard-table">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Institution</th>
                                <th>Total Points</th>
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
                                    <td>{{ $inst->institution->name ?? '—' }}</td>
                                    <td>{{ $inst->total_points }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Categories --}}
            <div class="tab-pane fade" id="full-category" role="tabpanel">
                <div class="table-responsive" data-aos="fade-up">
                    @php
                        $allCategories = $categoryLeaderboard->pluck('category_name')->unique()->toArray();
                        $allInstitutions = $institutionLeaderboard->pluck('institution', 'institution_id');
                    @endphp
                    <table class="table table-hover align-middle text-center leaderboard-table">
                            <thead
                                style="background: linear-gradient(90deg, var(--primary), var(--secondary)); color: #fff;">
                                <tr>
                                    <th>Institution</th>
                                    @foreach($allCategories as $category)
                                        <th>{{ $category }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                        <tbody>
                            @foreach($allInstitutions as $instId => $inst)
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
                            @endforeach
                        </tbody>
                    </table>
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
        transform: translateX(8px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .podium-row {
        background: linear-gradient(90deg, #fff8e1, #ffe0b2);
        font-weight: 700;
        font-size: 1.1rem;
    }
</style>