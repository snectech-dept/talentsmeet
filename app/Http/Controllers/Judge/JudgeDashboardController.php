<?php

namespace App\Http\Controllers\Judge;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\EventJudge;

class JudgeDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $judgeId = $user->judgeAccount->id;

        // 🔹 Total assigned events
        $totalAssigned = EventJudge::where('judge_id', $judgeId)->count();

        // 🔹 Upcoming assigned events
        $assignedEvents = EventJudge::with('event.categories')
            ->where('judge_id', $judgeId)
            ->whereHas('event', function($q) {
                $q->where('status', 'upcoming');
            })
            ->get()
            ->map(fn($ej) => $ej->event);

        $upcomingAssigned = $assignedEvents->count();

        return view('dashboards.judge', compact('totalAssigned', 'upcomingAssigned', 'assignedEvents'));
    }
}
