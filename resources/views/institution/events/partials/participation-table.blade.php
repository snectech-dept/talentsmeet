<div class="p-3 border rounded-3 shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center institutionParticipantsTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Reg No</th>
                    <th>Chest No</th>
                    <th>Student Name</th>
                    <th>Student Section</th>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Category</th>
                    <th>Section</th>
                    <th>Mode</th>
                    <th>Participation Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->student->id ?? '—' }}</td>
                        <td>{{ $p->student->chest_no ?? '—' }}</td>
                        <td>{{ $p->student->name ?? '—' }}</td>
                        <td>{{ $p->student->category->name ?? '—' }}</td>
                        <td>{{ $p->event->name ?? '—' }}</td>
                        <td>{{ optional($p->event->date)->format('d M Y') }}</td>
                        <td>{{ $p->event->time ? \Carbon\Carbon::parse($p->event->time)->format('h:i A') : '—' }}</td>
                        <td>{{ $p->event->pointsCategory->point_category ?? '—' }}</td>
                        <td>@if($p->event->categories->count())
                            {{ $p->event->categories->pluck('name')->join(', ') }}
                        @else
                            —
                        @endif</td>
                        <td>{{ ucfirst($p->event->event_mode ?? '—') }}</td>
                        <td>
                            <span class="badge 
                                @if($p->status=='registered') bg-primary
                                @elseif($p->status=='attended') bg-success
                                @elseif($p->status=='absent') bg-warning text-dark
                                @elseif($p->status=='disqualified') bg-danger
                                @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td>
                            @if($p->event->status === 'upcoming')
                                <form action="{{ route('institution.participants.unregister', $p) }}" method="POST" onsubmit="return confirm('Unregister this student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-user-minus"></i>
                                    </button>
                                </form>
                            @elseif($p->event->status === 'result_published')
                                <a href="{{ route('institution.events.result', $p->event->id) }}" class="btn btn-sm btn-outline-success" title="View Result">
                                    <i class="fas fa-trophy"></i> View Result
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <!-- <tr><td colspan="11" class="text-muted">No participations found.</td></tr> -->
                @endforelse
            </tbody>
        </table>
    </div>
</div>
