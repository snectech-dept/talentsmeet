@extends('layouts.dashboard-layout')

@section('title', 'Student Details')
@section('page-title', 'Student Details')

@section('content')
    <div class="container mt-4">
        @php
            $idCardOpen = \App\Models\Setting::isIdCardDownloadOpen();
        @endphp
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h4 class="text-primary mb-0">{{ $student->name }}</h4>
                @if($idCardOpen)
                    <a href="{{ route('institution.students.idCard.download', $student->id) }}" class="btn btn-primary">
                        <i class="fas fa-id-card me-2"></i> Download ID Card
                    </a>
                @else
                    <button class="btn btn-secondary" disabled title="ID Card download is currently closed by admin">
                        <i class="fas fa-lock me-2"></i> ID Card Download Closed
                    </button>
                @endif
            </div>

            <table class="table table-bordered">
                <tr>
                    <th>Reg No</th>
                    <td>{{ $student->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $student->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $student->email }}</td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td>{{ $student->phone ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Section</th>
                    <td>{{ $student->category?->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Chest No</th>
                    <td>{{ $student->chest_no ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Profile Photo</th>
                    <td>
                        @if($student->profile_photo)
                            <img src="{{ asset('storage/' . $student->profile_photo) }}" alt="Profile Photo" width="80">
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
            </table>

            <a href="{{ route('institution.students.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>
@endsection