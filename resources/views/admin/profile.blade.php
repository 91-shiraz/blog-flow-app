@extends('admin.layout.master')

@section('title', 'Profile Settings')

@section('content')
    <div class="profile-header-area">
        <div class="profile-cover"></div>
        <div class="profile-avatar-row">
            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="profile-avatar-lg" id="profile-avatar-display">
            <label class="profile-avatar-upload" title="Upload avatar">
                <i class="bi bi-camera"></i>
                <input type="file" id="avatar-file" name="avatar_file" form="profile-update-form" accept="image/*">
            </label>
            <div class="profile-name-area">
                <h5>{{ $user->name }}</h5>
                <span><span class="role-badge {{ $user->roleLabel() }}">{{ ucfirst($user->roleLabel()) }}</span> &middot; Member since {{ $user->created_at->format('F Y') }}</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="profile-section">
                <h6><i class="bi bi-person"></i> Personal Information</h6>
                <form id="profile-update-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-md-6 profile-field">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6 profile-field">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" readonly>
                        </div>
                        <div class="col-md-6 profile-field">
                            <label>Role</label>
                            <div><span class="role-badge {{ $user->roleLabel() }}">{{ ucfirst($user->roleLabel()) }}</span></div>
                        </div>
                        <div class="col-md-6 profile-field">
                            <label>Member Since</label>
                            <input class="form-control" value="{{ $user->created_at->format('F d, Y') }}" readonly>
                        </div>
                        <div class="col-12 profile-field">
                            <label>Avatar URL</label>
                            <input type="url" name="avatar" id="avatar-url" class="form-control" value="{{ old('avatar', $user->avatar) }}" placeholder="https://...">
                        </div>
                        <div class="col-12"><button type="submit" class="btn btn-accent">Save Changes</button></div>
                    </div>
                </form>
            </div>

            <div class="profile-section">
                <h6><i class="bi bi-shield-lock"></i> Change Password</h6>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf @method('PUT')
                    <div class="profile-field">
                        <label>Current Password</label>
                        <div class="password-toggle"><input type="password" name="current_password" class="form-control" placeholder="Enter current password" required><button type="button" class="btn toggle-password"><i class="bi bi-eye"></i></button></div>
                    </div>
                    <div class="profile-field">
                        <label>New Password</label>
                        <div class="password-toggle"><input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required minlength="8"><button type="button" class="btn toggle-password"><i class="bi bi-eye"></i></button></div>
                    </div>
                    <div class="profile-field">
                        <label>Confirm New Password</label>
                        <div class="password-toggle"><input type="password" name="password_confirmation" class="form-control" placeholder="Re-enter new password" required minlength="8"><button type="button" class="btn toggle-password"><i class="bi bi-eye"></i></button></div>
                    </div>
                    <button type="submit" class="btn btn-accent">Update Password</button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="profile-section">
                <h6><i class="bi bi-bar-chart"></i> Your Stats</h6>
                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between py-2 border-bottom"><span>Total Blogs</span><strong>{{ $stats['blogs'] }}</strong></li>
                    <li class="d-flex justify-content-between py-2 border-bottom"><span>Published</span><strong>{{ $stats['published'] }}</strong></li>
                    <li class="d-flex justify-content-between py-2"><span>Total Views</span><strong>{{ number_format($stats['views']) }}</strong></li>
                </ul>
            </div>

            <div class="profile-section">
                <h6><i class="bi bi-palette"></i> Appearance</h6>
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="fw-semibold">Dark Mode</div><small class="text-muted-custom">Switch between light and dark theme</small></div>
                    <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" data-theme-switch role="switch"></div>
                </div>
            </div>

            <div class="profile-section danger-zone">
                <h6><i class="bi bi-exclamation-triangle"></i> Danger Zone</h6>
                <p class="text-muted-custom" style="font-size:.88rem">Permanently delete your account and all associated data. This action cannot be undone.</p>
                <form method="POST" action="{{ route('profile.destroy') }}" data-confirm="Are you sure you want to delete your account?">
                    @csrf @method('DELETE')
                    <input type="password" name="password" class="form-control mb-3" placeholder="Confirm your password" required>
                    <button type="submit" class="btn btn-danger">Delete Account</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('additional_js')
    <script>
        document.getElementById('avatar-file')?.addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) { window.BlogFlowNotify?.('File too large. Max 2MB.', 'error'); return; }
            const reader = new FileReader();
            reader.onload = () => { document.getElementById('profile-avatar-display').src = reader.result; };
            reader.readAsDataURL(file);
        });

        document.getElementById('avatar-url')?.addEventListener('input', (event) => {
            if (event.target.value) document.getElementById('profile-avatar-display').src = event.target.value;
        });

        document.querySelectorAll('.toggle-password').forEach((button) => {
            button.addEventListener('click', () => {
                const input = button.parentElement.querySelector('input');
                const icon = button.querySelector('i');
                if (input.type === 'password') { input.type = 'text'; icon.className = 'bi bi-eye-slash'; }
                else { input.type = 'password'; icon.className = 'bi bi-eye'; }
            });
        });

        document.querySelector('[data-theme-switch]')?.addEventListener('change', (event) => {
            document.querySelectorAll('.theme-toggle').forEach((button) => button.click());
            event.target.checked = document.documentElement.getAttribute('data-theme') === 'dark';
        });
    </script>
@endsection
