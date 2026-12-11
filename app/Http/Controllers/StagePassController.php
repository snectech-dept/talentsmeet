<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Student;

class StagePassController extends Controller
{
    /**
     * Publicly display student details and registered stage programs when a Stage ID card QR code is scanned.
     */
    public function show(string $token)
    {
        $student = Student::with([
            'institution.stream',
            'category',
            'participations' => function ($q) {
                $q->whereHas('event', fn($eq) => $eq->where('event_mode', 'stage'));
            },
            'participations.event.venues',
            'participations.slot',
        ])->where('qr_token', $token)->firstOrFail();

        $stageParticipations = $student->participations
            ->filter(fn($p) => $p->event && strtolower($p->event->event_mode ?? '') === 'stage')
            ->values();

        $siteName = Setting::get('site_name', "SNEC TalentsMeet '26");

        return view('stage-pass.show', compact('student', 'stageParticipations', 'siteName'));
    }
}
