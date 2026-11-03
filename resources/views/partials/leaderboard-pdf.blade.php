<!DOCTYPE html>
<html>
<head>
    <title>Talents Meet 2025 - Leaderboard</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background: #000; color: #fff; }
        h2 { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Institutions Wise Leaderboard</h2>
    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Institution</th>
                <th>Total Points</th>
            </tr>
        </thead>
        <tbody>
            @foreach($institutionLeaderboard as $key => $inst)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $inst->institution->name ?? '—' }}</td>
                <td>{{ $inst->total_points }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Section Wise Leaderboard</h2>
@php
    $allCategories = $categoryLeaderboard->pluck('category_name')->unique()->toArray();
    $allInstitutions = $institutionLeaderboard->pluck('institution', 'institution_id');
@endphp
<table>
    <thead>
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
                <td>{{ $inst->name ?? '—' }}</td>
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
