<div class="card p-3 shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center eventsTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Mode</th>
                    <th>Stream</th>
                    <th>Category</th>
                    <th>Section</th>
                    @if($status === 'upcoming')
                        <th>Action</th>
                    @elseif($status === 'result_published')
                        <th>Result</th>
                    @else
                        <th>View</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @php
                    $student = Auth::user()->studentProfile ?? null;
                @endphp

                @forelse($events as $event)
                    @php
                        $isRegistered = $student
                            ? \App\Models\EventParticipant::where('event_id', $event->id)
                                ->where('student_id', $student->id)
                                ->exists()
                            : false;
                        $result = $event->result ?? null;
                        $studentResult = null;
                        $hasCategory = $student 
                            ? $event->isStudentEligible($student)
                            : false;

                        if($result && $student){
                            if(in_array($student->id, $result->first ?? [])) $studentResult = '1st';
                            elseif(in_array($student->id, $result->second ?? [])) $studentResult = '2nd';
                            elseif(in_array($student->id, $result->third ?? [])) $studentResult = '3rd';
                        }
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $event->name }}</td>
                        <td>{{ optional($event->date)->format('d M Y') }}</td>
                        <td>{{ ucfirst($event->event_mode) }}</td>
                        <td>
                            @if($event->stream)
                                <span class="badge bg-primary">{{ $event->stream->name }}</span>
                            @else
                                <span class="badge bg-secondary">All Streams</span>
                            @endif
                        </td>
                        <td>{{ $event->pointsCategory->point_category ?? '-' }}</td>
                        <td>@if($event->categories->count())
                                {{ $event->categories->pluck('name')->join(', ') }}
                            @else
                                -
                            @endif</td>

                        @if($status === 'upcoming')
                            <td>
                                @if($hasCategory)
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('student.events.show', $event) }}" class="btn btn-sm btn-info text-white" title="View Event">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        @if($isRegistered)
                                            <form method="POST" action="{{ route('student.events.unregister', $event) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Unregister</button>
                                            </form>
                                        @else
                                            @if($event->isModeRegistrationOpen())
                                                @php
                                                    $limitError = null;
                                                    $canRegister = $student
                                                        ? ($student->canRegisterForEvent($event, $limitError) && !$event->hasReachedMaxParticipantsForStudent($student, $limitError))
                                                        : true;
                                                @endphp
                                                @if($canRegister)
                                                    <form method="POST" action="{{ route('student.events.register', $event) }}">
                                                        @csrf
                                                        <button class="btn btn-sm btn-gradient">Register</button>
                                                    </form>
                                                @else
                                                    <button class="btn btn-sm btn-secondary" disabled title="{{ $limitError }}">Limit Reached</button>
                                                @endif
                                            @else
                                                <button class="btn btn-sm btn-secondary" disabled title="Registration closed for {{ $event->event_mode }} events">Closed</button>
                                            @endif
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">Not eligible</span>
                                @endif
                            </td>

                        @elseif($status === 'result_published')
                            <td>
                                @if($studentResult)
                                    <span class="badge bg-warning text-dark">{{ $studentResult }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                                <a href="{{ route('student.events.result', $event) }}" class="btn btn-sm btn-info text-white ms-2">
                                    View Result
                                </a>
                            </td>

                        @else
                            <td>
                                <a href="{{ route('student.events.show', $event) }}" class="btn btn-sm btn-info text-white">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        @endif
                    </tr>
                @empty
                    <!-- <tr>
                        <td colspan="7" class="text-muted">No events found.</td>
                    </tr> -->
                @endforelse
            </tbody>
        </table>
    </div>
</div>
