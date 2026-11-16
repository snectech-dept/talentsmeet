<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\User;
use App\Models\Stream;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class InstitutionController extends Controller
{
    /**
     * Display all institutions with optional stream filter.
     */
    public function index(Request $request)
    {
        $query = Institution::with(['user', 'stream'])
            ->withCount('students');

        if ($request->filled('stream_id')) {
            $query->where('stream_id', $request->stream_id);
        }

        if ($request->filled('status')) {
            $query->where('is_approved', $request->status === 'approved' ? true : false);
        }

        $institutions = $query->get();
        $streams = Stream::orderBy('name')->get();

        return view('admin.institutions.index', compact('institutions', 'streams'));
    }


    /**
     * Show create form.
     */
    public function create()
    {
        $streams = Stream::orderBy('name')->get();
        return view('admin.institutions.create', compact('streams'));
    }

    /**
     * Store a new institution + user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'address' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'stream_id' => 'required|exists:streams,id',
            'district' => 'nullable|string|max:255',
            'affiliation_number' => 'nullable|string|max:255',
            'postal_address' => 'nullable|string|max:255',
            'principal_name' => 'nullable|string|max:255',
            'principal_contact' => 'nullable|string|max:20',
            'vice_principal_name' => 'nullable|string|max:255',
            'vice_principal_contact' => 'nullable|string|max:20',
            'office_incharge_name' => 'nullable|string|max:255',
            'office_incharge_contact' => 'nullable|string|max:20',
        ]);

        // 1ï¸âƒ£ Create the user first
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'institution',
        ]);

        // 2ï¸âƒ£ Create the institution linked to this user
        $institution = new Institution([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'contact_number' => $request->contact_number,
            'stream_id' => $request->stream_id,
            'district' => $request->district,
            'affiliation_number' => $request->affiliation_number,
            'postal_address' => $request->postal_address,
            'principal_name' => $request->principal_name,
            'principal_contact' => $request->principal_contact,
            'vice_principal_name' => $request->vice_principal_name,
            'vice_principal_contact' => $request->vice_principal_contact,
            'office_incharge_name' => $request->office_incharge_name,
            'office_incharge_contact' => $request->office_incharge_contact,
            'is_approved' => false,
        ]);

        $institution->user_id = $user->id;
        $institution->save();

        // 3ï¸âƒ£ Link user back to institution
        $user->update(['institution_id' => $institution->id]);

        return redirect()
            ->route('admin.institutions.index')
            ->with('success', 'Institution and linked user created successfully!');
    }

    /**
     * Show edit form.
     */
    public function edit(Institution $institution)
    {
        $institution->load('user');
        $streams = Stream::orderBy('name')->get();
        return view('admin.institutions.edit', compact('institution', 'streams'));
    }

    /**
     * Update institution + linked user.
     */
    public function update(Request $request, Institution $institution)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . ($institution->user_id ?? 'NULL'),
            'password' => 'nullable|min:8|confirmed',
            'address' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'stream_id' => 'required|exists:streams,id',
            'district' => 'nullable|string|max:255',
            'affiliation_number' => 'nullable|string|max:255',
            'postal_address' => 'nullable|string|max:255',
            'principal_name' => 'nullable|string|max:255',
            'principal_contact' => 'nullable|string|max:20',
            'vice_principal_name' => 'nullable|string|max:255',
            'vice_principal_contact' => 'nullable|string|max:20',
            'office_incharge_name' => 'nullable|string|max:255',
            'office_incharge_contact' => 'nullable|string|max:20',
        ]);

        // ðŸ”¹ Update institution
        $institution->update([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'contact_number' => $request->contact_number,
            'stream_id' => $request->stream_id,
            'district' => $request->district,
            'affiliation_number' => $request->affiliation_number,
            'postal_address' => $request->postal_address,
            'principal_name' => $request->principal_name,
            'principal_contact' => $request->principal_contact,
            'vice_principal_name' => $request->vice_principal_name,
            'vice_principal_contact' => $request->vice_principal_contact,
            'office_incharge_name' => $request->office_incharge_name,
            'office_incharge_contact' => $request->office_incharge_contact,
        ]);

        // ðŸ”¹ Sync linked user (if exists)
        if ($institution->user) {
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $institution->user->update($userData);
        } elseif ($request->filled('password')) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'institution',
            ]);
            $institution->update(['user_id' => $user->id]);
        }

        return redirect()
            ->route('admin.institutions.index')
            ->with('success', 'Institution and linked user updated successfully!');
    }


    /**
     * Show institution details.
     */
    public function show(Institution $institution)
    {
        $institution->load(['user', 'students']);
        return view('admin.institutions.show', compact('institution'));
    }

    /**
     * Delete institution + linked user.
     */
    public function destroy(Institution $institution)
    {
        if ($institution->user) {
            $institution->user->delete();
        }
        $institution->delete();

        return redirect()
            ->route('admin.institutions.index')
            ->with('success', 'Institution and linked user deleted successfully!');
    }

    /**
     * Approve institution.
     */
    public function approve(Institution $institution)
    {
        $institution->update(['is_approved' => true]);
        return back()->with('success', 'Institution approved successfully!');
    }

    /**
     * Reject institution.
     */
    public function reject(Institution $institution)
    {
        $institution->update(['is_approved' => false]);
        return back()->with('success', 'Institution rejected successfully!');
    }
    /**
     * Download attendance sheet PDF for a specific institution.
     */
    public function downloadAttendanceSheet(Institution $institution)
    {
        ini_set('memory_limit', '256M');
        set_time_limit(300);

        $institution->load('stream');

        $students = $institution->students()
            ->with(['category', 'participations.event'])
            ->orderBy('chest_no')
            ->orderBy('name')
            ->get();

        $siteName = Setting::get('site_name', "SNEC TalentsMeet '26");

        $pdf = Pdf::loadView('pdf.attendance-sheet', [
            'institution' => $institution,
            'students' => $students,
            'siteName' => $siteName,
        ]);

        $pdf->setPaper('a4', 'landscape');

        $filename = 'attendance-sheet-' . \Illuminate\Support\Str::slug($institution->name) . '.pdf';

        return $pdf->download($filename);
    }
}