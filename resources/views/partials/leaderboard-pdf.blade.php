<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Talents Meet - Leaderboard</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9pt; color: #1e293b; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; table-layout: fixed; }
        th, td { border: 1px solid #334155; padding: 6px 8px; text-align: center; }
        th { background: #0f766e; color: #fff; font-size: 9pt; }
        h2 { text-align: center; margin-top: 15px; margin-bottom: 15px; color: #0f766e; font-size: 14pt; }
        h3 { margin-top: 15px; margin-bottom: 8px; color: #134e4a; font-size: 11pt; border-bottom: 1.5px solid #0f766e; padding-bottom: 4px; }
        .page-break { page-break-after: always; }
        .badge { display: inline-block; padding: 2px 6px; font-size: 8pt; border: 1px solid #cbd5e1; border-radius: 3px; background: #f8fafc; }
    </style>
</head>
<body>
    <h2>Talents Meet - Leaderboard</h2>

    {{-- Overall Institutions Leaderboard --}}
    <h3>Overall Institutions Wise Leaderboard (All Streams)</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Rank</th>
                <th style="width: 50%; text-align: left; padding-left: 10px;">Institution</th>
                <th style="width: 20%;">Stream</th>
                <th style="width: 20%;">Total Points</th>
            </tr>
        </thead>
        <tbody>
            @foreach($institutionLeaderboard as $key => $inst)
            <tr>
                <td><strong>{{ $key + 1 }}</strong></td>
                <td style="text-align: left; padding-left: 10px;">{{ $inst->institution->name ?? '—' }}</td>
                <td>{{ $inst->institution->stream->name ?? '—' }}</td>
                <td><strong>{{ $inst->total_points }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Stream-wise Leaderboards --}}
    @if(isset($streams))
        @foreach($streams as $stream)
            @php
                $streamLeaderboard = $institutionLeaderboard->filter(function($item) use ($stream) {
                    return $item->institution && $item->institution->stream_id == $stream->id;
                })->values();
            @endphp
            @if($streamLeaderboard->count())
                <h3>{{ $stream->name }} - Leaderboard</h3>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 12%;">Rank</th>
                            <th style="width: 68%; text-align: left; padding-left: 10px;">Institution</th>
                            <th style="width: 20%;">Total Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($streamLeaderboard as $sKey => $sInst)
                        <tr>
                            <td><strong>{{ $sKey + 1 }}</strong></td>
                            <td style="text-align: left; padding-left: 10px;">{{ $sInst->institution->name ?? '—' }}</td>
                            <td><strong>{{ $sInst->total_points }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        @endforeach
    @endif

    <div class="page-break"></div>

    {{-- Section Wise Leaderboard --}}
    <h2>Section Wise Leaderboard</h2>
    @php
        $allCategories = $categoryLeaderboard->pluck('category_name')->unique()->values()->toArray();
        $allInstitutions = $institutionLeaderboard->pluck('institution', 'institution_id');
    @endphp
    <table>
        <thead>
            <tr>
                <th style="text-align: left; padding-left: 10px;">Institution</th>
                <th>Stream</th>
                @foreach($allCategories as $category)
                    <th>{{ $category }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($allInstitutions as $instId => $inst)
                <tr>
                    <td style="text-align: left; padding-left: 10px; font-weight: bold;">{{ $inst->name ?? '—' }}</td>
                    <td>{{ $inst->stream->name ?? '—' }}</td>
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

</body>
</html>
