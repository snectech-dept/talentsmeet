@extends('layouts.dashboard-layout')

@section('title', 'Manage Videos')
@section('page-title', 'Manage Videos')

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-header text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-dark"><i class="bi bi-film"></i> All Videos</h5>
            <a href="{{ route('admin.videos.create') }}" class="btn btn-gradient">
                Add New Video
            </a>
        </div>
        <div class="card-body table-responsive">

            @if($videos->count())
                <table class="table table-bordered text-center align-middle table-hover" id="videosTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Preview</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($videos as $video)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $video->title }}</td>
                                <td>{{ ucfirst($video->video_type) }}</td>
                                <td>
                                    @if($video->video_type === 'system')
                                        <video width="250" controls class="img-fluid rounded shadow-sm">
                                            <source src="{{ asset('storage/'.$video->video_path) }}" type="video/mp4">
                                        </video>
                                    @else
                                        <div class="ratio ratio-16x9">
                                            <iframe src="{{ $video->youtube_url }}" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.videos.destroy', $video->id) }}" method="POST" onsubmit="return confirm('Delete this video?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center mb-0">No videos added yet.</p>
            @endif

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new DataTable('#videosTable', {
        responsive: true,
        pageLength: 10,
        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, 'All']
        ],
    });
});
</script>
@endsection


