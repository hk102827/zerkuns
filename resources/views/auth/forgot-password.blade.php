@php($title = 'Forgot password — Zerkun')
@extends('layouts.auth')

@section('auth-content')
    <h1 class="auth-heading">Reset your password</h1>
    <p class="auth-subheading">Enter the email address on your account and we’ll send a password reset link if it’s registered.</p>

    @if (session('status'))
        <div class="auth-error" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="auth-error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="auth-card">
        @csrf
        <div class="auth-field">
            <label class="auth-label" for="email">Email address</label>
            <input id="email" name="email" type="email" inputmode="email" autocomplete="email"
                   class="auth-input" placeholder="Email" value="{{ old('email') }}" required />
        </div>
        <button type="submit" class="auth-btn"><span>Reset</span><i class="fa-solid fa-envelope" aria-hidden="true"></i></button>
    </form>

    <p class="auth-switch">Remembered your password? <a href="{{ route('login') }}" class="auth-link">Sign in</a></p>
@endsection
