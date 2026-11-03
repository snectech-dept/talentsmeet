<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class InstitutionDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role !== 'institution') abort(403, 'Unauthorized access');

        $institution = $user->institutionAccount;

        $totalStudents = Student::where('institution_id', $institution->id)->count();
        $totalEvents = Event::count();

        return view('dashboards.institution', compact('totalStudents', 'totalEvents'));
    }
}
