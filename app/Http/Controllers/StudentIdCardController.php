<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentIdCardController extends Controller
{
    /**
     * Download ID card for currently logged-in student.
     */
    public function downloadForStudent()
    {
        if (!Setting::isIdCardDownloadOpen()) {
            return back()->with('error', 'ID card download is currently closed by the administrator.');
        }

        $user = Auth::user();
        $student = $user->studentProfile;

        if (!$student) {
            return back()->with('error', 'Student profile not found.');
        }

        $student->load(['institution.stream', 'category', 'participations.event']);

        return $this->generatePdf(
            collect([$student]),
            'id-card-' . ($student->chest_no ?? 'student-' . $student->id) . '.pdf',
            'non-stage'
        );
    }

    /**
     * Download ID card for a single student (Institution context).
     */
    public function downloadForInstitution(Student $student)
    {
        if (!Setting::isIdCardDownloadOpen()) {
            return back()->with('error', 'ID card download is currently closed by the administrator.');
        }

        $institutionId = Auth::user()->institutionAccount->id ?? null;

        if (!$institutionId || $student->institution_id !== $institutionId) {
            abort(403, 'Unauthorized access to this student ID card.');
        }

        $student->load(['institution.stream', 'category', 'participations.event']);

        return $this->generatePdf(
            collect([$student]),
            'id-card-' . ($student->chest_no ?? 'student-' . $student->id) . '.pdf',
            'non-stage'
        );
    }

    /**
     * Download ID cards in bulk for all students of this institution.
     */
    public function downloadAllForInstitution()
    {
        if (!Setting::isIdCardDownloadOpen()) {
            return back()->with('error', 'ID card download is currently closed by the administrator.');
        }

        $institution = Auth::user()->institutionAccount;

        if (!$institution) {
            abort(403, 'Institution profile not found.');
        }

        $students = Student::with(['institution.stream', 'category', 'participations.event'])
            ->where('institution_id', $institution->id)
            ->orderBy('chest_no')
            ->orderBy('name')
            ->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'No students found to generate ID cards.');
        }

        $filename = 'id-cards-' . \Illuminate\Support\Str::slug($institution->name ?? 'institution') . '.pdf';

        return $this->generatePdf($students, $filename, 'non-stage');
    }

    /**
     * Download ID card for a single student (Admin context - non-stage).
     */
    public function downloadForAdmin(Student $student)
    {
        $student->load(['institution.stream', 'category', 'participations.event']);

        return $this->generatePdf(
            collect([$student]),
            'id-card-' . ($student->chest_no ?? 'student-' . $student->id) . '.pdf',
            'non-stage'
        );
    }

    /**
     * Download ID cards in bulk for all students, with optional institution filter (Admin context - non-stage).
     */
    public function downloadAllForAdmin(Request $request)
    {
        $query = Student::with(['institution.stream', 'category', 'participations.event']);

        if ($request->filled('institution_id')) {
            $query->where('institution_id', $request->institution_id);
        }

        $students = $query->orderBy('chest_no')->orderBy('name')->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'No students found to generate ID cards.');
        }

        $filename = 'all-students-id-cards.pdf';

        return $this->generatePdf($students, $filename, 'non-stage');
    }

    /**
     * Download Stage ID card for a single student (Admin context only).
     */
    public function downloadStageForAdmin(Student $student)
    {
        $student->load(['institution.stream', 'category', 'participations.event']);

        $hasStageEvents = $student->participations->contains(
            fn($p) => strtolower($p->event?->event_mode ?? '') === 'stage'
        );

        if (!$hasStageEvents) {
            return back()->with('error', 'This student is not registered for any stage events.');
        }

        return $this->generatePdf(
            collect([$student]),
            'stage-id-card-' . ($student->chest_no ?? 'student-' . $student->id) . '.pdf',
            'stage'
        );
    }

    /**
     * Download Stage ID cards in bulk for all students with stage events (Admin context only).
     */
    public function downloadAllStageForAdmin(Request $request)
    {
        $query = Student::with(['institution.stream', 'category', 'participations.event'])
            ->whereHas('participations.event', fn($q) => $q->where('event_mode', 'stage'));

        if ($request->filled('institution_id')) {
            $query->where('institution_id', $request->institution_id);
        }

        $students = $query->orderBy('chest_no')->orderBy('name')->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'No students with registered stage events found to generate stage ID cards.');
        }

        return $this->generatePdf($students, 'all-students-stage-id-cards.pdf', 'stage');
    }

    /**
     * Internal helper to render the PDF via DomPDF.
     */
    protected function generatePdf($students, string $filename, string $mode = 'non-stage')
    {
        ini_set('memory_limit', '512M');
        set_time_limit(300);

        $siteName = Setting::get('site_name', "SNEC TalentsMeet '26");
        $headerText = Setting::get('header_text', 'Official Participant Identity Card');

        $qrImages = [];
        if ($mode === 'stage') {
            $qrOptions = new QROptions([
                'outputInterface' => QRGdImagePNG::class,
                'scale'           => 6,
                'quietzoneSize'   => 2,
                'outputBase64'    => true,
            ]);
            $qrGenerator = new QRCode($qrOptions);

            foreach ($students as $student) {
                $qrImages[$student->id] = $qrGenerator->render($student->getStagePassUrl());
            }
        }

        $pdf = Pdf::loadView('pdf.student-id-card', [
            'students' => $students,
            'siteName' => $siteName,
            'headerText' => $headerText,
            'mode' => $mode,
            'qrImages' => $qrImages,
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download($filename);
    }
}
