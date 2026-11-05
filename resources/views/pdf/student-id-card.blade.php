<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Student ID Cards - {{ $siteName ?? "Talents Meet" }}</title>
    <style>
        @page {
            margin: 8mm;
            size: A4 portrait;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        @font-face {
            font-family: 'MalayalamFont';
            src: url('{{ public_path('fonts/AnekMalayalam-Regular.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        @font-face {
            font-family: 'Kartika';
            src: url('{{ public_path('fonts/kartika.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        body {
            font-family: 'MalayalamFont', 'Kartika', 'DejaVu Sans', sans-serif;
            color: #2d3748;
            background: #ffffff;
            -webkit-print-color-adjust: exact;
        }

        .card-wrapper {
            margin: 0 auto;
            page-break-inside: avoid;
            page-break-after: always;
            padding: 10px 0;
        }

        .card-wrapper:last-child {
            page-break-after: avoid;
        }

        .id-card {
            width: 86mm;
            height: 125mm;
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
            border: 1.5px solid #1DB0A8;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        /* Top Header */
        .card-header {
            background: #106E69;
            color: #ffffff;
            text-align: center;
            padding: 10px 8px 8px 8px;
            border-bottom: 3px solid #F7BD35;
        }
        .fest-title {
            font-size: 13pt;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            line-height: 1.2;
            color: #ffffff;
        }
        .fest-subtitle {
            font-size: 7.5pt;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #fbbf24;
            margin-top: 2px;
        }

        /* Badge section for chest number */
        .chest-badge-container {
            text-align: center;
            margin-top: 6px;
            margin-bottom: 4px;
        }
        .chest-badge {
            display: inline-block;
            background: #1e1b4b;
            color: #fbbf24;
            padding: 3px 14px;
            border-radius: 14px;
            font-size: 9pt;
            font-weight: 700;
            letter-spacing: 1px;
            border: 1px dashed #f59e0b;
        }
        .chest-badge .chest-num {
            font-size: 13pt;
            font-weight: 900;
            color: #ffffff;
            margin-left: 4px;
        }

        /* Photo Area */
        .photo-container {
            text-align: center;
            margin: 4px auto 6px auto;
        }
        .photo-frame {
            width: 75px;
            height: 85px;
            margin: 0 auto;
            border-radius: 6px;
            border: 2px solid #1DB0A8;
            padding: 2px;
            background: #ffffff;
            display: inline-block;
        }
        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 4px;
            display: block;
        }
        .photo-placeholder {
            width: 100%;
            height: 100%;
            background: #e2e8f0;
            border-radius: 4px;
            line-height: 85px;
            font-size: 8pt;
            color: #64748b;
            text-align: center;
            font-weight: 600;
        }

        /* Student Name */
        .student-name {
            text-align: center;
            font-size: 11pt;
            font-weight: 800;
            color: #1e1b4b;
            text-transform: uppercase;
            padding: 0 10px;
            margin-bottom: 2px;
            line-height: 1.2;
        }

        .student-role {
            text-align: center;
            font-size: 7.5pt;
            font-weight: 700;
            color: #059669;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }

        /* Info Table */
        .info-table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            font-size: 7.5pt;
        }
        .info-table td {
            padding: 2.5px 4px;
            vertical-align: top;
        }
        .info-label {
            font-weight: 700;
            color: #475569;
            width: 28%;
            text-transform: uppercase;
            font-size: 6.8pt;
        }
        .info-colon {
            width: 3%;
            font-weight: bold;
            color: #64748b;
        }
        .info-value {
            font-weight: 600;
            color: #0f172a;
            width: 69%;
        }

        /* Registered Events Pill */
        .events-strip {
            width: 90%;
            margin: 6px auto 0 auto;
            background: #f1f5f9;
            border-radius: 5px;
            padding: 4px 6px;
            font-size: 6.5pt;
            line-height: 1.3;
            max-height: 38px;
            overflow: hidden;
            border-left: 3px solid #1DB0A8;
        }
        .events-strip strong {
            color: #334155;
            text-transform: uppercase;
            font-size: 6.5pt;
            display: block;
            margin-bottom: 1px;
        }

        /* Footer */
        .card-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: #1e1b4b;
            color: #e2e8f0;
            padding: 5px 8px;
            text-align: center;
            font-size: 6.5pt;
            border-top: 2px solid #f59e0b;
        }
        .card-footer .auth-sign {
            display: inline-block;
            float: right;
            border-top: 1px solid #94a3b8;
            padding-top: 1px;
            font-size: 6pt;
            color: #cbd5e1;
        }
        .card-footer .id-number {
            display: inline-block;
            float: left;
            font-size: 6pt;
            color: #fbbf24;
            font-weight: bold;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>

@foreach($students as $student)
    <div class="card-wrapper">
        <div class="id-card">
            {{-- Header --}}
            <div class="card-header">
                <div class="fest-title">{{ $siteName ?? 'SNEC TalentsMeet \'25' }}</div>
                <div class="fest-subtitle">{{ $headerText ?? 'Official Participant Identity Card' }}</div>
            </div>

            {{-- Chest No Badge --}}
            <div class="chest-badge-container">
                <span class="chest-badge">
                    CHEST NO: <span class="chest-num">{{ $student->chest_no ?? 'N/A' }}</span>
                </span>
            </div>

            {{-- Photo --}}
            <div class="photo-container">
                <div class="photo-frame">
                    @php
                        $photoSrc = null;
                        if (!empty($student->profile_photo)) {
                            $fullPhotoPath = storage_path('app/public/' . $student->profile_photo);
                            if (file_exists($fullPhotoPath)) {
                                $photoData = @file_get_contents($fullPhotoPath);
                                if ($photoData) {
                                    $photoType = pathinfo($fullPhotoPath, PATHINFO_EXTENSION);
                                    $photoSrc = 'data:image/' . $photoType . ';base64,' . base64_encode($photoData);
                                }
                            }
                        }
                    @endphp

                    @if($photoSrc)
                        <img src="{{ $photoSrc }}" alt="Photo">
                    @else
                        <div class="photo-placeholder">PHOTO</div>
                    @endif
                </div>
            </div>

            {{-- Student Name & Role --}}
            <div class="student-name">{{ $student->name }}</div>
            <div class="student-role">â˜… Participant â˜…</div>

            {{-- Details Table --}}
            <table class="info-table">
                <tr>
                    <td class="info-label">Reg ID</td>
                    <td class="info-colon">:</td>
                    <td class="info-value">#{{ $student->id }}</td>
                </tr>
                <tr>
                    <td class="info-label">College</td>
                    <td class="info-colon">:</td>
                    <td class="info-value">{{ $student->institution?->name ?? 'N/A' }}</td>
                </tr>
                @if($student->institution?->stream?->name)
                <tr>
                    <td class="info-label">Stream</td>
                    <td class="info-colon">:</td>
                    <td class="info-value">{{ $student->institution->stream->name }}</td>
                </tr>
                @endif
                <tr>
                    <td class="info-label">Section</td>
                    <td class="info-colon">:</td>
                    <td class="info-value">{{ $student->category?->name ?? 'N/A' }}</td>
                </tr>
                @if($student->phone)
                <tr>
                    <td class="info-label">Contact</td>
                    <td class="info-colon">:</td>
                    <td class="info-value">{{ $student->phone }}</td>
                </tr>
                @endif
            </table>

            {{-- Registered Events list if any --}}
            @php
                $participations = $student->participations ?? collect();
            @endphp
            @if($participations->isNotEmpty())
                <div class="events-strip">
                    <strong>Events ({{ $participations->count() }}):</strong>
                    {{ $participations->map(fn($p) => $p->event?->name)->filter()->join(', ') }}
                </div>
            @endif

            {{-- Footer --}}
            <div class="card-footer">
                <span class="id-number">REG-{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</span>
                <span class="auth-sign">Authorized Signatory</span>
                <div class="clear"></div>
            </div>
        </div>
    </div>
@endforeach

</body>
</html>

