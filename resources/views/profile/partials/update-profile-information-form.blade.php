<section>
    <h4 class="mb-3 text-primary fw-bold">Profile Information</h4>
    <p class="text-muted mb-4">
        Update your account’s profile information and email address.
    </p>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-gradient px-4">Save Changes</button>

        @if (session('status') === 'profile-updated')
            <span class="text-success ms-3">Profile updated successfully!</span>
        @endif
    </form>
</section>
