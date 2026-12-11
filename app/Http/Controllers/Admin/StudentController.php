<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;


class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['user', 'institution', 'category'])
            ->withCount([
                'participations as stage_participations_count' => function ($q) {
                    $q->whereHas('event', fn($eq) => $eq->where('event_mode', 'stage'));
                }
            ])
            ->get();
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $institutions = Institution::all();
        $categories = Category::all();
        return view('admin.students.create', compact('institutions', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'institution_id' => 'required|exists:institutions,id',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'chest_no' => 'required|string|max:50|unique:students,chest_no',
            'category_id' => 'required|exists:categories,id',
        ], [
            'category_id.required' => 'The section selection is required.',
            'category_id.exists' => 'The selected section is invalid.',
            'chest_no.required' => 'The Chest No (UID) is required.',
            'chest_no.unique' => 'This Chest No (UID) has already been taken.',
        ]);

        \DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'student',
            ]);

            $data = $request->only(['name', 'email', 'phone', 'institution_id', 'chest_no', 'category_id']);

            // Handle profile photo
            if ($request->hasFile('profile_photo')) {
                $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
            }

            $data['user_id'] = $user->id;

            Student::create($data);
        });

        return redirect()->route('admin.students.index')
            ->with('success', 'Student and linked user created successfully!');
    }

    public function show(Student $student)
    {
        $student->load(['user', 'institution', 'category']);
        $hasStageEvents = $student->participations()
            ->whereHas('event', fn($eq) => $eq->where('event_mode', 'stage'))
            ->exists();
        return view('admin.students.show', compact('student', 'hasStageEvents'));
    }

    public function edit(Student $student)
    {
        $institutions = Institution::all();
        $categories = Category::all();
        return view('admin.students.edit', compact('student', 'institutions', 'categories'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'phone' => 'nullable|string|max:20',
            'institution_id' => 'required|exists:institutions,id',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'chest_no' => 'required|string|max:50|unique:students,chest_no,' . $student->id,
            'category_id' => 'required|exists:categories,id',
        ], [
            'category_id.required' => 'The section selection is required.',
            'category_id.exists' => 'The selected section is invalid.',
            'chest_no.required' => 'The Chest No (UID) is required.',
            'chest_no.unique' => 'This Chest No (UID) has already been taken.',
        ]);

        \DB::transaction(function () use ($request, $student) {
            $data = $request->only(['name', 'email', 'phone', 'institution_id', 'chest_no', 'category_id']);

            if ($request->hasFile('profile_photo')) {
                $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
            }

            $student->update($data);

            if ($student->user) {
                $student->user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                ]);
            }
        });

        return redirect()->route('admin.students.index')
            ->with('success', 'Student and linked user updated successfully!');
    }

    public function destroy(Student $student)
    {
        if ($student->user) {
            $student->user->delete();
        }
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Student and linked user deleted successfully!');
    }
}
