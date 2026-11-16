<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Attendance Sheet - {{ $institution->name }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm 10mm 8mm 10mm;
        }

        @font-face {
            font-family: 'kartika';
            src: url('{{ str_replace('\\', '/', public_path('fonts/kartika.ttf')) }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        @font-face {
            font-family: 'kartika';
            src: url('{{ str_replace('\\', '/', public_path('fonts/kartika.ttf')) }}') format('truetype');
            font-weight: bold;
            font-style: normal;
        }

        @font-face {
            font-family: 'kartika';
            src: url('{{ str_replace('\\', '/', public_path('fonts/kartika.ttf')) }}') format('truetype');
            font-weight: 600;
            font-style: normal;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'kartika', sans-serif;
        }

        body {
            font-family: 'kartika', sans-serif;
            color: #000;
            background: #fff;
            font-size: 9pt;
            line-height: 1.2;
        }

        /* Full-width Attendance Table */
        table.sheet-table {
            width: 100%;
            border-collapse: collapse;
            border: 1.5px solid #000;
            margin: 0;
            table-layout: fixed;
            font-family: 'kartika', sans-serif;
        }

        table.sheet-table th,
        table.sheet-table td {
            border: 1px solid #000;
            vertical-align: middle;
            padding: 4px 6px;
            font-family: 'kartika', sans-serif;
        }

        /* Institution Header Row */
        .institution-row th {
            background-color: #fff;
            color: #000;
            text-align: left;
            font-size: 10.5pt;
            font-weight: bold;
            padding: 6px 10px;
            border-bottom: 1.5px solid #000;
            letter-spacing: 0.3px;
            font-family: 'kartika', sans-serif;
        }

        .institution-row .inst-title {
            text-transform: uppercase;
        }

        .institution-row .inst-meta {
            font-size: 9pt;
            font-weight: normal;
            color: #333;
            margin-left: 12px;
        }

        /* Column Headers Row */
        .header-row th {
            background-color: #f7fafc;
            color: #000;
            font-size: 9pt;
            font-weight: bold;
            text-align: center;
            padding: 6px 4px;
            border-bottom: 1.5px solid #000;
            font-family: 'kartika', sans-serif;
        }

        /* Column Widths (Sum = 100%) */
        .col-sl      { width: 4.5%; text-align: center; }
        .col-photo   { width: 8.5%; text-align: center; }
        .col-uid     { width: 8.5%; text-align: center; }
        .col-name    { width: 20%;  text-align: left; }
        .col-section { width: 13%;  text-align: center; }
        .col-item    { width: 23%;  text-align: left; }
        .col-sign    { width: 11.5%; text-align: center; }
        .col-remarks { width: 11%;  text-align: center; }

        /* Student Data Cells */
        tbody td {
            height: 68px;
            font-size: 8.5pt;
            font-family: 'kartika', sans-serif;
        }

        .td-sl {
            text-align: center;
            font-weight: bold;
            font-size: 9pt;
        }

        .td-photo {
            text-align: center;
            padding: 3px !important;
        }

        .photo-img {
            width: 48px;
            height: 60px;
            display: inline-block;
            border: 1px solid #444;
        }

        .photo-blank {
            width: 48px;
            height: 60px;
            line-height: 58px;
            font-size: 7pt;
            color: #888;
            border: 1px dashed #aaa;
            text-align: center;
            display: inline-block;
            background: #fafafa;
            font-weight: bold;
        }

        .td-uid {
            text-align: center;
            font-weight: bold;
            font-size: 9pt;
        }

        .td-name {
            text-align: left;
            font-weight: bold;
            font-size: 8.5pt;
            text-transform: uppercase;
            padding-left: 8px;
        }

        .td-section {
            text-align: center;
            font-size: 9pt;
            font-family: 'kartika', sans-serif !important;
        }

        .td-item {
            text-align: left;
            padding: 4px 6px;
            font-size: 8.5pt;
            line-height: 1.35;
            font-family: 'kartika', sans-serif !important;
        }

        .item-line {
            display: block;
            padding: 1px 0;
            font-family: 'kartika', sans-serif !important;
        }

        .no-item {
            color: #888;
            font-style: italic;
            font-size: 7.5pt;
        }

        .td-sign {
            text-align: center;
            height: 68px;
        }

        .td-remarks {
            text-align: center;
            height: 68px;
        }

        /* Page break styling */
        tr {
            page-break-inside: avoid;
        }

        /* Top Header with Logo */
        .top-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3.5mm;
        }

        .top-header td {
            border: none;
            vertical-align: middle;
            padding: 0;
        }

        .top-logo-cell {
            width: 25%;
            text-align: left;
        }

        .top-logo-img {
            max-height: 48px;
            max-width: 160px;
            display: inline-block;
        }

        .top-title-cell {
            width: 50%;
            text-align: center;
        }

        .festival-name {
            font-size: 14pt;
            font-weight: bold;
            color: #106E69;
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1.1;
        }

        .sheet-title {
            font-size: 11pt;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 2px;
        }

        .top-meta-cell {
            width: 25%;
            text-align: right;
            font-size: 8pt;
            color: #475569;
            line-height: 1.4;
        }
    </style>
