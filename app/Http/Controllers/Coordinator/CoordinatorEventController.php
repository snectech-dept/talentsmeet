<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Slot;

class CoordinatorEventController extends Controller
{
    /**
     * List all events assigned to the logged-in coordinator.
     */
    public function index()
    {
        $coordinator = Auth::user();

        // Fetch events assigned to this coordinator
        $events = Event::whereExists(function ($query) use ($coordinator) {
            $query->select(DB::raw(1))
                ->from('coordinators')
                ->join('event_coordinators', 'coordinators.id', '=', 'event_coordinators.coordinator_id')
                ->whereColumn('events.id', 'event_coordinators.event_id')
                ->where('coordinators.user_id', $coordinator->id);
        })
        ->orderBy('date', 'asc')
        ->get();

        return view('coordinator.events.index', compact('events'));
    }

    /**
     * Show participants for a given event
     */
    public function show(Event $event)
    {
        $coordinator = Auth::user();

        // Ensure the coordinator is assigned to this event
        $isAssigned = $event->coordinators()->where('coordinators.user_id', $coordinator->id)->exists();
        if (!$isAssigned) {
            abort(403, 'You are not authorized to access this event.');
        }

        $participants = EventParticipant::with(['student', 'institution'])
            ->where('event_id', $event->id)
            ->orderBy('id', 'asc')
            ->get();

        $statuses = [
            'registered' => 'Registered',
            'attended' => 'Attended',
            'absent' => 'Absent',
            'disqualified' => 'Disqualified',
        ];

        return view('coordinator.events.show', compact('event', 'participants', 'statuses'));
    }

    /**
     * Update participant status (attended/absent/disqualified)
     */
    public function updateStatus(Request $request, EventParticipant $participant)
    {
        $coordinator = Auth::user();

        // Ensure this coordinator is assigned to this event
        $isAssigned = $participant->event->coordinators()->where('coordinators.user_id', $coordinator->id)->exists();
        if (!$isAssigned) {
            abort(403, 'You are not authorized to update this participant.');
        }

        $request->validate([
            'status' => 'required|string|in:registered,attended,absent,disqualified',
        ]);

        $participant->update(['status' => $request->status]);

        return back()->with('success', 'Participant status updated successfully.');
    }

    /**
     * Detailed event view.
     */
    public function view(Event $event)
    {
        $coordinator = Auth::user();

        // Ensure the coordinator is assigned
        $isAssigned = $event->coordinators()->where('coordinators.user_id', $coordinator->id)->exists();
        if (!$isAssigned) {
            abort(403, 'You are not authorized to view this event.');
        }

        $event->load(['categories', 'venues', 'rules', 'eligibilities', 'judges', 'coordinators', 'pointsCategory']);
        return view('coordinator.events.view', compact('event'));
    }



    /**
     * Assign or update slot number for a participant.
     */
    public function updateSlot(Request $request, EventParticipant $participant)
    {
        $coordinator = Auth::user();

        // Ensure coordinator is assigned to this event
        $isAssigned = $participant->event->coordinators()->where('coordinators.user_id', $coordinator->id)->exists();
        if (!$isAssigned) {
            abort(403, 'You are not authorized to update this participant.');
        }

        $request->validate([
            'slot_no' => 'required|string|max:20',
        ]);

        Slot::updateOrCreate(
            ['participant_id' => $participant->id],
            [
                'student_id' => $participant->student_id,
                'slot_no' => $request->slot_no,
            ]
        );

        return back()->with('success', 'Slot number assigned successfully.');
    }
}
