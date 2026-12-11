@extends('layouts.dashboard-layout')

@section('title', $event->name . ' - Result')
@section('page-title', $event->name . ' - Result')

@section('content')
<div class="container py-4">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Event Result --}}
    @if($event->result)
    <div class="card shadow-sm p-3">
        <h5 class="mb-3">Result</h5>
        <table class="table table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>Position</th>
                    <th>Students</th>
                    <th>Reg No</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>First</td>
                    <td>
                        @foreach($event->result->first ?? [] as $id)
                            @php $student = \App\Models\Student::find($id); @endphp
                            <span @if($student && $student->id === Auth::user()->studentProfile->id) class="fw-bold text-success" @endif>
                                {{ $student->name ?? '—' }}
                            </span><br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->first ?? [] as $id)
                            @php $student = \App\Models\Student::find($id); @endphp
                            <span @if($student && $student->id === Auth::user()->studentProfile->id) class="fw-bold text-success" @endif>
                                {{ $student->id ?? '—' }}
                            </span><br>
                        @endforeach
                </tr>
                <tr>
                    <td>Second</td>
                    <td>
                        @foreach($event->result->second ?? [] as $id)
                            @php $student = \App\Models\Student::find($id); @endphp
                            <span @if($student && $student->id === Auth::user()->studentProfile->id) class="fw-bold text-success" @endif>
                                {{ $student->name ?? '—' }}
                            </span><br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->second ?? [] as $id)
                            @php $student = \App\Models\Student::find($id); @endphp
                            <span @if($student && $student->id === Auth::user()->studentProfile->id) class="fw-bold text-success" @endif>
                                {{ $student->id ?? '—' }}
                            </span><br>
                        @endforeach
                </tr>
                <tr>
                    <td>Third</td>
                    <td>
                        @foreach($event->result->third ?? [] as $id)
                            @php $student = \App\Models\Student::find($id); @endphp
                            <span @if($student && $student->id === Auth::user()->studentProfile->id) class="fw-bold text-success" @endif>
                                {{ $student->name ?? '—' }}
                            </span><br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($event->result->third ?? [] as $id)
                            @php $student = \App\Models\Student::find($id); @endphp
                            <span @if($student && $student->id === Auth::user()->studentProfile->id) class="fw-bold text-success" @endif>
                                {{ $student->id ?? '—' }}
                            </span><br>
                        @endforeach
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    @else
        <div class="alert alert-info">Results have not been published for this event yet.</div>
    @endif

    <a href="{{ route('student.events.index') }}" class="btn btn-outline-secondary mt-3">
        <i class="fas fa-arrow-left me-1"></i> Back to Events
    </a>
</div>
@endsection
