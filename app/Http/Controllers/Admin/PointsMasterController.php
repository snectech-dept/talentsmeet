<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\PointsMaster;
use Illuminate\Http\Request;

class PointsMasterController extends Controller
{
    public function index()
    {
        $points = PointsMaster::orderBy('point_category')->get();
        return view('admin.points.index', compact('points'));
    }

    public function create()
    {
        return view('admin.points.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'point_category' => 'required|string|max:255',
            'first' => 'required|integer|min:0',
            'second' => 'required|integer|min:0',
            'third' => 'required|integer|min:0',
            'participation' => 'required|integer|min:0',
        ]);

        PointsMaster::create($request->all());

        return redirect()->route('admin.points.index')->with('success', 'Points category created successfully!');
    }

    

    public function show($id)
    {
        $pointsMaster = PointsMaster::findOrFail($id);
        return view('admin.points.show', compact('pointsMaster'));
    }

    public function edit(PointsMaster $point)
    {
        return view('admin.points.edit', compact('point'));
    }

    public function update(Request $request, PointsMaster $point)
    {
        $request->validate([
            'point_category' => 'required|string|max:255',
            'first' => 'required|integer|min:0',
            'second' => 'required|integer|min:0',
            'third' => 'required|integer|min:0',
            'participation' => 'required|integer|min:0',
        ]);

        $point->update($request->all());

        return redirect()->route('admin.points.index')->with('success', 'Points category updated successfully!');
    }

    public function destroy(PointsMaster $point)
    {
        $point->delete();

        return redirect()->route('admin.points.index')->with('success', 'Points category deleted successfully!');
    }


}
