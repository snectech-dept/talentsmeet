<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;

class StudentProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user(); // Logged-in student
        $studentProfile = $user->studentProfile; // Related record in students table
        $categories = Category::orderBy('name')->get();
        return view('student.profile.edit', compact('user', 'studentProfile','categories'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $studentProfile = $user->studentProfile;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|min:8|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'chest_no' => 'nullable|string|max:20|unique:students,chest_no,' . ($studentProfile->id ?? 'NULL'),
            'category_id' => 'nullable|exists:categories,id',
        ]);

        // ✅ Update user table
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // ✅ Update password if entered
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        // ✅ Prepare student data
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'chest_no' => $request->chest_no,
            'category_id' => $request->category_id,
        ];

        // ✅ Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        // ✅ Update or create student profile
        if ($studentProfile) {
            $studentProfile->update($data);
        } else {
            $user->studentProfile()->create($data);
        }

        return back()->with('success', 'Profile updated successfully!');
    }

}
