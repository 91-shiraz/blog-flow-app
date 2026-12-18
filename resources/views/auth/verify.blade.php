@extends('layouts.auth')

@section('title', 'Verify Email - BlogFlow')

@section('content')
    <h4>Verify Your Email</h4>
    <p class="subtitle">Thanks for signing up! Please verify your email address.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success" style="font-size:.85rem">A new verification link has been sent to your email address.</div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-accent w-100 py-2">Resend Verification Email</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-3">
        @csrf
        <button type="submit" class="social-btn">Log Out</button>
    </form>
@endsection
