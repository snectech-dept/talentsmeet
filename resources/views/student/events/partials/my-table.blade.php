<div class="p-3 border rounded-3 shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center myEventsTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Event Status</th>
                    <th>Mode</th>
                    <th>Category</th>
                    <th>Section</th>
                    <th>Participation Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $participation)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('student.events.show', $participation->event) }}" class="text-decoration-none fw-semibold text-dark">
                                {{ $participation->event->name }}
                            </a>
                        </td>
                        <td>{{ optional($participation->event->date)->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $participation->event->status == 'upcoming' ? 'info text-dark' : ($participation->event->status == 'completed' ? 'secondary' : 'success') }}">
                                {{ ucfirst(str_replace('_',' ', $participation->event->status)) }}
                            </span>
                        </td>
                        <td>{{ ucfirst($participation->event->event_mode) }}</td>
                        <td>{{ $participation->event->pointsCategory->point_category ?? '—' }}</td>
                        <td>@if($participation->event->categories->count())
                            {{ $participation->event->categories->pluck('name')->join(', ') }}
                        @else
                            —
                        @endif</td>
                        <td>
                            @php
                                $badgeColors = [
                                    'registered' => 'primary',
                                    'attended' => 'success',
                                    'absent' => 'warning text-dark',
                                    'disqualified' => 'danger',
                                ];
                            @endphp
                            <span class="badge bg-{{ $badgeColors[$participation->status] ?? 'secondary' }}">
                                {{ ucfirst($participation->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('student.events.show', $participation->event) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-eye"></i>
                            </a>

                            @if($participation->event->status === 'upcoming')
                                <form method="POST" action="{{ route('student.events.unregister', $participation->event) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-times"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <!-- <tr><td colspan="9" class="text-muted">No events found in this section.</td></tr> -->
                @endforelse
            </tbody>
        </table>
    </div>
</div>
