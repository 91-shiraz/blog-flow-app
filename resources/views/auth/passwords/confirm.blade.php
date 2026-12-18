@extends('layouts.auth')

@section('title', 'Confirm Password - BlogFlow')

@section('content')
    <h4>Confirm Password</h4>
    <p class="subtitle">Please confirm your password before continuing</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required autofocus>
        </div>
        <button type="submit" class="btn btn-accent w-100 py-2">Confirm Password</button>
    </form>
@endsection
