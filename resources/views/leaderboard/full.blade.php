@extends('layouts.master')

@section('title', "Full Leaderboard - SNEC Talents' Meet 2026")

@push('styles')
<style>
    .leaderboard-head .story-eyebrow {
        font-size: 10px;
        margin-bottom: 2px;
    }

    .leaderboard-head .story-heading {
        font-size: clamp(22px, 2.6vw, 32px);
    }

    .leaderboard-head .story-pill {
        font-size: 11.5px;
        padding: 7px 15px 6px;
        border-width: 2.5px;
        box-shadow: 0 3px 0 -1px var(--paper), 0 3px 0 1.5px var(--line);
    }

    .leaderboard-scope .nav-tabs {
        border-bottom: 0;
        gap: 8px;
        margin-bottom: 0.65rem !important;
    }

    .leaderboard-scope .nav-tabs .nav-link {
        font-family: "Josefin Sans", sans-serif;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.07em;
        color: var(--ink);
        background: var(--cream);
        border: 2.5px solid var(--line);
        border-radius: 999px;
        padding: 7px 18px 6px !important;
        box-shadow: 0 3px 0 -1px var(--paper), 0 3px 0 1.5px var(--line);
        transition: transform 0.2s, box-shadow 0.2s, background 0.2s;
    }

    .leaderboard-scope .nav-tabs .nav-link:hover {
        transform: translateY(2px);
        box-shadow: 0 1px 0 -1px var(--paper), 0 1px 0 1.5px var(--line);
    }

    .leaderboard-scope .nav-tabs .nav-link.active {
        background: var(--gold);
        color: var(--ink);
        border-color: var(--line);
    }

    .leaderboard-scope .nav-pills {
        gap: 6px !important;
        margin-bottom: 0.75rem !important;
    }

    .leaderboard-scope .nav-pills .nav-link {
        font-family: "Open Sans", sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: var(--ink);
        background: rgba(255, 250, 240, 0.92);
        border: 2px solid var(--line);
        border-radius: 999px;
        padding: 5px 12px !important;
        box-shadow: 0 2px 0 rgba(16, 57, 82, 0.22);
        transition: transform 0.18s, background 0.18s;
    }

    .leaderboard-scope .nav-pills .nav-link.active {
        background: var(--teal);
        color: #ffffff;
        border-color: var(--line);
        box-shadow: 0 2px 0 var(--line);
    }

    .leaderboard-scope .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        background: var(--cream) !important;
        border: 3px solid var(--line);
        border-radius: 18px !important;
        padding: 10px !important;
        box-shadow: 0 6px 0 -1px var(--paper), 0 6px 0 2px var(--line) !important;
    }

    .leaderboard-scope .leaderboard-table {
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 14px;
        overflow: hidden;
        border: 2px solid var(--line);
        margin-bottom: 0;
    }

    .leaderboard-scope .leaderboard-table thead th {
        background: var(--line) !important;
        color: var(--cream) !important;
        font-family: "Open Sans", sans-serif;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 11px 10px;
        border-bottom: 3px solid var(--line);
    }

    .leaderboard-scope .leaderboard-table tbody td {
        padding: 10px 10px;
        border-color: rgba(16, 57, 82, 0.14);
        color: var(--ink);
        font-weight: 600;
        font-size: 14px;
    }

    .leaderboard-scope .leaderboard-table tbody tr {
        background: #ffffff;
    }

    .leaderboard-scope .leaderboard-table tbody tr:nth-child(even) {
        background: #f7fcfe;
    }

    .leaderboard-scope .leaderboard-table tbody tr:hover {
        background: #effaff;
    }

    .leaderboard-scope .podium-row {
        background: linear-gradient(90deg, #fff5cf 0%, #ffe89e 100%) !important;
        font-weight: 700;
    }

    .leaderboard-scope .podium-row td:first-child {
        font-size: 20px;
    }

    .leaderboard-scope .leaderboard-table .text-primary {
        color: var(--teal-dark) !important;
        font-family: "Goudy Bookletter 1911", "Sorts Mill Goudy", serif;
        font-size: 22px !important;
        letter-spacing: 0.02em;
    }

    .leaderboard-scope .leaderboard-table .badge {
        background: #fffaf0 !important;
        color: var(--ink) !important;
        border: 2px solid var(--line) !important;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 5px 11px;
    }

    .leaderboard-scope .category-matrix-table th,
    .leaderboard-scope .category-matrix-table td {
        white-space: nowrap;
    }

    @media (max-width: 760px) {
        .leaderboard-scope .nav-tabs .nav-link {
            font-size: 12px;
            padding: 6px 14px 5px !important;
        }

        .leaderboard-scope .nav-pills .nav-link {
            font-size: 10px;
            padding: 4px 10px !important;
        }

        .leaderboard-scope .table-responsive {
            padding: 7px !important;
            border-radius: 14px !important;
        }

        .leaderboard-scope .leaderboard-table thead th {
            font-size: 10.5px;
            padding: 9px 8px;
        }

        .leaderboard-scope .leaderboard-table tbody td {
            font-size: 12.5px;
            padding: 9px 8px;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="story-page-head leaderboard-head mb-2">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 text-start">
            <div>
                <div class="story-eyebrow">Official Standings</div>
                <h1 class="story-heading">Leaderboards</h1>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('leaderboard.live') }}" class="story-pill">
                    <i class="fas fa-broadcast-tower"></i> Live Screen
                </a>
                <a href="{{ route('leaderboard.download') }}" class="story-pill story-pill-cream">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
            </div>
        </div>
    </div>

    <div class="leaderboard-scope">
        @include('leaderboard.tables')
    </div>
</div>
@endsection
