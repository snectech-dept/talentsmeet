<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use App\Models\Student;
use App\Models\Institution;
use App\Models\PointsMaster;

class AdminResultController extends Controller
{
    /**
     * Display results for admin with filters including institution.
     */
    public function view(Request $request)
{
    // 🔹 Filters
    $institutions = Institution::orderBy('name')->get();
    $pointsCategories = PointsMaster::orderBy('point_category')->get();
    $categories = Category::orderBy('name')->get();
    $allEvents = Event::orderBy('name')->get();
    $positions = ['first' => 'First', 'second' => 'Second', 'third' => 'Third'];

    // 🔹 Get student category filter from request
    $studentCategoryFilter = $request->filled('student_category_id') ? $request->student_category_id : null;

    // 🔹 Base query: published events
    $eventsQuery = Event::with(['result', 'categories', 'pointsCategory'])
        ->where('status', 'result_published')
        ->orderBy('name');

    // 🔹 Apply filters
    if ($request->filled('institution_id')) {
        $eventsQuery->whereHas('participants', function ($q) use ($request) {
            $q->where('institution_id', $request->institution_id);
        });
    }
    if ($request->filled('points_master_id')) {
        $eventsQuery->where('points_master_id', $request->points_master_id);
    }
    if ($request->filled('category_id')) {
        $eventsQuery->whereHas('categories', function ($q) use ($request) {
            $q->where('categories.id', $request->category_id);
        });
    }
    if ($request->filled('event_id')) {
        $eventsQuery->where('id', $request->event_id);
    }

    $positionFilter = $request->filled('position') ? $request->position : null;
    $studentFilter = $request->filled('student_id') ? $request->student_id : null;

    $events = $eventsQuery->get();

    // 🔹 Collect students and points
    $studentPoints = [];
    foreach ($events as $event) {
        $points = $event->pointsCategory;
        if (!$points || !$event->result) continue;

        $positionsArray = $positionFilter ? ($event->result->$positionFilter ?? []) : array_merge(
            $event->result->first ?? [],
            $event->result->second ?? [],
            $event->result->third ?? []
        );

        foreach ($positionsArray as $sid) {
            $student = Student::find($sid);
            if (!$student) continue;

            // 🔹 Filters
            if ($studentFilter && $student->id != $studentFilter) continue;
            if ($request->filled('institution_id') && $student->institution_id != $request->institution_id) continue;
            if ($studentCategoryFilter && $student->category_id != $studentCategoryFilter) continue; // now works

            // 🔹 Calculate points
            $pts = $positionFilter ? $points->$positionFilter : (
                in_array($sid, $event->result->first ?? []) ? $points->first :
                (in_array($sid, $event->result->second ?? []) ? $points->second :
                (in_array($sid, $event->result->third ?? []) ? $points->third : 0))
            );

            $studentPoints[$sid] = ($studentPoints[$sid] ?? 0) + $pts;
        }
    }

    $students = Student::whereIn('id', array_keys($studentPoints))->get()->keyBy('id');

    return view('admin.results.index', compact(
        'events', 'students', 'studentPoints', 'pointsCategories', 'categories', 'allEvents', 
        'positions', 'positionFilter', 'studentFilter', 'institutions', 'studentCategoryFilter'
    ));
}

}
