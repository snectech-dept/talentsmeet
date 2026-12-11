<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Event;
use App\Models\PointsMaster;
use App\Models\Gallery;
use App\Models\Video;
use App\Models\Setting;
use App\Models\Faq;
use App\Models\InstitutionLeaderboard;
use App\Models\CategoryLeaderboard;
use App\Models\Institution;
use App\Models\Stream;
use Barryvdh\DomPDF\Facade\Pdf;

class HomeController extends Controller
{
    public function index()
    {
        // Upcoming events
        $events = Event::with('categories', 'pointsCategory')
            ->orderBy('date', 'asc')
            ->get();

        // Latest gallery images
        $galleries = Gallery::latest()->take(8)->get();

        // Latest videos
        $videos = Video::latest()->take(6)->get();

        // Dynamic website settings
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        // FAQs
        $faqs = Faq::where('status', 1)->latest()->get();

        // Leaderboards
        $streams = Stream::orderBy('name')->get();

        $institutionLeaderboard = InstitutionLeaderboard::with(['institution.stream'])
            ->orderBy('total_points', 'desc')
            ->take(10)
            ->get();

        // Category leaderboard as matrix per institution
        $categoryLeaderboard = CategoryLeaderboard::with(['institution.stream'])
            ->orderBy('total_points', 'desc')
            ->get();

        // Count total events
        $totalEvents = Event::count();

        // Count total institutions
        $totalInstitutions = Institution::count();

        return view('home', compact(
            'events',
            'galleries',
            'videos',
            'settings',
            'faqs',
            'institutionLeaderboard',
            'categoryLeaderboard',
            'streams',
            'totalEvents',
            'totalInstitutions'
        ));
    }

    public function gallery()
    {
        $galleries = Gallery::latest()->get();
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('gallery', compact('galleries', 'settings'));
    }

    public function videos()
    {
        $videos = Video::latest()->get();
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('videos', compact('videos', 'settings'));
    }

    public function faqs()
    {
        $faqs = Faq::latest()->get();
        return view('faqs', compact('faqs'));
    }

    /**
     * Download full leaderboard as PDF
     */
    public function downloadLeaderboard()
    {
        $streams = Stream::orderBy('name')->get();

        $institutionLeaderboard = InstitutionLeaderboard::with(['institution.stream'])
            ->orderBy('total_points', 'desc')
            ->get();

        $categoryLeaderboard = CategoryLeaderboard::with(['institution.stream'])
            ->orderBy('total_points', 'desc')
            ->get();

        $pdf = Pdf::loadView('partials.leaderboard-pdf', compact(
            'institutionLeaderboard',
            'categoryLeaderboard',
            'streams'
        ));

        return $pdf->download('TalentsMeet_Leaderboard.pdf');
    }

    /**
     * Full leaderboard page (matrix style)
     */
    public function fullLeaderboard()
    {
        $streams = Stream::orderBy('name')->get();

        $institutionLeaderboard = InstitutionLeaderboard::with(['institution.stream'])
            ->orderByDesc('total_points')
            ->get();

        $categoryLeaderboard = CategoryLeaderboard::with(['institution.stream'])
            ->orderByDesc('total_points')
            ->get();

        return view('leaderboard.full', compact(
            'institutionLeaderboard',
            'categoryLeaderboard',
            'streams'
        ));
    }

    public function allEvents()
    {
        $events = Event::with('categories', 'pointsCategory')
            ->orderBy('date', 'asc')
            ->get();

        return view('events.all', compact('events'));
    }



}
