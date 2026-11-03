<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use App\Models\PointsMaster;
use Illuminate\Support\Facades\Auth;

class StudentResultController extends Controller
{
    public function my(Request $request)
    {
        $student = Auth::user()->studentProfile;

        // 🔹 Filters
        $pointsCategories = PointsMaster::orderBy('point_category')->get();
        $categories = Category::orderBy('name')->get();
        $allEvents = Event::orderBy('name')->get();
        $positions = ['first' => 'First', 'second' => 'Second', 'third' => 'Third'];

        // 🔹 Base query: only published events where this student participated
        $eventsQuery = Event::with(['result', 'pointsCategory', 'categories'])
            ->where('status', 'result_published')
            ->whereHas('participants', function ($q) use ($student) {
                $q->where('student_id', $student->id);
            })
            ->orderBy('name');

        // 🔹 Apply filters
        if ($request->filled('points_master_id')) {
            $eventsQuery->where('points_master_id', $request->points_master_id);
        }
        if ($request->filled('event_id')) {
            $eventsQuery->where('id', $request->event_id);
        }

        $events = $eventsQuery->get();
        $positionFilter = $request->filled('position') ? $request->position : null;

        return view('student.results.index', compact(
            'student', 'events', 'pointsCategories', 'categories', 'allEvents',
            'positions', 'positionFilter'
        ));
    }
}
