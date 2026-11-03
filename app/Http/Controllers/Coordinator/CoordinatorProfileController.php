<?php
namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CoordinatorProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $coordinator = $user->coordinatorAccount ?? \App\Models\Coordinator::firstOrCreate(
            ['user_id' => $user->id],
            ['name' => $user->name, 'email' => $user->email]
        );
        return view('coordinator.profile.edit', compact('user','coordinator'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $coordinator = $user->coordinatorAccount ?? \App\Models\Coordinator::firstOrCreate(
            ['user_id' => $user->id],
            ['name' => $user->name, 'email' => $user->email]
        );

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'contact_number' => 'nullable|string|max:20',
            'designation' => 'nullable|string|max:255',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->update(['name'=>$request->name,'email'=>$request->email]);
        if ($request->filled('password')) $user->update(['password'=>Hash::make($request->password)]);

        if ($coordinator) {
            $coordinator->update([
                'name' => $request->name,
                'email' => $request->email,
                'contact_number' => $request->contact_number,
                'designation' => $request->designation,
            ]);
        }

        return back()->with('success','Profile updated.');
    }
}
