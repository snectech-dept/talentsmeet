<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Talent ID - {{ $siteName ?? 'SNEC Talents Meet 2026' }}</title>
    <style>
        @page {
            margin: 8mm 6mm;
            size: A4 portrait;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        @font-face {
            font-family: 'Poppins';
            src: url('{{ public_path('fonts/Poppins-Bold.ttf') }}') format('truetype');
            font-weight: bold;
            font-style: normal;
        }

        @font-face {
            font-family: 'Poppins';
            src: url('{{ public_path('fonts/Poppins-BoldItalic.ttf') }}') format('truetype');
            font-weight: bold;
            font-style: italic;
        }

        @font-face {
            font-family: 'AnekMalayalam';
            src: url('{{ public_path('fonts/AnekMalayalam-Regular.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        body {
            font-family: 'Poppins', 'AnekMalayalam', 'Helvetica', 'Arial', sans-serif;
            color: #ffffff;
            background: #ffffff;
            -webkit-print-color-adjust: exact;
        }

        .pass-wrapper {
            margin: 0 auto 8mm auto;
            page-break-inside: avoid;
            width: 198mm;
        }

        /* Dotted cut line between passes */
        .cut-guide {
            text-align: center;
            font-size: 6pt;
            color: #94a3b8;
            letter-spacing: 2px;
            margin-bottom: 2mm;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 1mm;
        }

        /* ID Card Container matching official vector artwork proportions (2.828 : 1) */
        .card-container {
            position: relative;
            width: 198mm;
            height: 70mm;
            overflow: hidden;
            border-radius: 6px;
        }

        /* Vector background template */
        .card-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 198mm;
            height: 70mm;
            z-index: 1;
        }

        /* Student Photo Box (aligned over vector placeholder) */
        .photo-box {
            position: absolute;
            left: 7.17%;
            top: 35.60%;
            width: 12.77%;
            height: 43.99%;
            z-index: 10;
            overflow: hidden;
            border-radius: 4px;
            background: #000000;
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            background: #1e293b;
            color: #94a3b8;
            font-size: 6.5pt;
            font-weight: bold;
            text-align: center;
            line-height: 30mm;
            letter-spacing: 1px;
        }

        /* Student Details Area (Right Panel Top) */
        .student-info {
            position: absolute;
            left: 35.82%;
            top: 2%;
            width: 48%;
            z-index: 10;
            color: #ffffff;
        }

        .student-tbl {
            width: 100%;
            border-collapse: collapse;
        }

        /* Chest No: Poppins Bold Italic */
        .chest-row {
            font-family: 'Poppins', sans-serif;
            font-size: 14pt;
            font-weight: bold;
            font-style: italic;
            line-height: 1.0;
            color: #ffffff;
            letter-spacing: 0.5px;
            padding-bottom: 2px;
        }

        /* Name, Section, Institution: Poppins Bold */
        .lbl {
            font-family: 'Poppins', sans-serif;
            width: 56px;
            font-size: 7.2pt;
            font-weight: bold;
            font-style: normal;
            color: #ffffff;
            vertical-align: top;
            padding: 0.8px 0;
            letter-spacing: 0.3px;
        }

        .sep {
            font-family: 'Poppins', sans-serif;
            width: 8px;
            font-size: 7.2pt;
            font-weight: bold;
            font-style: normal;
            color: #ffffff;
            vertical-align: top;
            text-align: center;
            padding: 0.8px 0;
        }

        .val {
            font-family: 'Poppins', sans-serif;
            font-size: 7.2pt;
            font-weight: bold;
            font-style: normal;
            color: #ffffff;
            vertical-align: top;
            padding: 0.8px 0;
            line-height: 1.2;
        }

        .val-name {
            font-family: 'Poppins', sans-serif;
            font-size: 8pt;
            font-weight: bold;
            font-style: normal;
            text-transform: uppercase;
        }

        .val-sec {
            font-family: 'Poppins', sans-serif;
            font-size: 7.2pt;
            font-weight: bold;
            font-style: normal;
            text-transform: uppercase;
        }

        .val-inst {
            font-family: 'Poppins', sans-serif;
            font-size: 6.2pt;
            font-weight: bold;
            font-style: normal;
            text-transform: uppercase;
            line-height: 1.15;
            max-height: 8.5mm;
            overflow: hidden;
            opacity: 0.95;
        }

        /* Translucent Events Container (Right Panel Middle/Bottom) */
        .events-box {
            position: absolute;
            left: 33.27%;
            top: 36.5%;
            width: 49.94%;
            height: 54%;
            z-index: 10;
            padding: 2mm 3.5mm 1.5mm 3.5mm;
            color: #ffffff;
            overflow: hidden;
        }

        .events-header {
            font-family: 'Poppins', sans-serif;
            font-size: 8.8pt;
            font-weight: bold;
            font-style: italic;
            color: #ffffff;
            letter-spacing: 0.3px;
            margin-bottom: 1.2mm;
        }

        .events-list {
            font-family: 'AnekMalayalam', 'Poppins', sans-serif;
            font-size: 7.2pt;
            font-weight: normal;
            color: #ffffff;
            line-height: 1.25;
            overflow: hidden;
        }

        .event-item {
            margin-bottom: 0.5mm;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .event-bullet {
            display: inline;
            margin-right: 3px;
        }

        /* Medium styles when student has 4 events */
        .events-count-medium .events-header {
            font-size: 8.5pt;
            margin-bottom: 1.0mm;
        }

        .events-count-medium .events-list {
            font-size: 7.0pt;
            line-height: 1.22;
        }

        .events-count-medium .event-item {
            margin-bottom: 0.4mm;
        }

        /* Compact styles when student has 5 or more events */
        .events-count-dense .events-header {
            font-size: 8.2pt;
            margin-bottom: 0.8mm;
        }

        .events-count-dense .events-list {
            font-size: 6.6pt;
            line-height: 1.15;
        }

        .events-count-dense .event-item {
            margin-bottom: 0.3mm;
        }

        /* Stage-only QR code placement inside right side of translucent box */
        .events-box.has-qr {
            width: 37%;
        }

        .qr-box {
            position: absolute;
            left: 71.2%;
            top: 41.5%;
            width: 21.5mm;
            z-index: 11;
            background: #ffffff;
            border-radius: 4px;
            padding: 1.2mm;
            text-align: center;
        }

        .qr-box img {
            width: 19.1mm;
            height: 19.1mm;
            display: block;
            margin: 0 auto;
        }

        .qr-caption {
            font-family: 'Poppins', sans-serif;
            font-size: 4.5pt;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.3px;
            margin-top: 0.6mm;
            line-height: 1;
            text-transform: uppercase;
        }
    </style>
</head>

<body>

    @php
        /**
         * Category / Section Template Resolver
         * - Sanaviyya:        #1DB0A8 -> template_sanaviyya_{mode}.png
         * - Sanaviyya Ulya:   #E14A4E -> template_ulya_{mode}.png
         * - Bakalooriyya:     #96C227 -> template_bakalooriyya_{mode}.png
         * - Majesteer:        #F7BD35 -> template_majesteer_{mode}.png
         * - Other sections:   #1DB0A8 -> template_sanaviyya_{mode}.png
         */
        if (!function_exists('getTemplateFile')) {
            function getTemplateFile(?string $categoryName, string $mode): string
            {
                $raw = strtoupper(trim($categoryName ?? ''));
                $cname = 'sanaviyya'; // Default / other

                if (str_contains($raw, 'ULYA') || str_contains($raw, 'OOLYA')) {
                    $cname = 'ulya';
                } elseif (str_contains($raw, 'BAKALOOR') || str_contains($raw, 'DEGREE')) {
                    $cname = 'bakalooriyya';
                } elseif (str_contains($raw, 'MAJEST') || str_contains($raw, 'PG')) {
                    $cname = 'majesteer';
                }

                $m = ($mode === 'stage') ? 'stage' : 'nonstage';
                return "template_{$cname}_{$m}.png";
            }
        }

        // Helper to convert file to base64
        if (!function_exists('fileToBase64')) {
            function fileToBase64($path, $mime = 'image/png')
            {
                if (!file_exists($path)) {
                    return null;
                }
                $raw = @file_get_contents($path);
                return $raw ? "data:{$mime};base64," . base64_encode($raw) : null;
            }
        }

        // Cache base64 templates so disk is read only once
        $templateCache = [];
        $cardMode = ($mode ?? 'non-stage') === 'stage' ? 'stage' : 'non-stage';
        $qrMap = $qrImages ?? [];

        // Build pass list strictly for the requested mode (Stage or Non-Stage)
        $passes = [];
        foreach ($students as $student) {
            // Collect photo
            $photoSrc = null;
            if (!empty($student->profile_photo)) {
                $fullPath = storage_path('app/public/' . $student->profile_photo);
                if (file_exists($fullPath)) {
                    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                    $mime = in_array($ext, ['jpg', 'jpeg']) ? 'image/jpeg' : 'image/png';
                    $photoSrc = fileToBase64($fullPath, $mime);
                }
            }

            if ($cardMode === 'stage') {
                $stageEvents = $student->participations->filter(fn($p) => strtolower($p->event?->event_mode ?? '') === 'stage');
                if ($stageEvents->isNotEmpty()) {
                    $tplName = getTemplateFile($student->category?->name ?? '', 'stage');
                    if (!isset($templateCache[$tplName])) {
                        $tplPath = public_path('assets/images/id-cards/' . $tplName);
                        $templateCache[$tplName] = fileToBase64($tplPath);
                    }

                    $passes[] = [
                        'type' => 'stage',
                        'student' => $student,
                        'photo' => $photoSrc,
                        'template' => $templateCache[$tplName],
                        'qr' => $qrMap[$student->id] ?? null,
                        'header' => 'Stage Events :',
                        'events' => $stageEvents->map(fn($p) => $p->event?->name)->filter()->values()->all(),
                    ];
                }
            } else {
                $nonStageEvents = $student->participations->filter(fn($p) => strtolower($p->event?->event_mode ?? '') !== 'stage');
                $tplName = getTemplateFile($student->category?->name ?? '', 'nonstage');
                if (!isset($templateCache[$tplName])) {
                    $tplPath = public_path('assets/images/id-cards/' . $tplName);
                    $templateCache[$tplName] = fileToBase64($tplPath);
                }

                $passes[] = [
                    'type' => 'non-stage',
                    'student' => $student,
                    'photo' => $photoSrc,
                    'template' => $templateCache[$tplName],
                    'header' => 'Non-Stage Events :',
                    'events' => $nonStageEvents->isNotEmpty()
                        ? $nonStageEvents->map(fn($p) => $p->event?->name)->filter()->values()->all()
                        : ['General Entry / All Events'],
                ];
            }
        }
    @endphp

    @foreach($passes as $pass)
        @php
            $st = $pass['student'];
            $isStage = ($pass['type'] === 'stage');

            // Institution name with stream
            $instCode = $st->institution?->code ? ($st->institution->code . ' - ') : '';
            $instFull = $instCode . ($st->institution?->name ?? 'N/A');
            if ($st->institution?->stream?->name) {
                $instFull .= ' (' . $st->institution->stream->name . ')';
            }
        @endphp

        <div class="pass-wrapper">
            <div class="cut-guide">&minus; &minus; &minus; &minus; &minus; &minus; &minus; &minus; &minus; &minus; &minus; CUT HERE &minus; &minus; &minus; &minus; &minus; &minus; &minus; &minus; &minus; &minus; &minus;</div>

            <div class="card-container">
                {{-- Background vector artwork matching official Talent ID design --}}
                @if($pass['template'])
                    <img class="card-bg" src="{{ $pass['template'] }}" alt="ID Card Template">
                @endif

                {{-- Student Photo (placed over black placeholder) --}}
                <div class="photo-box">
                    @if($pass['photo'])
                        <img src="{{ $pass['photo'] }}" alt="Photo">
                    @else
                        <div class="photo-placeholder">PHOTO</div>
                    @endif
                </div>

                {{-- Student Details (Chest No, Name, Section, Institution) --}}
                <div class="student-info">
                    <table class="student-tbl">
                        <tr>
                            <td colspan="3" class="chest-row">{{ $st->chest_no ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="lbl">Name</td>
                            <td class="sep">:</td>
                            <td class="val val-name">{{ $st->name }}</td>
                        </tr>
                        <tr>
                            <td class="lbl">Section</td>
                            <td class="sep">:</td>
                            <td class="val val-sec">{{ $st->category?->name ?? 'GENERAL' }}</td>
                        </tr>
                        <tr>
                            <td class="lbl">Institution</td>
                            <td class="sep">:</td>
                            <td class="val val-inst">{{ $instFull }}</td>
                        </tr>
                    </table>
                </div>

                @php
                    $evCount = count($pass['events'] ?? []);
                    $densityClass = $evCount >= 5 ? 'events-count-dense' : ($evCount == 4 ? 'events-count-medium' : '');
                    $hasQr = $isStage && !empty($pass['qr']);
                @endphp
                {{-- Translucent Events Container --}}
                <div class="events-box {{ $densityClass }} {{ $hasQr ? 'has-qr' : '' }}">
                    <div class="events-header">{{ $pass['header'] }}</div>
                    <div class="events-list">
                        @foreach($pass['events'] as $evName)
                            <div class="event-item">
                                <span class="event-bullet">&bull;</span> {{ $evName }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Stage-Only QR Code --}}
                @if($hasQr)
                    <div class="qr-box">
                        <img src="{{ $pass['qr'] }}" alt="Stage Pass QR">
                        <div class="qr-caption">Scan Pass</div>
                    </div>
                @endif
            </div>
        </div>
    @endforeach

</body>
</html>

