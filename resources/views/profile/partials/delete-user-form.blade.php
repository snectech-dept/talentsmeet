<section>
    <h4 class="mb-3 text-danger fw-bold">Delete Account</h4>
    <p class="text-muted mb-4">
        Once your account is deleted, all your data will be permanently removed.
        Please confirm your password to proceed.
    </p>

    <form method="POST" action="{{ route('profile.destroy') }}" 
          onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">
        @csrf
        @method('delete')

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password to confirm" required>
            @if ($errors->userDeletion->has('password'))
                <small class="text-danger">{{ $errors->userDeletion->first('password') }}</small>
            @endif
        </div>

        <button type="submit" class="btn btn-outline-danger px-4">
            <i class="fas fa-trash-alt me-1"></i> Delete Account
        </button>
    </form>
</section>
