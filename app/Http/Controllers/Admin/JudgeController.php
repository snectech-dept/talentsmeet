<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Judge;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class JudgeController extends Controller
{
    public function index()
    {
        $judges = Judge::with('user')->get();
        return view('admin.judges.index', compact('judges'));
    }

    public function create()
    {
        return view('admin.judges.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'contact_number' => 'nullable|string|max:20',
            'designation' => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'judge',
        ]);

        $judge = Judge::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'email' => $request->email,
            'contact_number' => $request->contact_number,
            'designation' => $request->designation,
        ]);

        return redirect()->route('admin.judges.index')->with('success', 'Judge added successfully!');
    }

    public function show(Judge $judge)
    {
        return view('admin.judges.show', compact('judge'));
    }

    public function edit(Judge $judge)
    {
        return view('admin.judges.edit', compact('judge'));
    }

    public function update(Request $request, Judge $judge)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $judge->user_id,
            'contact_number' => 'nullable|string|max:20',
            'designation' => 'nullable|string|max:255',
        ]);

        $judge->update($request->only('name', 'email', 'contact_number', 'designation'));
        $judge->user->update(['name' => $request->name, 'email' => $request->email]);

        return redirect()->route('admin.judges.index')->with('success', 'Judge updated successfully!');
    }

    public function destroy(Judge $judge)
    {
        if ($judge->user) $judge->user->delete();
        $judge->delete();

        return redirect()->route('admin.judges.index')->with('success', 'Judge deleted successfully!');
    }
}
