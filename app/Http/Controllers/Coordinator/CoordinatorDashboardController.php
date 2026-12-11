<?php
namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CoordinatorDashboardController extends Controller
{
    public function index()
    {
        $coordinator = auth()->user()->coordinatorAccount;

        // All events assigned to this coordinator
        $assignedEvents = $coordinator->events()->with('categories')->get();

        // Total assigned
        $totalAssigned = $assignedEvents->count();

        // Upcoming assigned events (status = 'upcoming')
        $upcomingEvents = $assignedEvents->filter(fn($event) => $event->status === 'upcoming');
        $upcomingAssigned = $upcomingEvents->count();

        return view('coordinator.dashboard', compact(
            'assignedEvents', 'totalAssigned', 'upcomingEvents', 'upcomingAssigned'
        ));
    }
}
