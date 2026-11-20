<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Program Participants - {{ $siteName ?? "SNEC Talents' Meet 2026" }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 10mm 10mm 10mm;
        }

        @font-face {
            font-family: 'Poppins';
            src: url('{{ str_replace('\\', '/', public_path('fonts/Poppins-Regular.ttf')) }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'Poppins';
            src: url('{{ str_replace('\\', '/', public_path('fonts/Poppins-SemiBold.ttf')) }}') format('truetype');
            font-weight: 600;
            font-style: normal;
        }

        @font-face {
            font-family: 'Poppins';
            src: url('{{ str_replace('\\', '/', public_path('fonts/Poppins-Bold.ttf')) }}') format('truetype');
            font-weight: bold;
            font-style: normal;
        }

        @font-face {
            font-family: 'AnekMalayalam';
            src: url('{{ str_replace('\\', '/', public_path('fonts/AnekMalayalam-Regular.ttf')) }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'kartika';
            src: url('{{ str_replace('\\', '/', public_path('fonts/kartika.ttf')) }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', 'AnekMalayalam', 'kartika', 'DejaVu Sans', sans-serif;
        }

        body {
            font-family: 'Poppins', 'AnekMalayalam', 'kartika', 'DejaVu Sans', sans-serif;
            color: #1e293b;
            background: #ffffff;
            font-size: 9pt;
            line-height: 1.25;
        }

        .event-container {
            margin-bottom: 22px;
            page-break-after: always;
            clear: both;
        }

        .event-container:last-child {
            page-break-after: avoid;
        }

        /* Standard Official Header */
        table.top-header {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 8px;
        }

        table.top-header td {
            vertical-align: middle;
            border: none;
            padding: 2px 4px;
        }

        .top-logo-cell {
            width: 22%;
            text-align: left;
        }

        .top-logo-img {
            max-height: 52px;
            max-width: 130px;
            display: inline-block;
        }

        .top-title-cell {
            width: 54%;
            text-align: center;
        }

        .festival-title {
            font-size: 13pt;
            font-weight: bold;
            color: #0f766e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.15;
        }

        .report-subtitle {
            font-size: 8.5pt;
            font-weight: 600;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2px;
        }

        .filter-tags {
            font-size: 7.5pt;
            color: #0f766e;
            font-weight: 600;
            margin-top: 3px;
        }

        .top-meta-cell {
            width: 24%;
            text-align: right;
            font-size: 7.5pt;
            color: #475569;
            line-height: 1.4;
        }

        .header-rule {
            width: 100%;
            height: 2px;
            background-color: #0f766e;
            margin-bottom: 10px;
            border: none;
        }

        /* Unified Program & Participant Table */
        table.program-table {
            width: 100%;
            border-collapse: collapse;
            border: 1.5px solid #0f766e;
            table-layout: fixed;
            margin-top: 2px;
        }

        /* Banner Row across all 5 columns */
        .banner-row th {
            background-color: #f0fdfa;
            border: 1.5px solid #0f766e;
            border-bottom: 1.5px solid #0f766e;
            padding: 8px 10px;
            text-align: left;
        }

        .banner-title {
            font-size: 12pt;
            font-weight: bold;
            color: #134e4a;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        table.banner-meta-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        table.banner-meta-table td {
            font-size: 8pt;
            color: #334155;
            padding: 0;
            border: none;
            font-weight: normal;
        }

        .meta-label {
            font-weight: 600;
            color: #0f766e;
        }

        /* Columns Header */
        .col-header-row th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-size: 8pt;
            font-weight: bold;
            text-align: center;
            padding: 6px 4px;
            border: 1px solid #0f766e;
            border-bottom: 1.5px solid #0f766e;
        }

        /* Data Rows */
        table.program-table tbody td {
            border: 1px solid #cbd5e1;
            padding: 6px 7px;
            vertical-align: middle;
            font-size: 8.5pt;
        }

        table.program-table tbody tr:nth-child(even) {
            background-color: #fcfcfc;
        }

        /* 5 Columns (Total 100%): Sl No (6%), Chest No (16%), College (46%), Status (14%), Remarks (18%) */
        .col-sl      { width: 6%; text-align: center; font-weight: 600; }
        .col-chest   { width: 16%; text-align: center; font-weight: bold; font-size: 9.5pt; color: #0f172a; }
        .col-college { width: 46%; text-align: left; }
        .col-status  { width: 14%; text-align: center; }
        .col-remarks { width: 18%; text-align: center; }

        .college-title {
            font-weight: 600;
            color: #0f172a;
            line-height: 1.2;
        }

        .college-stream-info {
            display: block;
            font-size: 7.5pt;
            color: #64748b;
            margin-top: 1px;
            font-style: italic;
        }

        .status-text {
            font-weight: 600;
            font-size: 8pt;
            color: #0d9488;
            text-transform: capitalize;
        }

        .empty-row {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-style: italic;
            font-size: 8.5pt;
        }

        .footer-note {
            margin-top: 6px;
            font-size: 7pt;
            color: #94a3b8;
            text-align: right;
        }
    </style>
</head>
<body>

@forelse($events as $event)
    @php
        $participants = $eventParticipants[$event->id] ?? collect();
    @endphp

    <div class="event-container">
        {{-- Standard Top Header with Logo, Center Titles, and Right Metadata --}}
        <table class="top-header">
            <tr>
                <td class="top-logo-cell">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" class="top-logo-img" alt="Logo">
                    @endif
                </td>
                <td class="top-title-cell">
                    <div class="festival-title">{{ $siteName ?? "SNEC TALENTS' MEET 2026" }}</div>
                    <div class="report-subtitle">PROGRAM-WISE REGISTERED PARTICIPANTS</div>
                    @if(!empty($filterSummary))
                        <div class="filter-tags">
                            {{ implode('  •  ', $filterSummary) }}
                        </div>
                    @endif
                </td>
                <td class="top-meta-cell">
                    <div><strong>Date:</strong> {{ date('d M Y') }}</div>
                    <div><strong>Time:</strong> {{ date('h:i A') }}</div>
                    <div><strong>Registered:</strong> {{ $participants->count() }}</div>
                </td>
            </tr>
        </table>

        <div class="header-rule"></div>

        {{-- Unified Program Table with Aligned Borders --}}
        <table class="program-table">
            <thead>
                {{-- Event Info Banner across all columns --}}
                <tr class="banner-row">
                    <th colspan="5">
                        <div class="banner-title">{{ $event->name }}</div>
                        <table class="banner-meta-table">
                            <tr>
                                <td style="width: 28%;">
                                    <span class="meta-label">Category:</span>
                                    {{ $event->pointsCategory->point_category ?? '—' }}
                                </td>
                                <td style="width: 32%;">
                                    <span class="meta-label">Section:</span>
                                    {{ $filteredSection ? $filteredSection->name : ($event->categories->pluck('name')->join(', ') ?: '—') }}
                                </td>
                                <td style="width: 22%;">
                                    <span class="meta-label">Mode:</span>
                                    {{ ucfirst($event->event_mode ?? '—') }}
                                </td>
                                <td style="width: 18%; text-align: right;">
                                    <span class="meta-label">Total:</span>
                                    <b>{{ $participants->count() }}</b>
                                </td>
                            </tr>
                        </table>
                    </th>
                </tr>

                {{-- Column Headers: Chest No, College, Status, Remarks (NO Name, NO UID) --}}
                <tr class="col-header-row">
                    <th class="col-sl">#</th>
                    <th class="col-chest">Chest No</th>
                    <th class="col-college">College / Institution</th>
                    <th class="col-status">Status</th>
                    <th class="col-remarks">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($participants as $p)
                    <tr>
                        <td class="col-sl">{{ $loop->iteration }}</td>
                        <td class="col-chest">{{ $p->student->chest_no ?? '—' }}</td>
                        <td class="col-college">
                            <div class="college-title">{{ $p->institution->name ?? '—' }}</div>
                            @if($p->institution?->stream)
                                <span class="college-stream-info">Stream: {{ $p->institution->stream->name }}</span>
                            @endif
                        </td>
                        <td class="col-status">
                            <span class="status-text">{{ ucfirst($p->status) }}</span>
                        </td>
                        <td class="col-remarks"></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-row">
                            No registered students found for this program.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer-note">
            Generated on {{ date('d-m-Y h:i A') }} | {{ $siteName ?? "SNEC Talents' Meet 2026" }}
        </div>
    </div>
@empty
    <div style="text-align: center; padding: 40px; font-size: 11pt; color: #64748b;">
        <h3>No programs or participants found matching the selected filter criteria.</h3>
    </div>
@endforelse

</body>
</html>
