<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use App\Models\PointsMaster;
use App\Models\EventParticipant;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstitutionEventController extends Controller
{
    public function index(Request $request)
    {
        $institution = Auth::user()->institutionAccount;

        $query = Event::with([
            'categories',
            'pointsCategory',
            'streams',
            'participants' => function ($q) use ($institution) {
                $q->where('institution_id', $institution->id)
                    ->with('student.category');
            },
        ])
            ->forInstitution($institution)
            ->withCount([
                // Count only participants from this institution
                'participants as institution_participants_count' => function ($q) use ($institution) {
                    $q->where('institution_id', $institution->id);
                }
            ])
            ->orderBy('date', 'asc');

        // Apply filters
        if ($request->filled('category_id')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->whereIn('categories.id', (array) $request->category_id);
            });
        }

        if ($request->filled('event_mode')) {
            $query->where('event_mode', $request->event_mode);
        }

        if ($request->filled('points_master_id')) {
            $query->where('points_master_id', $request->points_master_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $events = $query->get();

        $categories = Category::orderBy('name')->get();
        $pointsCategories = PointsMaster::orderBy('point_category')->get();

        $statuses = [
            'upcoming' => 'Upcoming',
            'completed' => 'Completed',
            'result_published' => 'Result Published',
            'ongoing' => 'Ongoing',
            'cancelled' => 'Cancelled',
        ];

        return view('institution.events.index', compact('events', 'categories', 'pointsCategories', 'statuses'));
    }

    public function show(Event $event)
    {
        $institution = Auth::user()->institutionAccount;

        if (!$event->isAccessibleByInstitution($institution)) {
            abort(403, 'This event is not available for your institution stream.');
        }

        // Count how many of this institution's students are registered
        $registeredCount = EventParticipant::where('event_id', $event->id)
            ->where('institution_id', $institution->id)
            ->count();

        // Load related models for display
        $event->load(['categories', 'pointsCategory', 'rules', 'judges', 'venues', 'eligibilities', 'streams']);

        return view('institution.events.show', compact('event', 'registeredCount'));
    }

    public function registerForm(Event $event)
    {
        $institution = Auth::user()->institutionAccount;

        if (!$event->isAccessibleByInstitution($institution)) {
            return redirect()->route('institution.events.index')
                ->with('error', 'This event is not available for your institution stream.');
        }

        if (!$event->isModeRegistrationOpen()) {
            $modeLabel = $event->event_mode === 'stage' ? 'stage' : 'non-stage';
            return redirect()->route('institution.events.show', $event)
                ->with('error', "Registration for {$modeLabel} events is currently closed.");
        }

        $event->load('categories');

        // Fetch students from this institution
        // If event is general, all students of this institution are eligible; otherwise filter by allowed categories
        if ($event->isGeneral()) {
            $students = $institution->students()
                ->with('category')
                ->orderBy('name')
                ->get();
        } else {
            $eventCategoryIds = $event->categories->pluck('id')->toArray();
            $students = $institution->students()
                ->with('category')
                ->whereIn('category_id', $eventCategoryIds)
                ->orderBy('name')
                ->get();
        }

        // Already registered students for this event
        $registeredStudentIds = EventParticipant::where('event_id', $event->id)
            ->pluck('student_id')
            ->toArray();

        return view('institution.events.register', compact('event', 'students', 'registeredStudentIds'));
    }

    public function register(Request $request, Event $event)
    {
        $request->validate(['student_id' => 'required|exists:students,id']);
        $institution = Auth::user()->institutionAccount;

        if (!$event->isAccessibleByInstitution($institution)) {
            return back()->with('error', 'This event is not available for your institution stream.');
        }

        if (!$event->isModeRegistrationOpen()) {
            $modeLabel = $event->event_mode === 'stage' ? 'stage' : 'non-stage';
            return back()->with('error', "Registration for {$modeLabel} events is currently closed.");
        }

        $student = Student::where('id', $request->student_id)
            ->where('institution_id', $institution->id)
            ->firstOrFail();

        // Validate category eligibility (General events allow any student)
        if (!$event->isStudentEligible($student)) {
            return back()->with('error', 'This student is not eligible for this event category.');
        }

        if ($event->status !== 'upcoming') {
            return back()->with('error', 'Registration closed for this event.');
        }

        $exists = EventParticipant::where('event_id', $event->id)
            ->where('student_id', $student->id)
            ->exists();

        if ($exists) {
            return back()->with('info', 'Student already registered.');
        }

        // Check program limits (4 stage, 5 off-stage, unlimited general)
        $limitError = null;
        if (!$student->canRegisterForEvent($event, $limitError)) {
            return back()->with('error', "{$student->name}: {$limitError}");
        }

        // Check max participants limit for student's section (normal vs starred)
        $event->load('categories');
        $maxError = null;
        if ($event->hasReachedMaxParticipantsForStudent($student, $maxError)) {
            return back()->with('error', $maxError);
        }

        EventParticipant::create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'institution_id' => $institution->id,
            'category_id' => $student->category_id,
        ]);

        return back()->with('success', "{$student->name} registered successfully!");
    }

    public function unregister(EventParticipant $participant)
    {
        $participant->delete();
        return back()->with('success', 'Student unregistered successfully.');
    }

    public function participations(Request $request)
    {
        $institution = Auth::user()->institutionAccount;

        $query = EventParticipant::with(['event.categories', 'event.pointsCategory', 'student'])
            ->where('institution_id', $institution->id);

        // Filters
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('category_id')) {
            $query->whereHas('event.categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }

        if ($request->filled('points_master_id')) {
            $query->whereHas('event', function ($q) use ($request) {
                $q->where('points_master_id', $request->points_master_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $participations = $query->orderBy('created_at', 'desc')->get();

        $categories = Category::orderBy('name')->get();
        $pointsCategories = PointsMaster::orderBy('point_category')->get();
        $events = Event::forInstitution($institution)->orderBy('name')->get();

        $participantStatuses = [
            'registered' => 'Registered',
            'attended' => 'Attended',
            'absent' => 'Absent',
            'disqualified' => 'Disqualified',
            'completed' => 'Completed',
        ];

        return view('institution.events.participations', compact(
            'participations',
            'categories',
            'pointsCategories',
            'participantStatuses',
            'events'
        ));
    }

    public function printAll()
    {
        $institution = Auth::user()->institutionAccount;
        $events = Event::with([
            'categories',
            'venues',
            'rules',
            'eligibilities',
            'judges',
            'pointsCategory',
            'streams'
        ])->forInstitution($institution)->orderBy('date', 'asc')->get();

        return view('institution.events.print-all', compact('events'));
    }

    public function viewResult(Event $event)
    {
        // Eager load participants with students
        $event->load(['pointsCategory', 'categories', 'participants.student', 'result']);

        // Collect all student IDs from result to fetch in one query
        $studentIds = array_merge(
            $event->result->first ?? [],
            $event->result->second ?? [],
            $event->result->third ?? []
        );

        // Fetch all students at once
        $students = \App\Models\Student::whereIn('id', $studentIds)->get()->keyBy('id');

        return view('institution.events.result', compact('event', 'students'));
    }
}
