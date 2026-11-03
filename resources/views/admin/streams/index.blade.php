@extends('layouts.dashboard-layout')

@section('title', 'Manage Streams')
@section('page-title', 'Streams')

@section('content')
<div class="container py-4">
    <a href="{{ route('admin.streams.create') }}" class="btn btn-gradient mb-3"><i class="fas fa-plus me-2"></i>Add Stream</a>

    <div class="card p-3 shadow-sm">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($streams as $stream)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $stream->name }}</td>
                        <td>
                            <a href="{{ route('admin.streams.edit', $stream) }}" class="btn btn-sm btn-warning"><i class="fas fa-pen"></i></a>
                            <form action="{{ route('admin.streams.destroy', $stream) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this stream?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
