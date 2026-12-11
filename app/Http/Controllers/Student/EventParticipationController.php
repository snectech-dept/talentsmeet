<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use App\Models\PointsMaster;
use App\Models\EventParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventParticipationController extends Controller
{
    /**
     * Display all events with filters (like admin)
     */
    public function index(Request $request)
    {
        $student = Auth::user()->studentProfile;
        $institution = $student ? $student->institution : null;

        $query = Event::with(['categories', 'pointsCategory', 'streams'])
            ->forInstitution($institution)
            ->orderBy('date', 'asc');

        // Ã°Å¸â€Â¹ Apply filters if selected
        if ($request->filled('category_id')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->whereIn('categories.id', (array)$request->category_id);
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

        // Fetch events and filter data
        $events = $query->get();
        $categories = Category::orderBy('name')->get();
        $pointsCategories = PointsMaster::orderBy('point_category')->get();

        // Define status labels
        $statuses = [
            'upcoming' => 'Upcoming',
            'completed' => 'Completed',
            'result_published' => 'Result Published',
        ];

        return view('student.events.index', compact('events', 'categories', 'pointsCategories', 'statuses'));
    }

    /**
     * Display event details page
     */
    public function show(Event $event)
    {
        $student = Auth::user()->studentProfile;
        $institution = $student ? $student->institution : null;

        if (!$event->isAccessibleByInstitution($institution)) {
            abort(403, 'This event is not available for your institution stream.');
        }

        $isRegistered = EventParticipant::where('event_id', $event->id)
            ->where('student_id', $student->id)
            ->exists();

        $event->load(['categories', 'venues', 'rules', 'eligibilities', 'judges', 'pointsCategory']);

        return view('student.events.show', compact('event', 'isRegistered'));
    }

    /**
     * Register the logged-in student for an upcoming event
     */
    public function register(Event $event)
    {
        $student = Auth::user()->studentProfile;
        $institution = $student ? $student->institution : null;

        if (!$event->isAccessibleByInstitution($institution)) {
            return redirect()->back()->with('error', 'This event is not available for your institution stream.');
        }

        if (!$event->isModeRegistrationOpen()) {
            $modeLabel = $event->event_mode === 'stage' ? 'stage' : 'non-stage';
            return redirect()->back()->with('error', "Registration for {$modeLabel} events is currently closed.");
        }

        if ($event->status !== 'upcoming') {
            return redirect()->back()->with('error', 'Registration is closed for this event.');
        }

        // Check if student category matches event (General events allow any student)
        $event->load('categories');
        if (! $event->isStudentEligible($student)) {
            return redirect()->back()->with('error', 'You are not eligible for this event.');
        }

        $exists = EventParticipant::where('event_id', $event->id)
            ->where('student_id', $student->id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('info', 'You are already registered for this event.');
        }

        // Check program limits (4 stage, 5 off-stage, unlimited general)
        $limitError = null;
        if (!$student->canRegisterForEvent($event, $limitError)) {
            return redirect()->back()->with('error', $limitError);
        }

        // Check max participants limit for student's section (normal vs starred)
        $maxError = null;
        if ($event->hasReachedMaxParticipantsForStudent($student, $maxError)) {
            return redirect()->back()->with('error', $maxError);
        }

        EventParticipant::create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'institution_id' => $student->institution_id,
            'category_id' => $student->category_id, // Ã¢Å“â€¦ store student category
        ]);

        return redirect()->back()->with('success', 'You have successfully registered for this event!');
    }


    /**
     * Unregister the logged-in student from an event
     */
    public function unregister(Event $event)
    {
        $student = Auth::user()->studentProfile;

        EventParticipant::where('event_id', $event->id)
            ->where('student_id', $student->id)
            ->delete();

        return redirect()->back()->with('success', 'You have unregistered from this event.');
    }

    /**
     * List of events the student has registered for
     */
    public function myEvents(Request $request)
    {
        $student = Auth::user()->studentProfile;

        $query = EventParticipant::with(['event.categories', 'event.pointsCategory'])
            ->where('student_id', $student->id)
            ->whereHas('event', function ($q) use ($request) {
                if ($request->filled('category_id')) {
                    $q->whereHas('categories', function ($cq) use ($request) {
                        $cq->whereIn('categories.id', (array)$request->category_id);
                    });
                }
                if ($request->filled('event_mode')) {
                    $q->where('event_mode', $request->event_mode);
                }
                if ($request->filled('points_master_id')) {
                    $q->where('points_master_id', $request->points_master_id);
                }
            });

        // Ã°Å¸â€Â¹ Filter by participant status (registered, attended, absent, disqualified)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $participations = $query->get();
        $categories = Category::orderBy('name')->get();
        $pointsCategories = PointsMaster::orderBy('point_category')->get();

        // Available statuses
        $statuses = [
            'registered' => 'Registered',
            'attended' => 'Attended',
            'absent' => 'Absent',
            'disqualified' => 'Disqualified',
        ];

        return view('student.events.my-events', compact(
            'participations',
            'categories',
            'pointsCategories',
            'statuses'
        ));
    }

    public function printAll()
    {
        // Load all events with their relationships
        $student = Auth::user()->studentProfile;
        $institution = $student ? $student->institution : null;

        $events = Event::with([
            'categories',
            'venues',
            'rules',
            'eligibilities',
            'judges',
            'pointsCategory',
            'streams'
        ])->forInstitution($institution)->orderBy('date', 'asc')->get();

        // Return the print view
        return view('student.events.print-all', compact('events'));
    }
    public function viewResult(Event $event)
    {
        $event->load(['pointsCategory', 'categories', 'result']);
        return view('student.events.result', compact('event'));
    }

}
