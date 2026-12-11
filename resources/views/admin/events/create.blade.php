@extends('layouts.dashboard-layout')

@section('title', 'Create Event')
@section('page-title', 'Create Event')

@section('content')
    <div class="container py-4">
        <div class="card p-4">
            <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="points_master_id" class="form-select">
                            <option value="">-- Select Category --</option>
                            @foreach($pointsCategories as $p)
                                <option value="{{ $p->id }}">{{ $p->point_category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sections</label>
                        <select name="category_ids[]" id="categorySelect" class="form-select" multiple>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" data-starred="{{ $c->is_starred ? '1' : '0' }}">
                                    {{ $c->name }}{{ $c->is_starred ? ' ★ (Starred)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Hold Ctrl (Windows) / Cmd (Mac) to select multiple</small>
                    </div>


                </div>

                <div class="mb-3">
                    <label class="form-label">Event Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description (optional)</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label">Date</label>
                                <input type="date" name="date" class="form-control">
                            </div>
                                <div class="col-md-3">
                                    <label class="form-label">Time</label>
                                    <input type="time" name="time" class="form-control">
                                </div>
                                <div class="col-md-3" id="normalMaxParticipantsWrapper">
                                    <label class="form-label">Max Participants (Normal Section) <small
                                            class="text-muted">(blank = unlimited)</small></label>
                                    <input type="number" name="max_participants" id="normalMaxParticipantsInput"
                                        class="form-control" min="1" value="{{ old('max_participants') }}">
                                </div>
                                <div class="col-md-3 d-none" id="starredMaxParticipantsWrapper">
                                    <label class="form-label">Max Participants (&#9733; Starred Section) <small
                                            class="text-muted">(blank = unlimited)</small></label>
                                    <input type="number" name="starred_max_participants" id="starredMaxParticipantsInput"
                                        class="form-control" min="1" value="{{ old('starred_max_participants') }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Duration (optional)</label>
                                <input type="text" name="duration" class="form-control" placeholder="e.g. 2 hours">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Poster (image)</label>
                                <input type="file" name="poster" class="form-control">
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="upcoming">Upcoming</option>
                                        <option value="completed">Completed</option>
                                        <option value="result_published">Result Published</option>
                                        <option value="ongoing">Ongoing</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Event Mode</label>
                                    <select name="event_mode" class="form-select">
                                        <option value="stage">Stage</option>
                                        <option value="non-stage">Non Stage</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Streams (optional)</label>
                                <select name="stream_ids[]" class="form-select" multiple size="4">
                                    @foreach($streams as $stream)
                                        <option value="{{ $stream->id }}" {{ (is_array(old('stream_ids')) && in_array($stream->id, old('stream_ids'))) ? 'selected' : '' }}>
                                            {{ $stream->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Hold Ctrl (Windows) / Cmd (Mac) to select multiple streams. Leave
                                    unselected for all streams.</small>
                            </div>

                            <hr>
                            <!-- Rules -->
                            <h5>Rules</h5>
                            <div id="rulesWrapper" class="mb-3">
                                <div class="input-group mb-2 rule-row">
                                    <input type="text" name="rules[]" class="form-control" placeholder="Rule text">
                                    <button type="button" class="btn btn-outline-danger btn-remove">Remove</button>
                                </div>
                            </div>
                            <button type="button" id="addRule" class="btn btn-sm btn-outline-primary mb-3">+ Add
                                rule</button>

                            <hr>

                            <!-- Judges -->
                            <h5>Judges</h5>
                            <div class="mb-3">
                                <select name="judge_ids[]" class="form-select" multiple size="5">
                                    @foreach($judges as $judge)
                                        <option value="{{ $judge->id }}">{{ $judge->name }} ({{ $judge->designation }})</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple
                                    judges.</small>
                            </div>

                            <hr>
                            <div class="mb-3">
                                <label class="form-label">Assign Coordinators</label>
                                <select name="coordinator_ids[]" class="form-select" multiple>
                                    @foreach($coordinators as $coord)
                                        <option value="{{ $coord->id }}">{{ $coord->name }} ({{ $coord->email }})</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                            </div>


                            <hr>
                            <!-- Venues -->
                            <h5>Venues</h5>
                            <div id="venuesWrapper" class="mb-3">
                                <div class="venue-row row g-2 mb-2">
                                    <div class="col-md-5"><input type="text" name="venues[0][name]" class="form-control"
                                            placeholder="Venue name"></div>
                                    <div class="col-md-5"><input type="text" name="venues[0][address]" class="form-control"
                                            placeholder="Address"></div>
                                    <div class="col-md-1"><input type="number" name="venues[0][capacity]"
                                            class="form-control" placeholder="Cap"></div>
                                    <div class="col-md-1"><button type="button"
                                            class="btn btn-outline-danger btn-remove">X</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="addVenue" class="btn btn-sm btn-outline-primary mb-3">+ Add
                                venue</button>

                            <hr>
                            <!-- Eligibilities -->
                            <h5>Eligibility</h5>
                            <div id="eligibilitiesWrapper" class="mb-3">
                                <div class="elig-row row g-2 mb-2">
                                    <div class="col-md-4"><input type="text" name="eligibilities[0][type]"
                                            class="form-control" placeholder="Type (e.g. Year)"></div>
                                    <div class="col-md-7"><input type="text" name="eligibilities[0][details]"
                                            class="form-control" placeholder="Details"></div>
                                    <div class="col-md-1"><button type="button"
                                            class="btn btn-outline-danger btn-remove">X</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="addEligibility" class="btn btn-sm btn-outline-primary mb-3">+ Add
                                eligibility</button>

                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" class="btn btn-gradient">Create Event</button>
                            </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // remove handlers (works for dynamically created nodes)
            document.body.addEventListener('click', function (e) {
                if (e.target && e.target.classList.contains('btn-remove')) {
                    e.target.closest('.rule-row, .judge-row, .venue-row, .elig-row').remove();
                }
            });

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

            // Rules
            const addRuleBtn = document.getElementById('addRule');
            if (addRuleBtn) {
                addRuleBtn.addEventListener('click', function () {
                    const wrapper = document.getElementById('rulesWrapper');
                    const div = document.createElement('div');
                    div.className = 'input-group mb-2 rule-row';
                    div.innerHTML = `<input type="text" name="rules[]" class="form-control" placeholder="Rule text"><button type="button" class="btn btn-outline-danger btn-remove">Remove</button>`;
                    wrapper.appendChild(div);
                });
            }

            // Judges
            let judgeIndex = 1;
            const addJudgeBtn = document.getElementById('addJudge');
            if (addJudgeBtn) {
                addJudgeBtn.addEventListener('click', function () {
                    const wrapper = document.getElementById('judgesWrapper');
                    const div = document.createElement('div');
                    div.className = 'judge-row row g-2 mb-2';
                    div.innerHTML = `
                        <div class="col-md-4"><input type="text" name="judges[${judgeIndex}][name]" class="form-control" placeholder="Name"></div>
                        <div class="col-md-3"><input type="email" name="judges[${judgeIndex}][email]" class="form-control" placeholder="Email"></div>
                        <div class="col-md-4"><input type="text" name="judges[${judgeIndex}][organization]" class="form-control" placeholder="Organization"></div>
                        <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-remove">X</button></div>
                    `;
                    wrapper.appendChild(div);
                    judgeIndex++;
                });
            }

            // Venues
            let venueIndex = 1;
            const addVenueBtn = document.getElementById('addVenue');
            if (addVenueBtn) {
                addVenueBtn.addEventListener('click', function () {
                    const wrapper = document.getElementById('venuesWrapper');
                    const div = document.createElement('div');
                    div.className = 'venue-row row g-2 mb-2';
                    div.innerHTML = `
                        <div class="col-md-5"><input type="text" name="venues[${venueIndex}][name]" class="form-control" placeholder="Venue name"></div>
                        <div class="col-md-5"><input type="text" name="venues[${venueIndex}][address]" class="form-control" placeholder="Address"></div>
                        <div class="col-md-1"><input type="number" name="venues[${venueIndex}][capacity]" class="form-control" placeholder="Cap"></div>
                        <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-remove">X</button></div>
                    `;
                    wrapper.appendChild(div);
                    venueIndex++;
                });
            }

            // Eligibilities
            let eligIndex = 1;
            const addEligibilityBtn = document.getElementById('addEligibility');
            if (addEligibilityBtn) {
                addEligibilityBtn.addEventListener('click', function () {
                    const wrapper = document.getElementById('eligibilitiesWrapper');
                    const div = document.createElement('div');
                    div.className = 'elig-row row g-2 mb-2';
                    div.innerHTML = `
                        <div class="col-md-4"><input type="text" name="eligibilities[${eligIndex}][type]" class="form-control" placeholder="Type"></div>
                        <div class="col-md-7"><input type="text" name="eligibilities[${eligIndex}][details]" class="form-control" placeholder="Details"></div>
                        <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-remove">X</button></div>
                    `;
                    wrapper.appendChild(div);
                    eligIndex++;
                });
            }

        });
    </script>
@endsection