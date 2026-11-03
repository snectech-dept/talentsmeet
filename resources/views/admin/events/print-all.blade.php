@extends('layouts.dashboard-layout')

@section('title', 'All Events')
@section('page-title', 'All Events - Print View')

@section('content')
<div class="container py-4">

    {{-- Header + Print Button --}}
    <div class="d-flex justify-content-between mb-3 no-print">
        <!-- <h3 class="text-primary">All Events Details</h3> -->
        <button class="btn btn-gradient" id="printBtn">
            <i class="fas fa-print me-2"></i> Print All
        </button>
    </div>

    <div id="printArea">
        @foreach($events as $event)
            <section class="event-section mb-5 pb-4 border-bottom">
                {{-- 🔹 Event Name --}}
                <h3 class="text-primary fw-bold mb-3 text-uppercase">{{ $event->name }}</h3>

                {{-- 🔹 Poster --}}
                @if($event->poster)
                    <div class="mb-3 text-center">
                        <img src="{{ asset('storage/' . $event->poster) }}" alt="Event Poster"
                            class="img-fluid rounded shadow-sm" style="max-height: 250px;">
                    </div>
                @endif

                {{-- 🔹 Two Column Info Table --}}
                <table class="table table-bordered align-middle w-100 mb-4">
                    <tbody>
                        <tr>
                            <th style="width:30%">Status</th>
                            <td>{{ ucfirst($event->status ?? 'Unknown') }}</td>
                        </tr>
                        <tr>
                            <th>Category</th>
                            <td>{{ $event->pointsCategory->point_category ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Section</th>
                            <td>@if($event->categories->count())
                            {{ $event->categories->pluck('name')->join(', ') }}
                        @else
                            —
                        @endif</td>
                        </tr>
                        <tr>
                            <th>Date</th>
                            <td>{{ $event->date ? $event->date->format('d M Y') : '—' }}</td>
                        </tr>
                        <tr>
                            <th>Time</th>
                            <td>{{ $event->time ? \Carbon\Carbon::parse($event->time)->format('h:i A') : '—' }}</td>
                        </tr>
                        <tr>
                            <th>Max Participants</th>
                            <td>{{ $event->max_participants ?? 'Unlimited' }}</td>
                        </tr>
                        <tr>
                            <th>Duration</th>
                            <td>{{ $event->duration ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Event Mode</th>
                            <td>{{ ucfirst($event->event_mode ?? '—') }}</td>
                        </tr>
                        <tr>
                            <th>Points</th>
                            <td>
                                {{ $event->pointsCategory->first ?? '—' }} (First),
                                {{ $event->pointsCategory->second ?? '—' }} (Second),
                                {{ $event->pointsCategory->third ?? '—' }} (Third)
                            </td>
                        </tr>
                    </tbody>
                </table>

                {{-- 🔹 Description --}}
                <h5 class="text-secondary mt-3">Description</h5>
                <p>{{ $event->description ?? 'No description provided.' }}</p>

                {{-- 🔹 Rules --}}
                <h5 class="text-secondary mt-3">Rules</h5>
                <ul>
                    @forelse($event->rules as $rule)
                        <li>{{ $rule->rule }}</li>
                    @empty
                        <li>No rules defined.</li>
                    @endforelse
                </ul>

                {{-- 🔹 Judges --}}
                <h5 class="text-secondary mt-3">Judges</h5>
                <ul>
                    @forelse($event->judges as $judge)
                        <li><strong>{{ $judge->name }}</strong> — {{ $judge->designation ?? '—' }}</li>
                    @empty
                        <li>No judges assigned.</li>
                    @endforelse
                </ul>

                <h5 class="text-secondary mt-3">Coordinators</h5>
                <ul>
                    @forelse($event->coordinators as $coord)
                        <li>
                            <strong>{{ $coord->name }}</strong> — {{ $coord->email ?? '' }}
                            @if($coord->contact_number) — {{ $coord->contact_number }} @endif
                        </li>
                    @empty
                        <li>No coordinators assigned.</li>
                    @endforelse
                </ul>

                {{-- 🔹 Venues --}}
                <h5 class="text-secondary mt-3">Venues</h5>
                <ul>
                    @forelse($event->venues as $venue)
                        <li>{{ $venue->name }} — {{ $venue->address ?? '' }}</li>
                    @empty
                        <li>No venues defined.</li>
                    @endforelse
                </ul>

                {{-- 🔹 Eligibility --}}
                <h5 class="text-secondary mt-3">Eligibility</h5>
                <ul>
                    @forelse($event->eligibilities as $elig)
                        <li><strong>{{ $elig->type }}</strong>: {{ $elig->details }}</li>
                    @empty
                        <li>No eligibility restrictions.</li>
                    @endforelse
                </ul>
            </section>

            <div class="page-break"></div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('printBtn').addEventListener('click', function () {
        const printContents = document.getElementById('printArea').innerHTML;

        const w = window.open('', '_blank');
        w.document.write(`
            <html>
                <head>
                    <title>All Events - Talents Meet 2025</title>
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        body { color: #000; font-size: 13px; margin: 20px; background: #fff; }
                        h1 { color: #007bff; margin-bottom: 10px; font-weight: 700; text-align: center; }
                        h3 { color: #007bff; margin-bottom: 10px; font-weight: 700; }
                        h5 { color: #444; margin-top: 18px; font-weight: 600; }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { border: 1px solid #ccc; padding: 6px 10px; text-align: left; vertical-align: middle; }
                        th { width: 30%; background: #f8f9fa; }
                        .page-break { page-break-after: always; }
                        ul { margin: 0 0 12px 18px; padding: 0; }
                        p { margin: 3px 0; }
                        img { max-width: 100%; border-radius: 6px; margin-bottom: 10px; }
                    </style>
                </head>
                <body>
                    <h1>All Events - Talents Meet 2025</h1>
                    ${printContents}
                </body>
            </html>
        `);
        w.document.close();
        w.focus();
        setTimeout(() => {
            w.print();
        }, 400);
    });
});
</script>

<style>
@media print {
    .no-print { display: none !important; }
    .page-break { page-break-after: always; }
}
</style>
@endsection
