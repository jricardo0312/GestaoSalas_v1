<div class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="modal-content">
        <h2 id="modal-title">{{ $isEditing ? 'Edit User' : ($isSignup ? 'Create Account' : 'Add New User') }}</h2>
        <form method="POST" action="{{ $isEditing ? route('users.update', $user->id) : route('users.store') }}">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="form-row">
                <div class="input-group">
                    <label for="fullName">Full Name *</label>
                    <input type="text" id="fullName" name="fullName"
                        value="{{ old('fullName', $user->fullName ?? '') }}" required>
                </div>
                <div class="input-group">
                    <label for="dob">Date of Birth (6 digits) *</label>
                    <input type="text" id="dob" name="dob" value="{{ old('dob', $user->dob ?? '') }}"
                        placeholder="DDMMYY" maxlength="6" required>
                </div>
            </div>

            <!-- Demais campos do formulário -->

            <div class="form-actions">
                <a href="{{ route('users.index') }}" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-save">{{ $isSignup ? 'Sign Up' : 'Save' }}</button>
            </div>
        </form>
    </div>
</div>
