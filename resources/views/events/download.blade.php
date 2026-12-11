<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Talents Meet 2025 - Events List</title>
    <style>
        .body {
            font-family: 'Noto Sans Malayalam', 'Kartika', sans-serif;
        }
    </style>
</head>
<body>

    <!-- Header with Logo -->
    <div>
        <!-- <img src="{{ public_path('assets/images/logo.png') }}" alt="Talents Meet 2025 Logo"> -->
        <h1>Talents Meet 2025 - Events List</h1>
    </div>

    <!-- Events Table -->
    <table class="events-table">
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Category</th>
                <th>Section</th>
                <th>Mode</th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
                <tr>
                    <td>{{ $event->name }}</td>
                    <td>{{ $event->pointsCategory->point_category ?? 'N/A' }}</td>
                    <td>@if($event->categories->count())
                                {{ $event->categories->pluck('name')->join(', ') }}
                            @else
                                —
                            @endif</td>
                    <td>{{ $event->event_mode ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
