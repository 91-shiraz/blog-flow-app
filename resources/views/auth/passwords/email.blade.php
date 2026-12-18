@extends('layouts.auth')

@section('title', 'Forgot Password - BlogFlow')

@section('content')
    <h4>Forgot Password</h4>
    <p class="subtitle">Enter your email to receive a password reset link</p>

    @if (session('status'))
        <div class="alert alert-success" style="font-size:.85rem">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required autofocus>
        </div>
        <button type="submit" class="btn btn-accent w-100 py-2">Send Password Reset Link</button>
    </form>

    <p class="text-center mt-3 mb-0" style="font-size:.9rem;color:var(--text-secondary)">
        Remembered it? <a href="{{ route('login') }}" style="font-weight:600">Back to login</a>
    </p>
@endsection
