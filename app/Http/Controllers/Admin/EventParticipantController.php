<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventParticipant;
use App\Models\Event;
use App\Models\Institution;
use App\Models\Category;
use App\Models\PointsMaster;
use Illuminate\Http\Request;

class EventParticipantController extends Controller
{
    public function index(Request $request)
    {
        $query = EventParticipant::with([
            'event.categories',
            'event.pointsCategory',
            'student.category',
            'institution'
        ])->orderByDesc('created_at');

        // 🔹 Filters
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('institution_id')) {
            $query->where('institution_id', $request->institution_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 🔹 Event-related filters
        $query->whereHas('event', function ($q) use ($request) {

            if ($request->filled('event_mode')) {
                $q->where('event_mode', $request->event_mode);
            }

            if ($request->filled('points_master_id')) {
                $q->where('points_master_id', $request->points_master_id);
            }

            if ($request->filled('event_status') && $request->event_status !== 'all') {
                $q->where('status', $request->event_status);
            }
        });
        $query->whereHas('student', function ($q) use ($request) {
            if ($request->filled('category_id')) {
                $q->where('category_id', $request->category_id);
            }
        });

        $participants = $query->get();

        // 🔹 Dropdown filter data
        $events = Event::orderBy('name')->get();
        $institutions = Institution::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $pointsCategories = PointsMaster::orderBy('point_category')->get();

        // 🔹 Event status tabs
        $eventStatuses = [
            'all' => 'All',
            'upcoming' => 'Upcoming',
            'ongoing' => 'Ongoing',
            'completed' => 'Completed',
            'result_published' => 'Result Published',
            'cancelled' => 'Cancelled',
        ];

        // 🔹 Participant statuses
        $participantStatuses = [
            'registered' => 'Registered',
            'attended' => 'Attended',
            'absent' => 'Absent',
            'disqualified' => 'Disqualified',
        ];

        return view('admin.participants.index', compact(
            'participants',
            'events',
            'institutions',
            'categories',
            'pointsCategories',
            'participantStatuses',
            'eventStatuses'
        ));
    }

    public function updateStatus(Request $request, EventParticipant $participant)
    {
        $request->validate([
            'status' => 'required|in:registered,attended,absent,disqualified',
        ]);

        $participant->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Participant status updated successfully.');
    }

    public function destroy(EventParticipant $participant)
    {
        $participant->delete();
        return redirect()->back()->with('success', 'Participant removed successfully.');
    }
    
}
