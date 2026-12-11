<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stream;
use Illuminate\Http\Request;

class StreamController extends Controller
{
    public function index()
    {
        $streams = Stream::orderBy('name')->get();
        return view('admin.streams.index', compact('streams'));
    }

    public function create()
    {
        return view('admin.streams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:streams,name',
        ]);

        Stream::create(['name' => $request->name]);
        return redirect()->route('admin.streams.index')->with('success', 'Stream created successfully!');
    }

    public function edit(Stream $stream)
    {
        return view('admin.streams.edit', compact('stream'));
    }

    public function update(Request $request, Stream $stream)
    {
        $request->validate([
            'name' => 'required|unique:streams,name,' . $stream->id,
        ]);

        $stream->update(['name' => $request->name]);
        return redirect()->route('admin.streams.index')->with('success', 'Stream updated successfully!');
    }

    public function destroy(Stream $stream)
    {
        $stream->delete();
        return redirect()->route('admin.streams.index')->with('success', 'Stream deleted successfully!');
    }
}
