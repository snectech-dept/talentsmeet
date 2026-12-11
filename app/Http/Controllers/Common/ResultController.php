<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use App\Models\Student;
use App\Models\PointsMaster;
use App\Models\Institution;
use App\Models\Slot;
use App\Models\InstitutionLeaderboard;
use App\Models\CategoryLeaderboard;
use App\Models\Stream;

class ResultController extends Controller
{
    /**
     * Display all published results with filters + point summary.
     */

    public function index(Request $request)
    {
        $pointsCategories = PointsMaster::orderBy('point_category')->get();
        $categories = Category::orderBy('name')->get(); // event categories
        $allEvents = Event::orderBy('name')->get();

        $eventsQuery = Event::with(['result', 'categories', 'pointsCategory'])
            ->where('status', 'result_published')
            ->orderBy('name');

        // 🔹 Filter by event category
        if ($request->filled('category_id')) {
            $eventsQuery->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }


        // 🔹 Filter by points category
        if ($request->filled('points_master_id')) {
            $eventsQuery->where('points_master_id', $request->points_master_id);
        }

        // 🔹 Filter by specific event
        if ($request->filled('event_id')) {
            $eventsQuery->where('id', $request->event_id);
        }

        $events = $eventsQuery->get();

        // Collect all student IDs from results
        $studentIds = [];
        foreach ($events as $event) {
            if ($event->result) {
                $studentIds = array_merge(
                    $studentIds,
                    $event->result->first ?? [],
                    $event->result->second ?? [],
                    $event->result->third ?? []
                );
            }
        }

        $students = Student::whereIn('id', $studentIds)->get()->keyBy('id');

        // Calculate points for students and institutions
        $studentPoints = [];
        $institutionPoints = [];
        foreach ($events as $event) {
            $points = $event->pointsCategory;
            if (!$points || !$event->result)
                continue;

            foreach (['first', 'second', 'third'] as $pos) {
                foreach ($event->result->$pos ?? [] as $sid) {
                    $studentPoints[$sid] = ($studentPoints[$sid] ?? 0) + ($points->$pos ?? 0);
                    $instId = $students[$sid]->institution_id ?? null;
                    if ($instId) {
                        $institutionPoints[$instId] = ($institutionPoints[$instId] ?? 0) + ($points->$pos ?? 0);
                    }
                }
            }
        }

        $institutions = Institution::whereIn('id', array_keys($institutionPoints))->get()->keyBy('id');

        return view('components.results.index', compact(
            'events',
            'students',
            'studentPoints',
            'institutionPoints',
            'institutions',
            'pointsCategories',
            'categories',
            'allEvents'
        ));
    }

