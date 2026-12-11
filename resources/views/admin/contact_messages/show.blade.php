@extends('layouts.dashboard-layout')

@section('title','View Contact Message')
@section('page-title','View Contact Message')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm p-3">
        <p><strong><i class="fas fa-user"></i> Name:</strong> {{ $message->name }}</p>
        <p><strong><i class="fas fa-envelope"></i> Email:</strong> {{ $message->email }}</p>
        <p><strong><i class="fas fa-heading"></i> Subject:</strong> {{ $message->subject }}</p>
        <p><strong><i class="fas fa-comment"></i> Message:</strong></p>
        <p>{{ $message->message }}</p>
        <p><strong><i class="fas fa-info-circle"></i> Status:</strong> 
            @if($message->status === 'pending')
                <span class="badge bg-warning text-dark">Pending</span>
            @else
                <span class="badge bg-success">Read</span>
            @endif
        </p>
        <p><strong><i class="fas fa-calendar-alt"></i> Received At:</strong> {{ $message->created_at->format('d M Y, h:i A') }}</p>
    </div>

    <a href="{{ route('admin.contact_messages.index') }}" class="btn btn-outline-secondary mt-3">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>
@endsection
