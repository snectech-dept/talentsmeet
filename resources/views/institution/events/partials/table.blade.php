<div class="p-3 border rounded-3 shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center institutionEventsTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Mode</th>
                    <th>Stream</th>
                    <th>Category</th>
                    <th>Section</th>
                    <th>Status</th>
                    <th>Participants count</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $event->name }}</td>
                        <td>{{ optional($event->date)->format('d M Y') }}</td>
                        <td>{{ $event->time ? \Carbon\Carbon::parse($event->time)->format('h:i A') : '-' }}</td>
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
                            @endif
                        <td>
                            <span class="badge 
                                        @if($event->status == 'upcoming') bg-info text-dark
                                        @elseif($event->status == 'completed') bg-secondary
                                        @elseif($event->status == 'result_published') bg-success
                                        @elseif($event->status == 'ongoing') bg-primary
                                        @elseif($event->status == 'cancelled') bg-danger
                                        @endif">
                                {{ ucfirst(str_replace('_', ' ', $event->status)) }}
                            </span>
                        </td>
                        <td>
                            @php
                                $totalCount = $event->institution_participants_count ?? 0;
                            @endphp
                            @if($totalCount > 0)
                                <div class="fw-bold mb-1">Total: {{ $totalCount }}</div>
                                @php
                                    $sectionCounts = $event->participants
                                        ->groupBy(fn($p) => $p->student?->category?->name ?? 'Unassigned')
                                        ->map->count();
                                @endphp
                                <div class="d-flex flex-column gap-1 align-items-center">
                                    @foreach($sectionCounts as $secName => $secCount)
                                        <span class="badge bg-light text-dark border fw-normal" style="font-size: 0.75rem;">
                                            {{ $secName }}: <strong>{{ $secCount }}</strong>
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                0
                            @endif
                        </td>


                        <td>
                            <a href="{{ route('institution.events.show', $event) }}" class="btn btn-sm btn-info text-white"
                                title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>

                            @if($event->status === 'upcoming')
                                @if($event->isModeRegistrationOpen())
                                    <a href="{{ route('institution.events.registerForm', $event) }}" class="btn btn-sm btn-gradient"
                                        title="Register Student">
                                        <i class="fas fa-user-plus"></i>
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled
                                        title="Registration closed for {{ $event->event_mode }} events">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                @endif
                            @elseif($event->status === 'result_published')
                                <a href="{{ route('institution.events.result', $event) }}" class="btn btn-sm btn-success"
                                    title="View Result">
                                    <i class="fas fa-trophy"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <!-- <tr><td colspan="9" class="text-muted">No events found.</td></tr> -->
                @endforelse
            </tbody>
        </table>
    </div>
</div>