<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventParticipant;
use App\Models\Event;
use App\Models\Institution;
use App\Models\Category;
use App\Models\PointsMaster;
use App\Models\Stream;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EventParticipantController extends Controller
{
    public function index(Request $request)
    {
        $query = EventParticipant::with([
            'event.categories',
            'event.pointsCategory',
            'student.category',
            'institution.stream'
        ])->orderByDesc('created_at');

        // 🔹 Filters
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('stream_id')) {
            $query->whereHas('institution', function ($q) use ($request) {
                $q->where('stream_id', $request->stream_id);
            });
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
        $streams = Stream::orderBy('name')->get();
        $institutions = Institution::when($request->filled('stream_id'), function ($q) use ($request) {
            $q->where('stream_id', $request->stream_id);
        })->orderBy('name')->get();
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
            'streams',
            'institutions',
            'categories',
            'pointsCategories',
            'participantStatuses',
            'eventStatuses'
        ));
    }

    public function downloadPdf(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(300);

        $query = EventParticipant::with([
            'event.categories',
            'event.pointsCategory',
            'student.category',
            'institution.stream',
            'slot',
        ]);

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('stream_id')) {
            $query->whereHas('institution', function ($q) use ($request) {
                $q->where('stream_id', $request->stream_id);
            });
        }

        if ($request->filled('institution_id')) {
            $query->where('institution_id', $request->institution_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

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

        // Determine which events to display
        if ($request->filled('event_id')) {
            $events = Event::with(['categories', 'pointsCategory', 'streams'])
                ->where('id', $request->event_id)
                ->get();
        } else {
            $eventIds = $participants->pluck('event_id')->unique()->filter();
            $events = Event::with(['categories', 'pointsCategory', 'streams'])
                ->whereIn('id', $eventIds)
                ->orderBy('name')
                ->get();
        }

        // Group participants by event, ordered by slot_no or chest_no or id
        $eventParticipants = [];
        foreach ($events as $event) {
            $eventParticipants[$event->id] = $participants
                ->where('event_id', $event->id)
                ->sortBy(function ($p) {
                    $slot = $p->slot->slot_no ?? null;
                    if ($slot !== null && is_numeric($slot)) {
                        return (int) $slot;
                    }
                    $chest = $p->student->chest_no ?? null;
                    if (is_numeric($chest)) {
                        return (int) $chest;
                    }
                    return $p->student->id ?? 999999;
                });
        }

        // Active filters summary
        $filterSummary = [];
        if ($request->filled('stream_id')) {
            $st = Stream::find($request->stream_id);
            if ($st)
                $filterSummary[] = 'Stream: ' . $st->name;
        }
        if ($request->filled('institution_id')) {
            $inst = Institution::find($request->institution_id);
            if ($inst)
                $filterSummary[] = 'Institution: ' . $inst->name;
        }
        $filteredSection = null;
        if ($request->filled('category_id')) {
            $filteredSection = Category::find($request->category_id);
            if ($filteredSection) {
                $filterSummary[] = 'Section: ' . $filteredSection->name;
            }
        }
        if ($request->filled('event_mode')) {
            $filterSummary[] = 'Mode: ' . ucfirst($request->event_mode);
        }
        if ($request->filled('status')) {
            $filterSummary[] = 'Status: ' . ucfirst($request->status);
        }

        $siteName = Setting::get('site_name', "SNEC TalentsMeet '26");

        $logoBase64 = null;
        try {
            $possibleLogos = [
                public_path('assets/images/attendance-logo.png'),
                public_path('assets/images/logo-badge.png'),
                public_path('assets/images/1-01.png'),
                public_path('assets/images/logo.png'),
            ];
            $customLogo = Setting::get('logo');
            if ($customLogo) {
                array_unshift($possibleLogos, storage_path('app/public/' . $customLogo));
            }
            foreach ($possibleLogos as $path) {
                if ($path && file_exists($path)) {
                    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                    $data = @file_get_contents($path);
                    if ($data) {
                        $logoBase64 = 'data:image/' . ($ext === 'jpg' ? 'jpeg' : $ext) . ';base64,' . base64_encode($data);
                        break;
                    }
                }
            }
        } catch (\Throwable $e) {
            $logoBase64 = null;
        }

        $pdf = Pdf::loadView('pdf.event-participants', [
            'events' => $events,
            'eventParticipants' => $eventParticipants,
            'filteredSection' => $filteredSection,
            'filterSummary' => $filterSummary,
            'siteName' => $siteName,
            'logoBase64' => $logoBase64,
        ]);

        $pdf->setPaper('a4', 'portrait');

        $filename = 'program-participants-' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($filename);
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
