<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Institution;
use App\Models\Student;
use App\Models\Judge;
use App\Models\Coordinator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration form.
     */
    public function create(): View
    {
        // Load all approved institutions for student dropdown
        $institutions = Institution::where('is_approved', true)->orderBy('name')->get();
        return view('auth.register', compact('institutions'));
    }

    /**
     * Handle new user registration.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password'       => ['required', 'confirmed', Rules\Password::defaults()],
            'role'           => ['required', 'in:student,institution,judge,coordinator'],
            'institution_id' => ['nullable', 'exists:institutions,id'],
        ]);

        if ($request->role === 'institution') {
            /**
             * 1️⃣ Institution Registration
             * Create a new institution + user account.
             */
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'institution',
            ]);

            $institution = Institution::create([
                'name'        => $request->name,
                'email'       => $request->email,
                'is_approved' => false,
                'user_id'     => $user->id, // ✅ link user to institution
            ]);

            $user->update(['institution_id' => $institution->id]); // reverse link
        } 
        elseif ($request->role === 'student') {
            /**
             * 2️⃣ Student Registration
             * Create user in `users` + student in `students`.
             */
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'student',
            ]);

            Student::create([
                'user_id'        => $user->id,
                'institution_id' => $request->institution_id,
                'name'           => $request->name,
                'email'          => $request->email,
            ]);
        }
        elseif ($request->role === 'judge') {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'judge',
            ]);

            Judge::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'email' => $request->email,
            ]);
        } elseif ($request->role === 'coordinator') {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'coordinator',
            ]);

            Coordinator::create([
                'user_id' => $user->id,
                'name'    => $request->name,
                'email'   => $request->email,
            ]);
        }


        event(new Registered($user));

        return redirect()
            ->route('login')
            ->with('status', 'Registration successful! Please log in to continue.');
    }
}