</head>
<body>

@php
    $logoBase64 = null;
    $possibleLogos = [
        public_path('assets/images/attendance-logo.png'),
        public_path('assets/images/logo-badge.png'),
        public_path('assets/images/1-01.png'),
        public_path('assets/images/logo.png'),
    ];

    if (\App\Models\Setting::get('logo')) {
        array_unshift($possibleLogos, storage_path('app/public/' . \App\Models\Setting::get('logo')));
    }

    foreach ($possibleLogos as $path) {
        if ($path && file_exists($path)) {
            try {
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $srcImg = null;
                if (in_array($ext, ['jpg','jpeg']) && function_exists('imagecreatefromjpeg')) {
                    $srcImg = @imagecreatefromjpeg($path);
                } elseif ($ext === 'png' && function_exists('imagecreatefrompng')) {
                    $srcImg = @imagecreatefrompng($path);
                }
                if ($srcImg) {
                    $origW = imagesx($srcImg);
                    $origH = imagesy($srcImg);
                    // Max logo size 150x80 for the header
                    $maxW = 150; $maxH = 80;
                    $ratio = min($maxW / max($origW,1), $maxH / max($origH,1));
                    $newW = (int)round($origW * $ratio);
                    $newH = (int)round($origH * $ratio);
                    $thumb = imagecreatetruecolor($newW, $newH);
                    // Transparent background for PNG
                    imagefill($thumb, 0, 0, imagecolorallocate($thumb, 255, 255, 255));
                    imagecopyresampled($thumb, $srcImg, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
                    imagedestroy($srcImg);
                    ob_start();
                    imagepng($thumb, null, 6);
                    imagedestroy($thumb);
                    $logoData = ob_get_clean();
                    $logoBase64 = 'data:image/png;base64,' . base64_encode($logoData);
                    unset($logoData);
                    break;
                }
                // Fallback for small files
                $filesize = @filesize($path);
                if ($filesize && $filesize < 100000) {
                    $data = @file_get_contents($path);
                    if ($data) {
                        $mimeExt = $ext === 'jpg' ? 'jpeg' : $ext;
                        $logoBase64 = 'data:image/' . $mimeExt . ';base64,' . base64_encode($data);
                        unset($data);
                        break;
                    }
                }
            } catch (\Throwable $e) {
                $logoBase64 = null;
            }
        }
    }
@endphp

    {{-- Top Header with Logo --}}
    <table class="top-header">
        <tr>
            <td class="top-logo-cell">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" class="top-logo-img" alt="Logo">
                @endif
            </td>
            <td class="top-title-cell">
                <div class="festival-name">{{ $siteName ?? "SNEC Talents Meet '26" }}</div>
                <div class="sheet-title">PARTICIPANT ATTENDANCE SHEET</div>
            </td>
            <td class="top-meta-cell">
                <div><strong>Date:</strong> {{ date('d M Y') }}</div>
                <div><strong>Total Students:</strong> {{ $students->count() }}</div>
            </td>
        </tr>
    </table>

    <table class="sheet-table">
        <thead>
            {{-- Institution Header at the very top of the table --}}
            <tr class="institution-row">
                <th colspan="8">
                    <span class="inst-title">Institution: {{ $institution->name }}</span>
                    @if($institution->stream)
                        <span class="inst-meta">(Stream: {{ $institution->stream->name }} &nbsp;|&nbsp; Code: {{ $institution->code ?? $institution->id }})</span>
                    @elseif($institution->code)
                        <span class="inst-meta">(Code: {{ $institution->code }})</span>
                    @endif
                </th>
            </tr>
            {{-- Column Headers --}}
            <tr class="header-row">
                <th class="col-sl">Sl. No</th>
                <th class="col-photo">Photo</th>
                <th class="col-uid">UID</th>
                <th class="col-name">Name</th>
                <th class="col-section">Section</th>
                <th class="col-item">Item</th>
                <th class="col-sign">Sign</th>
                <th class="col-remarks">Remarks</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td class="col-sl td-sl">{{ $loop->iteration }}</td>

                    {{-- Student Photo --}}
                    <td class="col-photo td-photo">
                        @php
                            $photoSrc = null;
                            if (!empty($student->profile_photo)) {
                                $fullPhotoPath = storage_path('app/public/' . $student->profile_photo);
                                if (file_exists($fullPhotoPath)) {
                                    try {
                                        // Resize to thumbnail (max 48x60) to save memory
                                        $ext = strtolower(pathinfo($fullPhotoPath, PATHINFO_EXTENSION));
                                        $srcImg = null;
                                        if (in_array($ext, ['jpg','jpeg']) && function_exists('imagecreatefromjpeg')) {
                                            $srcImg = @imagecreatefromjpeg($fullPhotoPath);
                                        } elseif ($ext === 'png' && function_exists('imagecreatefrompng')) {
                                            $srcImg = @imagecreatefrompng($fullPhotoPath);
                                        } elseif ($ext === 'gif' && function_exists('imagecreatefromgif')) {
                                            $srcImg = @imagecreatefromgif($fullPhotoPath);
                                        } elseif ($ext === 'webp' && function_exists('imagecreatefromwebp')) {
                                            $srcImg = @imagecreatefromwebp($fullPhotoPath);
                                        }
                                        if ($srcImg) {
                                            $origW = imagesx($srcImg);
                                            $origH = imagesy($srcImg);
                                            $maxW = 48; $maxH = 60;
                                            $ratio = min($maxW / $origW, $maxH / $origH);
                                            $newW = (int)round($origW * $ratio);
                                            $newH = (int)round($origH * $ratio);
                                            $thumb = imagecreatetruecolor($newW, $newH);
                                            imagecopyresampled($thumb, $srcImg, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
                                            imagedestroy($srcImg);
                                            ob_start();
                                            imagejpeg($thumb, null, 70);
                                            imagedestroy($thumb);
                                            $photoData = ob_get_clean();
                                            $photoSrc = 'data:image/jpeg;base64,' . base64_encode($photoData);
                                            unset($photoData);
                                        } else {
                                            // Fallback: read raw (small files only)
                                            $filesize = filesize($fullPhotoPath);
                                            if ($filesize && $filesize < 200000) {
                                                $photoData = @file_get_contents($fullPhotoPath);
                                                if ($photoData) {
                                                    $mimeExt = $ext === 'jpg' ? 'jpeg' : $ext;
                                                    $photoSrc = 'data:image/' . $mimeExt . ';base64,' . base64_encode($photoData);
                                                    unset($photoData);
                                                }
                                            }
                                        }
                                    } catch (\Throwable $e) {
                                        $photoSrc = null;
                                    }
                                }
                            }
                        @endphp

                        @if($photoSrc)
                            <img src="{{ $photoSrc }}" class="photo-img" alt="Photo" width="48" height="60">
                        @else
                            <div class="photo-blank">PHOTO</div>
                        @endif
                    </td>

                    {{-- UID / Chest No --}}
                    <td class="col-uid td-uid">
                        {{ $student->chest_no ?? $student->id }}
                    </td>

                    {{-- Student Name --}}
                    <td class="col-name td-name">
                        {{ $student->name }}
                    </td>

                    {{-- Section (Category) --}}
                    <td class="col-section td-section">
                        {{ $student->category?->name ?? '-' }}
                    </td>

                    {{-- Registered Items / Events --}}
                    <td class="col-item td-item">
                        @php
                            $participations = $student->participations ?? collect();
                        @endphp
                        @if($participations->isNotEmpty())
                            @foreach($participations as $p)
                                @if($p->event)
                                    <span class="item-line">{{ $p->event->name }}</span>
                                @endif
                            @endforeach
                        @else
                            <span class="no-item">-</span>
                        @endif
                    </td>

                    {{-- Sign Box (Empty for signature) --}}
                    <td class="col-sign td-sign"></td>

                    {{-- Remarks Box --}}
                    <td class="col-remarks td-remarks"></td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 25px; color: #666; font-size: 10pt;">
                        No students found for this institution.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
