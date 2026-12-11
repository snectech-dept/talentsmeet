@extends('layouts.dashboard-layout')

@section('title', 'Edit Event')
@section('page-title', 'Edit Event')

@section('content')
<div class="container py-4">
    <div class="card p-4">
        <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="points_master_id" class="form-select">
                        <option value="">-- Select Category --</option>
                        @foreach($pointsCategories as $p)
                            <option value="{{ $p->id }}" {{ $event->points_master_id == $p->id ? 'selected' : '' }}>
                                {{ $p->point_category }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sections</label>
                    <select name="category_ids[]" id="categorySelect" class="form-select" multiple>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" data-starred="{{ $c->is_starred ? '1' : '0' }}"
                                {{ $event->categories->contains('id', $c->id) ? 'selected' : '' }}>
                                {{ $c->name }}{{ $c->is_starred ? ' ★ (Starred)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl (Windows) / Cmd (Mac) to select multiple</small>
                </div>

                
            </div>

            <div class="mb-3">
                <label class="form-label">Event Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $event->name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description (optional)</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date"
                        name="date"
                        value="{{ old('date', optional($event->date)->format('Y-m-d')) }}"
                        class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Time</label>
                    <input type="time"
                        name="time"
                        value="{{ old('time', optional(\Carbon\Carbon::parse($event->time))->format('H:i')) }}"
                        class="form-control">
                </div>
                <div class="col-md-3" id="normalMaxParticipantsWrapper">
                    <label class="form-label">Max Participants (Normal Section)</label>
                    <input type="number"
                        name="max_participants"
                        id="normalMaxParticipantsInput"
                        value="{{ old('max_participants', $event->max_participants) }}"
                        class="form-control"
                        min="1">
                </div>
                <div class="col-md-3 d-none" id="starredMaxParticipantsWrapper">
                    <label class="form-label">Max Participants (&#9733; Starred Section)</label>
                    <input type="number"
                        name="starred_max_participants"
                        id="starredMaxParticipantsInput"
                        value="{{ old('starred_max_participants', $event->starred_max_participants) }}"
                        class="form-control"
                        min="1">
                </div>
            </div>


            <div class="mb-3">
                <label class="form-label">Duration</label>
                <input type="text" name="duration" value="{{ $event->duration }}" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Poster (optional)</label><br>
                @if($event->poster)
                    <img src="{{ asset('storage/' . $event->poster) }}" alt="poster" class="img-thumbnail mb-2" style="max-height: 150px;">
                @endif
                <input type="file" name="poster" class="form-control">
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="upcoming" {{ $event->status == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="completed" {{ $event->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="result_published" {{ $event->status == 'result_published' ? 'selected' : '' }}>Result Published</option>
                        <option value="ongoing" {{ $event->status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                        <option value="cancelled" {{ $event->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Event Mode</label>
                    <select name="event_mode" class="form-select">
                        <option value="stage" {{ $event->event_mode == 'stage' ? 'selected' : '' }}>Stage</option>
                        <option value="non-stage" {{ $event->event_mode == 'non-stage' ? 'selected' : '' }}>Non Stage</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Streams (optional)</label>
                <select name="stream_ids[]" class="form-select" multiple size="4">
                    @php
                        $selectedStreams = old('stream_ids', $event->streams->pluck('id')->toArray());
                    @endphp
                    @foreach($streams as $stream)
                        <option value="{{ $stream->id }}" {{ in_array($stream->id, $selectedStreams) ? 'selected' : '' }}>
                            {{ $stream->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Hold Ctrl (Windows) / Cmd (Mac) to select multiple streams. Leave unselected for all streams.</small>
            </div>

            <hr>
            <h5>Rules</h5>
            <div id="rulesWrapper" class="mb-3">
                @forelse($event->rules as $rule)
                    <div class="input-group mb-2 rule-row">
                        <input type="text" name="rules[]" class="form-control" value="{{ $rule->rule }}">
                        <button type="button" class="btn btn-outline-danger btn-remove">Remove</button>
                    </div>
                @empty
                    <div class="input-group mb-2 rule-row">
                        <input type="text" name="rules[]" class="form-control" placeholder="Rule text">
                        <button type="button" class="btn btn-outline-danger btn-remove">Remove</button>
                    </div>
                @endforelse
            </div>
            <button type="button" id="addRule" class="btn btn-sm btn-outline-primary mb-3">+ Add rule</button>

            <hr>
            <h5>Judges</h5>
            <div class="mb-3">
                <select name="judge_ids[]" class="form-select" multiple size="5">
                    @foreach($judges as $judge)
                        <option value="{{ $judge->id }}" 
                            {{ $event->judges->contains('id', $judge->id) ? 'selected' : '' }}>
                            {{ $judge->name }} ({{ $judge->designation }})
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple judges.</small>
            </div>
            <hr>
            <h5>Coordinators</h5>
            <div class="mb-3">
                <select name="coordinator_ids[]" class="form-select" multiple>
                    @foreach($coordinators as $coord)
                        <option value="{{ $coord->id }}" {{ $event->coordinators->contains($coord->id) ? 'selected' : '' }}>
                            {{ $coord->name }} ({{ $coord->email }})
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple coordinators.</small>
            </div>

            <hr>
            <h5>Venues</h5>
            <div id="venuesWrapper" class="mb-3">
                @foreach($event->venues as $i => $v)
                    <div class="venue-row row g-2 mb-2">
                        <div class="col-md-5"><input type="text" name="venues[{{ $i }}][name]" value="{{ $v->name }}" class="form-control" placeholder="Venue name"></div>
                        <div class="col-md-5"><input type="text" name="venues[{{ $i }}][address]" value="{{ $v->address }}" class="form-control" placeholder="Address"></div>
                        <div class="col-md-1"><input type="number" name="venues[{{ $i }}][capacity]" value="{{ $v->capacity }}" class="form-control" placeholder="Cap"></div>
                        <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-remove">X</button></div>
                    </div>
                @endforeach
            </div>
            <button type="button" id="addVenue" class="btn btn-sm btn-outline-primary mb-3">+ Add venue</button>

            <hr>
            <h5>Eligibility</h5>
            <div id="eligibilitiesWrapper" class="mb-3">
                @foreach($event->eligibilities as $i => $e)
                    <div class="elig-row row g-2 mb-2">
                        <div class="col-md-4"><input type="text" name="eligibilities[{{ $i }}][type]" value="{{ $e->type }}" class="form-control"></div>
                        <div class="col-md-7"><input type="text" name="eligibilities[{{ $i }}][details]" value="{{ $e->details }}" class="form-control"></div>
                        <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-remove">X</button></div>
                    </div>
                @endforeach
            </div>
            <button type="button" id="addEligibility" class="btn btn-sm btn-outline-primary mb-3">+ Add eligibility</button>

            <hr>
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.events.show', $event) }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-gradient">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
// same dynamic field JS as create.blade.php
document.addEventListener('DOMContentLoaded', function(){
    document.body.addEventListener('click', e => {
        if(e.target.classList.contains('btn-remove')) e.target.closest('.rule-row, .judge-row, .venue-row, .elig-row').remove();
    });

    let judgeIndex = {{ $event->judges->count() }};
    let venueIndex = {{ $event->venues->count() }};
    let eligIndex = {{ $event->eligibilities->count() }};

    // Toggle Normal vs Starred Max Participants inputs based on selected sections
    const categorySelect = document.getElementById('categorySelect');
    const normalWrapper = document.getElementById('normalMaxParticipantsWrapper');
    const starredWrapper = document.getElementById('starredMaxParticipantsWrapper');

    function updateMaxParticipantsFields() {
        if (!categorySelect || !normalWrapper || !starredWrapper) return;
        const selectedOptions = Array.from(categorySelect.selectedOptions);
        if (selectedOptions.length === 0) {
            normalWrapper.classList.remove('d-none');
            starredWrapper.classList.add('d-none');
            return;
        }
        const hasStarred = selectedOptions.some(opt => opt.dataset.starred === '1');
        const hasNormal = selectedOptions.some(opt => opt.dataset.starred !== '1');

        normalWrapper.classList.toggle('d-none', hasStarred && !hasNormal);
        starredWrapper.classList.toggle('d-none', !hasStarred);
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', updateMaxParticipantsFields);
        updateMaxParticipantsFields();
    }

    const addRuleBtn = document.getElementById('addRule');
    if (addRuleBtn) {
        addRuleBtn.onclick = () => {
            document.getElementById('rulesWrapper').insertAdjacentHTML('beforeend',
                `<div class="input-group mb-2 rule-row">
                    <input type="text" name="rules[]" class="form-control" placeholder="Rule text">
                    <button type="button" class="btn btn-outline-danger btn-remove">Remove</button>
                </div>`
            );
        };
    }

    const addJudgeBtn = document.getElementById('addJudge');
    if (addJudgeBtn) {
        addJudgeBtn.onclick = () => {
            document.getElementById('judgesWrapper').insertAdjacentHTML('beforeend',
                `<div class="judge-row row g-2 mb-2">
                    <div class="col-md-4"><input type="text" name="judges[${judgeIndex}][name]" class="form-control" placeholder="Name"></div>
                    <div class="col-md-3"><input type="email" name="judges[${judgeIndex}][email]" class="form-control" placeholder="Email"></div>
                    <div class="col-md-4"><input type="text" name="judges[${judgeIndex}][organization]" class="form-control" placeholder="Organization"></div>
                    <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-remove">X</button></div>
                </div>`);
            judgeIndex++;
        };
    }

    const addVenueBtn = document.getElementById('addVenue');
    if (addVenueBtn) {
        addVenueBtn.onclick = () => {
            document.getElementById('venuesWrapper').insertAdjacentHTML('beforeend',
                `<div class="venue-row row g-2 mb-2">
                    <div class="col-md-5"><input type="text" name="venues[${venueIndex}][name]" class="form-control" placeholder="Venue name"></div>
                    <div class="col-md-5"><input type="text" name="venues[${venueIndex}][address]" class="form-control" placeholder="Address"></div>
                    <div class="col-md-1"><input type="number" name="venues[${venueIndex}][capacity]" class="form-control" placeholder="Cap"></div>
                    <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-remove">X</button></div>
                </div>`);
            venueIndex++;
        };
    }

    const addEligibilityBtn = document.getElementById('addEligibility');
    if (addEligibilityBtn) {
        addEligibilityBtn.onclick = () => {
            document.getElementById('eligibilitiesWrapper').insertAdjacentHTML('beforeend',
                `<div class="elig-row row g-2 mb-2">
                    <div class="col-md-4"><input type="text" name="eligibilities[${eligIndex}][type]" class="form-control" placeholder="Type"></div>
                    <div class="col-md-7"><input type="text" name="eligibilities[${eligIndex}][details]" class="form-control" placeholder="Details"></div>
                    <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-remove">X</button></div>
                </div>`);
            eligIndex++;
        };
    }
});
</script>
@endsection
