<?php

namespace App\Http\Controllers\Judge;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class JudgeProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $judge = $user->judgeAccount ?? \App\Models\Judge::firstOrCreate(
            ['user_id' => $user->id],
            ['name' => $user->name, 'email' => $user->email]
        );
        return view('judge.profile.edit', compact('judge'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $judge = $user->judgeAccount ?? \App\Models\Judge::firstOrCreate(
            ['user_id' => $user->id],
            ['name' => $user->name, 'email' => $user->email]
        );

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'contact_number' => 'nullable|string|max:20',
            'designation' => 'nullable|string|max:255',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->update(['name' => $request->name, 'email' => $request->email]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $judge->update($request->only('name', 'email', 'contact_number', 'designation'));

        return back()->with('success', 'Profile updated successfully!');
    }
}
