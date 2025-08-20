@extends('layouts.template')

@section('pageTitle')
    Profile
@endsection

@section('rightTitle')
    Profile
@endsection

@section('headerBlock')
    <link rel="stylesheet" href="{{ URL::asset('css/profile.css') }}">
@endsection

@section('content')
    @if ($userProfile)
        <div class="profile-wrapper">
            <div class="profile-header-card">
                <div class="pfp-icon">
                    {{ strtoupper(substr($userProfile->username, 0, 1)) }}
                </div>
                <div class="user-info">
                    <p class="username">{{ ucwords($userProfile->username) }}</p>
                    <p class="email">{{ $userProfile->email ?? 'No Email' }}</p>
                </div>
            </div>

            <div class="profile-details-card">
                <p><strong>Gender:</strong> {{ ucwords($userProfile->gender ?? 'N/A') }}</p>
                <p><strong>Date of Birth:</strong>
                    {{ $userProfile->date_of_birth ? \Carbon\Carbon::parse($userProfile->date_of_birth)->format('F j, Y') : 'N/A' }}
                </p>
                <p><strong>User Type:</strong> {{ ucwords($userProfile->user_type ?? 'N/A') }}</p>
                <p><strong>Group:</strong> {{ ucwords($userProfile->group_name ?? 'N/A') }}</p>
                <p><strong>Address:</strong> {{ ucwords($userProfile->street ?? 'N/A') }}</p>
                <p>
                    <strong>Phone(s):</strong>
                    @if ($phones->count() > 0)
                        <span class="phone-list-inline">
                            @foreach ($phones as $phone)
                                <span class="phone-badge">{{ $phone }}</span>
                            @endforeach
                        </span>
                    @else
                        <span class="no-phone">No phone numbers found.</span>
                    @endif
                </p>

            </div>

            <div class="button-row">
                <button class="edit-profile-btn" type="button">
                    Edit Profile
                </button>
                <button class="reset-password-btn" type="button">
                    Reset Password
                </button>
            </div>
        </div>
    @else
        <p>User profile not found.</p>
    @endif

    <!-- Reset Password Modal -->
    <div id="resetPasswordModal" class="modal-overlay" style="display:none;">
        <div class="modal-content">
            <h3>Reset Password</h3>
            <form id="resetPasswordForm" method="POST" action="{{ route('profile.resetPassword') }}">
                @csrf
                <div class="password-row">
                    <label for="new_password">New Password</label>
                    <input id="new_password" name="new_password" type="password" required minlength="6" />
                </div>
                <div>
                    <label for="new_password_confirmation">Confirm New Password</label>
                    <input id="new_password_confirmation" name="new_password_confirmation" type="password" required
                        minlength="6" />
                </div>
                <div class="modal-buttons">
                    <button type="submit" class="btn-submit">Submit</button>
                    <button type="button" class="btn-cancel" id="cancelResetPassword">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div id="editProfileModal" class="modal-overlay" style="display:none;">
        <div class="modal-content">
            <h3>Edit Profile</h3>
            <form id="editProfileForm" method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" required
                        value="{{ old('username', $userProfile->username ?? '') }}" />
                </div>

                <div class="form-row">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" required
                        value="{{ old('email', $userProfile->email ?? '') }}" />
                </div>

                <div class="form-row">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="" disabled {{ empty($userProfile->gender) ? 'selected' : '' }}>Select Gender
                        </option>
                        <option value="male"
                            {{ old('gender', strtolower($userProfile->gender ?? '')) == 'male' ? 'selected' : '' }}>Male
                        </option>
                        <option value="female"
                            {{ old('gender', strtolower($userProfile->gender ?? '')) == 'female' ? 'selected' : '' }}>
                            Female</option>
                        <option value="other"
                            {{ old('gender', strtolower($userProfile->gender ?? '')) == 'other' ? 'selected' : '' }}>
                            Other</option>
                    </select>
                </div>

                <div class="form-row">
                    <label for="date_of_birth">Date of Birth</label>
                    <input id="date_of_birth" name="date_of_birth" type="date"
                        value="{{ old('date_of_birth', $userProfile->date_of_birth ? \Carbon\Carbon::parse($userProfile->date_of_birth)->format('Y-m-d') : '') }}" />
                </div>

                <div class="form-row">
                    <label for="address">Address</label>
                    <input id="address" name="address" type="text"
                        value="{{ old('address', $userProfile->street ?? '') }}" />
                </div>

                <div class="form-row">
                    <label for="phone">Phone</label>
                    <input id="phone" name="phone" type="text"
                        value="{{ old('phone', $phones->first() ?? '') }}" />
                    <small style="color:#666; font-size:0.85rem;">Editing one phone number only for now.</small>
                </div>

                <div class="modal-buttons">
                    <button type="submit" class="btn-submit">Save Changes</button>
                    <button type="button" class="btn-cancel" id="cancelEditProfile">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" id="flash-message">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error" id="flash-message">
            {{ session('error') }}
        </div>
    @endif

    <script>
        const resetBtn = document.querySelector('.reset-password-btn');
        const modal = document.getElementById('resetPasswordModal');
        const cancelBtn = document.getElementById('cancelResetPassword');

        resetBtn.addEventListener('click', () => {
            modal.style.display = 'flex';
        });

        cancelBtn.addEventListener('click', () => {
            modal.style.display = 'none';
        });

        // Optional: close modal on click outside content
        modal.addEventListener('click', e => {
            if (e.target === modal) modal.style.display = 'none';
        });

        const editBtn = document.querySelector('.edit-profile-btn');
        const editModal = document.getElementById('editProfileModal');
        const cancelEditBtn = document.getElementById('cancelEditProfile');

        editBtn.addEventListener('click', () => {
            editModal.style.display = 'flex';
        });

        cancelEditBtn.addEventListener('click', () => {
            editModal.style.display = 'none';
        });

        // Optional: close modal on click outside content
        editModal.addEventListener('click', e => {
            if (e.target === editModal) editModal.style.display = 'none';
        });

        const flashMessage = document.getElementById('flash-message');
        if (flashMessage) {
            setTimeout(() => {
                flashMessage.style.opacity = '0';
                setTimeout(() => {
                    flashMessage.remove();
                }, 500);
            }, 4000);
        }
    </script>

@endsection
