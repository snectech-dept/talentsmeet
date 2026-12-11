<div class="card mt-3 p-3 shadow-sm">
    @forelse($events as $event)
        @if($event->result)
            <div class="mb-4">
                <h6>
                    <b>Event:</b> {{ $event->name }} <br>
                    <b>Category:</b> {{ $event->pointsCategory?->point_category ?? '—' }} <br>
                    <b>Section:</b>  @if($event->categories->count())
                        {{ $event->categories->pluck('name')->join(', ') }}
                    @else
                        —
                    @endif
                </h6>

                <table class="table table-bordered text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Position</th>
                            <th>Chest No</th>
                            <th>Reg No</th>
                            <th>Students</th>
                            <th>Institution</th>
                            <th>Section</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(['first','second','third'] as $pos)
                            <tr>
                                <td>{{ ucfirst($pos) }}</td>
                                <td>
                                    @foreach($event->result->$pos ?? [] as $id)
                                        {{ $students[$id]->chest_no ?? '—' }}<br>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($event->result->$pos ?? [] as $id)
                                        {{ $students[$id]->id ?? '—' }}<br>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($event->result->$pos ?? [] as $id)
                                        {{ $students[$id]->name ?? '—' }}<br>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($event->result->$pos ?? [] as $id)
                                        {{ $students[$id]->institution->name ?? '—' }}<br>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($event->result->$pos ?? [] as $id)
                                        {{ $students[$id]->category->name ?? '—' }}<br>
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @empty
        <p class="text-muted">No results found for the selected filters.</p>
    @endforelse
</div>
