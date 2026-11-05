<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$students = App\Models\Student::with(['category', 'participations.event'])->whereIn('chest_no', [855, 856])->get();
foreach ($students as $s) {
    echo "Student: " . $s->name . " (Chest: " . $s->chest_no . ")\n";
    echo "Category: " . ($s->category ? $s->category->name : 'None') . "\n";
    echo "Category raw bytes: " . bin2hex($s->category?->name ?? '') . "\n";
    foreach ($s->participations as $p) {
        echo "  Event: " . ($p->event ? $p->event->name : 'None') . "\n";
        echo "  Event raw bytes: " . bin2hex($p->event?->name ?? '') . "\n";
    }
}

