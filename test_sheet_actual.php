<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$institution = App\Models\Institution::first();
$institution->load('stream');

$students = $institution->students()
    ->with(['category', 'participations.event'])
    ->orderBy('chest_no')
    ->orderBy('name')
    ->get();

$siteName = App\Models\Setting::get('site_name', "SNEC TalentsMeet '26");

$pdf = Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.attendance-sheet', [
    'institution' => $institution,
    'students'    => $students,
    'siteName'    => $siteName,
]);

$pdf->setPaper('a4', 'landscape');
$output = $pdf->output();
file_put_contents('test_sheet_actual.pdf', $output);
echo "test_sheet_actual.pdf generated: " . strlen($output) . " bytes\n";

