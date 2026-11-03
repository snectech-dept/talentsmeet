<!DOCTYPE html>
<html>
<head>
    <title>Event Results</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h2 { text-align: center; }
        h4 { margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #777; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="text-align:right;">
        <button onclick="window.print()">🖨 Print</button>
        <button onclick="window.close()">❌ Close</button>
    </div>

    <h2>Talents Meet 2025 - Results</h2>
    <x-results.table :events="$events" :students="$students" />
</body>
</html>