    /**
     * Print results view (filtered) + point summary.
     */
    public function print(Request $request)
    {
        $eventsQuery = Event::with(['result', 'categories', 'pointsCategory'])
            ->where('status', 'result_published')
            ->orderBy('name');

        if ($request->filled('points_master_id')) {
            $eventsQuery->where('points_master_id', $request->points_master_id);
        }
        if ($request->filled('category_id')) {
            $eventsQuery->where('category_id', $request->category_id);
        }
        if ($request->filled('event_id')) {
            $eventsQuery->where('id', $request->event_id);
        }

        $events = $eventsQuery->get();

        $studentIds = [];
        foreach ($events as $event) {
            if ($event->result) {
                $studentIds = array_merge(
                    $studentIds,
                    $event->result->first ?? [],
                    $event->result->second ?? [],
                    $event->result->third ?? []
                );
            }
        }

        $students = Student::whereIn('id', $studentIds)->get()->keyBy('id');

        $studentPoints = [];
        $institutionPoints = [];

        foreach ($events as $event) {
            $points = $event->pointsCategory;
            if (!$points || !$event->result)
                continue;

            foreach ($event->result->first ?? [] as $sid) {
                $studentPoints[$sid] = ($studentPoints[$sid] ?? 0) + $points->first;
                $instId = $students[$sid]->institution_id ?? null;
                if ($instId)
                    $institutionPoints[$instId] = ($institutionPoints[$instId] ?? 0) + $points->first;
            }

            foreach ($event->result->second ?? [] as $sid) {
                $studentPoints[$sid] = ($studentPoints[$sid] ?? 0) + $points->second;
                $instId = $students[$sid]->institution_id ?? null;
                if ($instId)
                    $institutionPoints[$instId] = ($institutionPoints[$instId] ?? 0) + $points->second;
            }

            foreach ($event->result->third ?? [] as $sid) {
                $studentPoints[$sid] = ($studentPoints[$sid] ?? 0) + $points->third;
                $instId = $students[$sid]->institution_id ?? null;
                if ($instId)
                    $institutionPoints[$instId] = ($institutionPoints[$instId] ?? 0) + $points->third;
            }
        }

        $institutions = Institution::whereIn('id', array_keys($institutionPoints))->get()->keyBy('id');

        return view('components.results.print', compact(
            'events',
            'students',
            'studentPoints',
            'institutionPoints',
            'institutions'
        ));
    }
    public function leaderboard()
    {
        try {
            // Fetch all events with results and points
            $events = Event::with(['result', 'categories', 'pointsCategory'])
                ->where('status', 'result_published')
                ->orderBy('name')
                ->get();

            // Collect all student IDs from results
            $eventParticipantIds = [];
            foreach ($events as $event) {
                if ($event->result) {
                    $eventParticipantIds = array_merge(
                        $eventParticipantIds,
                        $event->result->first ?? [],
                        $event->result->second ?? [],
                        $event->result->third ?? []
                    );
                }
            }

            // Get students and their slots
            $students = Student::whereIn('id', $eventParticipantIds)->get()->keyBy('id');
            $slots = collect();

            try {
                // Defensive class existence check and fallback for Linux case-sensitivity
                if (!class_exists(\App\Models\Slot::class, false)) {
                    $candidates = [
                        app_path('Models/Slot.php'),
                        app_path('Models/slot.php'),
                    ];
                    foreach ($candidates as $candidate) {
                        if (file_exists($candidate)) {
                            require_once $candidate;
                            break;
                        }
                    }
                }

                if (class_exists(\App\Models\Slot::class)) {
                    $slots = Slot::whereIn('student_id', $students->keys())->get()->groupBy('student_id');
                }
            } catch (\Throwable $slotException) {
                \Log::warning('Slot model lookup failed in leaderboard: ' . $slotException->getMessage());
                $slots = collect();
            }

            // Get all institutions (with stream) and categories
            $institutions = Institution::with('stream')->orderBy('name')->get()->keyBy('id');
            $streams = Stream::orderBy('name')->get();
            $allStudentCategories = Category::orderBy('name')->pluck('name')->toArray();

            // Initialize points arrays with 0
            $institutionPoints = [];
            $categoryInstitutionPoints = [];
            foreach ($institutions as $instId => $inst) {
                $institutionPoints[$instId] = 0;
                foreach ($allStudentCategories as $cat) {
                    $categoryInstitutionPoints[$cat][$instId] = 0;
                }
            }

            // Calculate points
            foreach ($events as $event) {
                $points = $event->pointsCategory;
                if (!$points || !$event->result)
                    continue;

                $prizes = ['first' => $points->first, 'second' => $points->second, 'third' => $points->third];

                foreach ($prizes as $position => $value) {
                    $winnerIds = $event->result->$position ?? [];
                    if (empty($winnerIds))
                        continue;

                    $groupedBySlot = [];
                    foreach ($winnerIds as $sid) {
                        $slotRecord = $slots->has($sid) ? $slots->get($sid)?->first() : null;
                        $slotNo = $slotRecord?->slot_no ?? null;
                        $groupedBySlot[$slotNo ?? "solo_{$sid}"][] = $sid;
                    }

                    foreach ($groupedBySlot as $slotKey => $members) {
                        $awarded = false;
                        foreach ($members as $sid) {
                            $student = $students[$sid] ?? null;
                            if (!$student)
                                continue;

                            $instId = $student->institution_id ?? null;
                            $studentCategory = $student->category->name ?? 'Uncategorized';

                            if (!$awarded && $instId) {
                                $institutionPoints[$instId] += $value;
                                $categoryInstitutionPoints[$studentCategory][$instId] += $value;
                                $awarded = true;
                            }
                        }
                    }
                }
            }

            // Persist points
            InstitutionLeaderboard::truncate();
            foreach ($institutionPoints as $instId => $points) {
                InstitutionLeaderboard::create([
                    'institution_id' => $instId,
                    'total_points' => $points
                ]);
            }

            CategoryLeaderboard::truncate();
            foreach ($categoryInstitutionPoints as $cat => $instPoints) {
                foreach ($instPoints as $instId => $points) {
                    CategoryLeaderboard::create([
                        'category_name' => $cat,
                        'institution_id' => $instId,
                        'total_points' => $points
                    ]);
                }
            }

            // Sort institution points descending
            arsort($institutionPoints);

            // Stream-wise points calculation
            $streamInstitutionPoints = [];
            foreach ($streams as $stream) {
                $pointsForStream = [];
                foreach ($institutionPoints as $instId => $points) {
                    $inst = $institutions->get($instId);
                    if ($inst && $inst->stream_id == $stream->id) {
                        $pointsForStream[$instId] = $points;
                    }
                }
                arsort($pointsForStream);
                $streamInstitutionPoints[$stream->id] = $pointsForStream;
            }

            return view('leaderboard.index', compact(
                'institutionPoints',
                'streamInstitutionPoints',
                'categoryInstitutionPoints',
                'institutions',
                'streams',
                'allStudentCategories'
            ));
        } catch (\Throwable $e) {
            \Log::error('Leaderboard calculation failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            $institutions = Institution::with('stream')->orderBy('name')->get()->keyBy('id');
            $streams = Stream::orderBy('name')->get();
            $allStudentCategories = Category::orderBy('name')->pluck('name')->toArray();
            $institutionPoints = [];
            $streamInstitutionPoints = [];
            $categoryInstitutionPoints = [];

            return view('leaderboard.index', compact(
                'institutionPoints',
                'streamInstitutionPoints',
                'categoryInstitutionPoints',
                'institutions',
                'streams',
                'allStudentCategories'
            ))->with('error', 'Leaderboard points could not be calculated: ' . $e->getMessage());
        }
    }

}
