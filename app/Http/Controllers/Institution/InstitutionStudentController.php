<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class InstitutionStudentController extends Controller
{
    /**
     * Display a listing of the institution's students.
     */
    public function index()
    {
        $institutionId = Auth::user()->institutionAccount->id ?? null;

        $students = Student::with('user')
            ->where('institution_id', $institutionId)
            ->get();

        return view('institution.students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        $categories = Category::all();
        return view('institution.students.create', compact('categories'));
    }

    /**
     * Store a newly created student and linked user.
     */
    public function store(Request $request)
    {
        $institutionId = Auth::user()->institutionAccount->id ?? null;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'chest_no' => 'required|string|max:50|unique:students,chest_no',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'category_id' => 'required|exists:categories,id',
        ], [
            'category_id.required' => 'The section selection is required.',
            'category_id.exists' => 'The selected section is invalid.',
            'chest_no.required' => 'The Chest No (UID) is required.',
            'chest_no.unique' => 'This Chest No (UID) has already been taken.',
        ]);

        \DB::transaction(function () use ($request, $institutionId) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'student',
            ]);

            $data = $request->only(['name', 'email', 'phone', 'chest_no', 'category_id']);
            $data['institution_id'] = $institutionId;
            $data['user_id'] = $user->id;

            if ($request->hasFile('profile_photo')) {
                $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
            }

            Student::create($data);
        });

        return redirect()->route('institution.students.index')
            ->with('success', 'Student created successfully!');
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student)
    {
        $this->authorizeStudent($student);

        $student->load('user', 'institution');
        return view('institution.students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        $this->authorizeStudent($student);
        $categories = Category::all();
        return view('institution.students.edit', compact('student', 'categories'));
    }

    /**
     * Update the specified student.
     */
    public function update(Request $request, Student $student)
    {
        $this->authorizeStudent($student);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'phone' => 'nullable|string|max:20',
            'chest_no' => 'required|string|max:50|unique:students,chest_no,' . $student->id,
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'category_id' => 'required|exists:categories,id',
        ], [
            'category_id.required' => 'The section selection is required.',
            'category_id.exists' => 'The selected section is invalid.',
            'chest_no.required' => 'The Chest No (UID) is required.',
            'chest_no.unique' => 'This Chest No (UID) has already been taken.',
        ]);

        \DB::transaction(function () use ($request, $student) {
            $data = $request->only(['name', 'email', 'phone', 'chest_no', 'category_id']);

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

        return redirect()->route('institution.students.index')
            ->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student)
    {
        $this->authorizeStudent($student);

        if ($student->user) {
            $student->user->delete();
        }
        $student->delete();

        return redirect()->route('institution.students.index')
            ->with('success', 'Student deleted successfully!');
    }

    /**
     * Ensure the student belongs to the logged-in institution.
     */
    protected function authorizeStudent(Student $student)
    {
        $institutionId = Auth::user()->institutionAccount->id ?? null;

        abort_if($student->institution_id !== $institutionId, 403, 'Unauthorized access.');
    }
}
