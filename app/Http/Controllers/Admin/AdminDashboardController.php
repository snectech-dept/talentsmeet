<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Institution;
use App\Models\Event;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalInstitutions = Institution::count();
        $totalStudents = User::where('role', 'student')->count();
        $totalEvents = Event::count();

        return view('dashboards.admin', compact('totalInstitutions', 'totalStudents', 'totalEvents'));
    }
}
