<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class EventController extends Controller
{
    // Other methods...
    public function downloadAllEvents()
    {
        $events = Event::with(['categories', 'pointsCategory'])->get();

        $pdf = PDF::loadView('events.download', compact('events'));
        
        return $pdf->download('events-list.pdf');
    }
}