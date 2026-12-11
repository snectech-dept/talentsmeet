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
        $studentId = $user->studentProfile->id;

        // Total events in the system
        $totalEvents = Event::count();

        // My events (registered)
        $myEvents = EventParticipant::where('student_id', $studentId)->count();

        // My winnings (check JSON columns in results)
        $myWinnings = Result::whereJsonContains('first', $studentId)
            ->orWhereJsonContains('second', $studentId)
            ->orWhereJsonContains('third', $studentId)
            ->count();

        return view('dashboards.student', compact('totalEvents', 'myEvents', 'myWinnings'));
    }
}
