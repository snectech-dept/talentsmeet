<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coordinator;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CoordinatorController extends Controller
{
    public function index()
    {
        $coordinators = Coordinator::orderBy('name')->get();
        return view('admin.coordinators.index', compact('coordinators'));
    }

    public function create()
    {
        return view('admin.coordinators.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'contact_number' => 'nullable|string|max:20',
            'designation' => 'nullable|string|max:255',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->filled('password') ? Hash::make($request->password) : Hash::make(\Str::random(12)),
            'role' => 'coordinator',
        ]);

        $coord = Coordinator::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'email' => $request->email,
            'contact_number' => $request->contact_number,
            'designation' => $request->designation,
        ]);

        return redirect()->route('admin.coordinators.index')->with('success','Coordinator created.');
    }

    public function show(Coordinator $coordinator)
    {
        return view('admin.coordinators.show', compact('coordinator'));
    }

    public function edit(Coordinator $coordinator)
    {
        return view('admin.coordinators.edit', compact('coordinator'));
    }

    public function update(Request $request, Coordinator $coordinator)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$coordinator->user_id,
            'contact_number' => 'nullable|string|max:20',
            'designation' => 'nullable|string|max:255',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // update linked user
        if ($coordinator->user) {
            $coordinator->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
            if ($request->filled('password')) {
                $coordinator->user->update(['password' => Hash::make($request->password)]);
            }
        }

        $coordinator->update($request->only(['name','email','contact_number','designation']));

        return redirect()->route('admin.coordinators.index')->with('success','Coordinator updated.');
    }

    public function destroy(Coordinator $coordinator)
    {
        if ($coordinator->user) $coordinator->user->delete();
        $coordinator->delete();
        return redirect()->route('admin.coordinators.index')->with('success','Coordinator deleted.');
    }
}
