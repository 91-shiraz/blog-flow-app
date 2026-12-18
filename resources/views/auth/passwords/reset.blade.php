@extends('layouts.auth')

@section('title', 'Reset Password - BlogFlow')

@section('content')
    <h4>Reset Password</h4>
    <p class="subtitle">Choose a new password for your account</p>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $email ?? '') }}" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required minlength="8">
        </div>
        <div class="mb-4">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Re-enter password" required minlength="8">
        </div>
        <button type="submit" class="btn btn-accent w-100 py-2">Reset Password</button>
    </form>
@endsection
