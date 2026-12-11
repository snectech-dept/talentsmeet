<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use App\Models\Student;
use App\Models\PointsMaster;
use App\Models\InstitutionLeaderboard;
use Illuminate\Support\Facades\Auth;

class InstitutionResultController extends Controller
{
    public function index(Request $request)
    {
        $institution = Auth::user()->institutionAccount;

        // 🔹 Filters
        $pointsCategories = PointsMaster::orderBy('point_category')->get();
        $categories = Category::orderBy('name')->get();
        $allEvents = Event::orderBy('name')->get();
        $positions = ['first' => 'First', 'second' => 'Second', 'third' => 'Third'];
        $studentCategoryFilter = $request->filled('student_category_id') ? $request->student_category_id : null;
        $positionFilter = $request->filled('position') ? $request->position : null;
        $studentFilter = $request->filled('student_id') ? $request->student_id : null;

        // 🔹 Base query: only published events with participants from this institution
        $eventsQuery = Event::with(['result', 'categories', 'pointsCategory'])
            ->where('status', 'result_published')
            ->whereHas('participants', function ($q) use ($institution) {
                $q->where('institution_id', $institution->id);
            })
            ->orderBy('name');

        // 🔹 Apply filters
        if ($request->filled('points_master_id')) {
            $eventsQuery->where('points_master_id', $request->points_master_id);
        }
        if ($request->filled('category_id')) {
            // Event may have many categories
            $eventsQuery->whereHas('categories', function($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }
        if ($request->filled('event_id')) {
            $eventsQuery->where('id', $request->event_id);
        }

        $events = $eventsQuery->get();

        // 🔹 Collect students & points
        $studentPoints = [];
        foreach ($events as $event) {
            $points = $event->pointsCategory;
            if (!$points || !$event->result) continue;

            $positionsArray = $positionFilter 
                ? ($event->result->$positionFilter ?? [])
                : array_merge(
                    $event->result->first ?? [],
                    $event->result->second ?? [],
                    $event->result->third ?? []
                );

            foreach ($positionsArray as $sid) {
                $student = Student::find($sid);
                if (!$student || $student->institution_id != $institution->id) continue;

                // 🔹 Filters
                if ($studentFilter && $student->id != $studentFilter) continue;
                if ($studentCategoryFilter && $student->category_id != $studentCategoryFilter) continue;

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

        // 🔹 Get institution total points & leaderboard position
        $leaderboard = InstitutionLeaderboard::orderByDesc('total_points')->get();
        $fixedTotalPoints = $leaderboard->where('institution_id', $institution->id)->first()->total_points ?? 0;
        $institutionPosition = $leaderboard->pluck('institution_id')->search($institution->id) + 1 ?? '-';

        return view('institution.results.index', compact(
            'events', 'students', 'studentPoints', 'pointsCategories', 'categories', 'allEvents', 
            'positions', 'positionFilter', 'studentFilter',
            'fixedTotalPoints', 'institutionPosition', 'studentCategoryFilter'
        ));
    }
}
