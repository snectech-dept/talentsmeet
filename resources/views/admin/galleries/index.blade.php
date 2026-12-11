@extends('layouts.dashboard-layout') <!-- assuming you have an admin layout -->

@section('title', 'Manage Gallery')
@section('page-title', 'Manage Gallery')

@section('content')
<div class="container mt-4">
    <!-- <h2>Gallery Management</h2> -->

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Upload New Image -->
    <div class="card mb-4">
        <div class="card-header">Add New Image</div>
        <div class="card-body">
            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Image Title</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Enter title" required>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Select Image</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-gradient">Upload</button>
            </form>
        </div>
    </div>

    <!-- Existing Images -->
    <div class="card">
        <div class="card-header">Gallery Images</div>
        <div class="card-body table-responsive">
            @if($galleries->count())
                <table class="table table-bordered" id="galleryTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Preview</th>
                            <th>Title</th>
                            <th>Uploaded At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($galleries as $gallery)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" width="100">
                                </td>
                                <td>{{ $gallery->title }}</td>
                                <td>{{ $gallery->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="btn btn-sm btn-gradient"><i class="fas fa-pen"></i></a>
                                    <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No images uploaded yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new DataTable('#galleryTable', {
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

