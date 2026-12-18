@extends('layouts.auth')

@section('title', 'Login - BlogFlow')

@section('content')
    <h4>Welcome Back</h4>
    <p class="subtitle">Log in to your account to continue</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" autocomplete="username" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="position-relative">
                <input type="password" name="password" id="login-password" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>
                <button type="button" class="btn position-absolute top-50 end-0 translate-middle-y me-2 p-0 border-0 bg-transparent toggle-password" style="color:var(--text-muted)"><i class="bi bi-eye"></i></button>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember" style="font-size:.85rem;color:var(--text-secondary)">Remember me</label>
            </div>
            <a href="{{ route('password.request') }}" style="font-size:.85rem;color:var(--accent);font-weight:500">Forgot password?</a>
        </div>
        <button type="submit" class="btn btn-accent w-100 py-2">Log In</button>
    </form>

    <p class="text-center mt-3 mb-0" style="font-size:.9rem;color:var(--text-secondary)">
        Don't have an account? <a href="{{ route('register') }}" style="font-weight:600">Sign up</a>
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
