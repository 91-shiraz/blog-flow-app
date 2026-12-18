@extends('layouts.auth')

@section('title', 'Sign Up - BlogFlow')

@section('content')
    <h4>Create Account</h4>
    <p class="subtitle">Start your blogging journey today</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="John Doe" value="{{ old('name') }}" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="position-relative">
                <input type="password" name="password" id="register-password" class="form-control" placeholder="Min. 8 characters" required minlength="8">
                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y me-2 p-0 border-0 bg-transparent toggle-password" style="color:var(--text-muted)"><i class="bi bi-eye"></i></button>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <div class="position-relative">
                <input type="password" name="password_confirmation" id="register-confirm" class="form-control" placeholder="Re-enter password" required minlength="8">
                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y me-2 p-0 border-0 bg-transparent toggle-password" style="color:var(--text-muted)"><i class="bi bi-eye"></i></button>
            </div>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="terms" required>
            <label class="form-check-label" for="terms" style="font-size:.85rem;color:var(--text-secondary)">I agree to the <a href="#" style="color:var(--accent)">Terms</a> and <a href="#" style="color:var(--accent)">Privacy Policy</a></label>
        </div>
        <button type="submit" class="btn btn-accent w-100 py-2">Create Account</button>
    </form>

    <p class="text-center mt-3 mb-0" style="font-size:.9rem;color:var(--text-secondary)">
        Already have an account? <a href="{{ route('login') }}" style="font-weight:600">Log in</a>
    </p>
@endsection

@section('additional_js')
    <script>
        document.querySelectorAll('.toggle-password').forEach((button) => {
            button.addEventListener('click', () => {
                const input = button.parentElement.querySelector('input');
                const icon = button.querySelector('i');
                if (input.type === 'password') { input.type = 'text'; icon.className = 'bi bi-eye-slash'; }
                else { input.type = 'password'; icon.className = 'bi bi-eye'; }
            });
        });

    </script>
@endsection
