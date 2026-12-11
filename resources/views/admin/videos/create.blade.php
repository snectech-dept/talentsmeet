@extends('layouts.dashboard-layout')

@section('title', 'Add Video')
@section('page-title', 'Add Video')

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-body">

            <!-- Display Errors -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error) 
                            <li>{{ $error }}</li> 
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Video Title -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter video title" required>
                </div>

                <!-- Video Type -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Video Type</label>
                    <select name="video_type" id="video_type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="system">Upload System Video</option>
                        <option value="youtube">YouTube URL</option>
                    </select>
                </div>

                <!-- System Video Upload -->
                <div class="mb-3" id="system_video" style="display:none;">
                    <label class="form-label fw-bold">Upload Video</label>
                    <input type="file" name="video_file" class="form-control" accept="video/*">
                </div>

                <!-- YouTube URL -->
                <div class="mb-3" id="youtube_video" style="display:none;">
                    <label class="form-label fw-bold">YouTube URL</label>
                    <input type="url" name="youtube_url" class="form-control" placeholder="https://youtube.com/..." >
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.videos.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Back
                    </a>
                    <button type="submit" class="btn btn-gradient">
                        <i class="bi bi-check-circle"></i> Add Video
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.getElementById('video_type').addEventListener('change', function(){
    document.getElementById('system_video').style.display = (this.value === 'system') ? 'block' : 'none';
    document.getElementById('youtube_video').style.display = (this.value === 'youtube') ? 'block' : 'none';
});
</script>
@endsection
