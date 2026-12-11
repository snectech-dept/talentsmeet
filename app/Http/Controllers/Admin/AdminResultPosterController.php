<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Models\PointsMaster;
use App\Models\Student;
use App\Services\ResultPosterService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminResultPosterController extends Controller
{
    /**
     * List only events that have uploaded results, with poster preview and download options.
     */
    public function index(Request $request)
    {
        $pointsCategories = PointsMaster::orderBy('point_category')->get();
        $categories = Category::orderBy('name')->get();

        $eventsQuery = Event::with(['result', 'categories', 'pointsCategory'])
            ->whereHas('result')
            ->orderBy('name');

        if ($request->filled('points_master_id')) {
            $eventsQuery->where('points_master_id', $request->points_master_id);
        }

        if ($request->filled('category_id')) {
            $eventsQuery->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }

        if ($request->filled('event_mode')) {
            $eventsQuery->where('event_mode', $request->event_mode);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $eventsQuery->where('name', 'like', "%{$search}%");
        }

        // Only keep events that actually have at least one 1st, 2nd, or 3rd winner uploaded
        $events = $eventsQuery->get()->filter(function ($event) {
            $r = $event->result;
            return $r && (!empty($r->first) || !empty($r->second) || !empty($r->third));
        })->values();

        $studentIds = [];
        foreach ($events as $event) {
            $r = $event->result;
            $studentIds = array_merge(
                $studentIds,
                $r->first ?? [],
                $r->second ?? [],
                $r->third ?? []
            );
        }
        $studentIds = array_values(array_unique($studentIds));

        $students = !empty($studentIds)
            ? Student::with('institution')->whereIn('id', $studentIds)->get()->keyBy('id')
            : collect();

        return view('admin.results.posters', compact(
            'events',
            'students',
            'pointsCategories',
            'categories'
        ));
    }

    /**
     * Stream the generated PNG poster inline for preview.
     */
    public function preview(Event $event, ResultPosterService $posterService)
    {
        if (!$event->result) {
            abort(404, 'Result not uploaded for this event.');
        }

        $bytes = $posterService->renderPosterBytes($event);

        return response($bytes, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    /**
     * Download the generated PNG poster with 1st, 2nd, and 3rd winners.
     */
    public function download(Event $event, ResultPosterService $posterService)
    {
        if (!$event->result) {
            return back()->with('error', 'No result uploaded for this event yet.');
        }

        $bytes = $posterService->renderPosterBytes($event);
        $filename = 'result-poster-' . Str::slug($event->name) . '.png';

        return response($bytes, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
