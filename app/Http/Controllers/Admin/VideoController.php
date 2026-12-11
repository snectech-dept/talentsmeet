<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::latest()->get();
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.videos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video_type' => 'required|in:system,youtube',
            'video_file' => 'nullable|mimes:mp4,mov,ogg|max:20480',
            'youtube_url' => 'nullable|url',
        ]);

        $data = ['title' => $request->title, 'video_type' => $request->video_type];

        if ($request->video_type === 'system' && $request->hasFile('video_file')) {
            $data['video_path'] = $request->file('video_file')->store('videos', 'public');
        } elseif ($request->video_type === 'youtube') {
            $data['youtube_url'] = $this->getYouTubeEmbedUrl($request->youtube_url);
        }

        Video::create($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video added successfully!');
    }

    public function destroy(Video $video)
    {
        if ($video->video_type === 'system' && $video->video_path) {
            Storage::disk('public')->delete($video->video_path);
        }

        $video->delete();
        return redirect()->route('admin.videos.index')->with('success', 'Video deleted successfully!');
    }

    private function getYouTubeEmbedUrl($url)
    {
        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/', $url, $matches);
        return isset($matches[1]) ? 'https://www.youtube.com/embed/' . $matches[1] : $url;
    }
}
