@extends('layouts.dashboard-layout')

@section('title', 'Edit Institution')
@section('page-title', 'Edit Institution')

@section('content')
    <div class="container py-4">
        <div class="card p-4 shadow-sm">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Please correct the following errors:</strong>
                    </div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('admin.institutions.update', $institution) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Institution Name</label>
                        <input type="text" name="name" value="{{ old('name', $institution->name) }}" class="form-control"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $institution->email ?? $institution->user?->email) }}"
                            class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" class="form-control"
                            rows="3">{{ old('address', $institution->address) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Contact Number</label>
                        <input type="text" name="contact_number"
                            value="{{ old('contact_number', $institution->contact_number) }}" class="form-control">
                    </div>
                </div>


                <div class="mb-3">
                        <label class="form-label fw-semibold">Stream</label>
                        <select name="stream_id" class="form-control" required>
                            <option value="">-- Select Stream --</option>
                            @foreach($streams as $stream)
                                <option value="{{ $stream->id }}" {{ (old('stream_id', $institution->stream_id ?? '') == $stream->id) ? 'selected' : '' }}>{{ $stream->name }}</option>
                            @endforeach
                        </select>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">District</label>
                        <input type="text" name="district" class="form-control"
                            value="{{ old('district', $institution->district ?? '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Affiliation Number</label>
                        <input type="text" name="affiliation_number" class="form-control"
                            value="{{ old('affiliation_number', $institution->affiliation_number ?? '') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Postal Address</label>
                    <textarea name="postal_address" class="form-control"
                        rows="3">{{ old('postal_address', $institution->postal_address ?? '') }}</textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Principal Name</label>
                        <input type="text" name="principal_name" class="form-control"
                            value="{{ old('principal_name', $institution->principal_name ?? '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Principal Contact</label>
                        <input type="text" name="principal_contact" class="form-control"
                            value="{{ old('principal_contact', $institution->principal_contact ?? '') }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Vice Principal Name</label>
                        <input type="text" name="vice_principal_name" class="form-control"
                            value="{{ old('vice_principal_name', $institution->vice_principal_name ?? '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Vice Principal Contact</label>
                        <input type="text" name="vice_principal_contact" class="form-control"
                            value="{{ old('vice_principal_contact', $institution->vice_principal_contact ?? '') }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Office Incharge Name</label>
                        <input type="text" name="office_incharge_name" class="form-control"
                            value="{{ old('office_incharge_name', $institution->office_incharge_name ?? '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Office Incharge Contact</label>
                        <input type="text" name="office_incharge_contact" class="form-control"
                            value="{{ old('office_incharge_contact', $institution->office_incharge_contact ?? '') }}">
                    </div>
                </div>

                    {{-- Change Password Section --}}
                    <hr class="my-4">
                    <div class="mb-3">
                        <div class="d-flex align-items-center">
                            <h5 class="fw-bold mb-0 text-dark">
                                <i class="fas fa-key me-2 text-warning"></i>Change Password
                            </h5>
                            @if($institution->user)
                                <span class="badge bg-light text-secondary border ms-2">Account:
                                    {{ $institution->user->email }}</span>
                            @endif
                        </div>
                        <small class="text-muted">Leave both password fields blank if you do not want to change the college
                            password.</small>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">New Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Enter new password (min. 8 characters)" autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button"
                                    onclick="togglePasswordVisibility('password', 'toggleIcon1')">
                                    <i class="fas fa-eye" id="toggleIcon1"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirm Password</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" placeholder="Re-enter new password" autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button"
                                    onclick="togglePasswordVisibility('password_confirmation', 'toggleIcon2')">
                                    <i class="fas fa-eye" id="toggleIcon2"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between pt-2">
                        <a href="{{ route('admin.institutions.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back
                        </a>
                        <button type="submit" class="btn btn-warning text-white">
                            <i class="fas fa-save me-2"></i> Update
                        </button>
                    </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePasswordVisibility(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);
            if (field && icon) {
                if (field.type === 'password') {
                    field.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    field.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
        }
    </script>
@endpush