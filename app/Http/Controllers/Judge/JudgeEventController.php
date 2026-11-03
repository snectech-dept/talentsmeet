<?php

namespace App\Http\Controllers\Judge;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Result;
use App\Models\EventParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JudgeEventController extends Controller
{
    /**
     * List all events assigned to the logged-in judge
     */
    public function index()
    {
        $judge = Auth::user(); // this is the logged-in judge

        // Fetch events assigned to this judge
        $events = Event::whereExists(function ($query) use ($judge) { // use $judge here
            $query->select(DB::raw(1))
                ->from('judges')
                ->join('event_judges', 'judges.id', '=', 'event_judges.judge_id')
                ->whereColumn('events.id', 'event_judges.event_id')
                ->where('judges.user_id', $judge->id); // specify table
        })
        ->orderBy('date', 'asc')
        ->get();

        return view('judge.events.index', compact('events'));
    }

    /**
     * Show participants for a given event
     */
    public function show(Event $event)
    {
        $judge = Auth::user();

        // Ensure the judge is assigned to this event
        $isAssigned = $event->judges()->where('judges.user_id', $judge->id)->exists();
        if (!$isAssigned) {
            abort(403, 'You are not authorized to access this event.');
        }

        $participants = EventParticipant::with(['slot'])
        ->where('event_id', $event->id)
        ->orderBy('id', 'asc')
        ->get();

        return view('judge.events.show', compact('event', 'participants'));
    }

    /**
     * Update participant status (e.g. Attended, Absent)
     */
    // public function updateStatus(Request $request, EventParticipant $participant)
    // {
    //     $judge = Auth::user();

    //     // Ensure this judge is assigned to this event
    //     $isAssigned = $participant->event->judges()->where('judges.user_id', $judge->id)->exists();
    //     if (!$isAssigned) {
    //         abort(403, 'You are not authorized to update this participant.');
    //     }

    //     $request->validate([
    //         'status' => 'required|string|in:registered,attended,absent,disqualified',
    //     ]);

    //     $participant->update(['status' => $request->status]);

    //     return back()->with('success', 'Participant status updated successfully.');
    // }

    public function view(Event $event)
    {
        $judge = Auth::user();

        // Ensure the judge is assigned to this event
        $isAssigned = $event->judges()->where('judges.user_id', $judge->id)->exists();
        if (!$isAssigned) {
            abort(403, 'You are not authorized to view this event.');
        }

        $event->load(['categories', 'venues', 'rules', 'eligibilities', 'judges', 'pointsCategory', 'result']);

        return view('judge.events.view', compact('event'));
    }

    public function storeResult(Request $request, Event $event)
{
    $judge = Auth::user();

    // Ensure the judge is assigned to this event
    $isAssigned = $event->judges()->where('judges.user_id', $judge->id)->exists();
    if (!$isAssigned) {
        abort(403, 'You are not authorized to update results for this event.');
    }

    $request->validate([
        'first' => 'nullable|array',
        'second' => 'nullable|array',
        'third' => 'nullable|array',
    ]);

    // ✅ Collect all student IDs belonging to selected slots
    $getStudentIdsBySlot = function($slots) use ($event) {
        if (!$slots) return [];
        return $event->participants()
            ->whereHas('slot', fn($q) => $q->whereIn('slot_no', $slots))
            ->pluck('student_id')
            ->toArray();
    };

    $firstStudents = $getStudentIdsBySlot($request->first);
    $secondStudents = $getStudentIdsBySlot($request->second);
    $thirdStudents = $getStudentIdsBySlot($request->third);

    // ✅ Save results
    $result = \App\Models\Result::updateOrCreate(
        ['event_id' => $event->id],
        [
            'first' => $firstStudents,
            'second' => $secondStudents,
            'third' => $thirdStudents,
        ]
    );

    // Auto-publish
    if ($event->status !== 'result_published') {
        $event->update(['status' => 'result_published']);
    }

    return back()->with('success', 'Results updated successfully for all participants in the selected slots.');
}


}
