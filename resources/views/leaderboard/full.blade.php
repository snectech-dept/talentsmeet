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

            @include('leaderboard.tables')
        </div>
    </section>

    <style>
        .leaderboard-table {
            border-radius: 12px;
            overflow: hidden;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .category-matrix-table th,
        .category-matrix-table td {
            white-space: nowrap;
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
