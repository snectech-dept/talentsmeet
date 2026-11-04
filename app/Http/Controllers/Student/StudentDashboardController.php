<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\Result;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Check whether the student profile exists
        $student = $user->studentProfile;

        if (!$student) {
            return redirect('/')
                ->with('error', 'Your student profile was not found. Please contact the administrator.');
        }

        $studentId = $student->id;
        $institution = $student->institution;

        // Total events available to this student based on institution stream
        $totalEvents = Event::forInstitution($institution)->count();

        // My registered events
        $myEvents = EventParticipant::where(
            'student_id',
            $studentId
        )->count();

        // My winnings
        $myWinnings = Result::whereJsonContains('first', $studentId)
            ->orWhereJsonContains('second', $studentId)
            ->orWhereJsonContains('third', $studentId)
            ->count();

        return view('dashboards.student', compact(
            'totalEvents',
            'myEvents',
            'myWinnings'
        ));
    }
}
