@php($title = 'Choose a new password — Zerkun')
@extends('layouts.auth')

@section('auth-content')
    <h1 class="auth-heading">Choose a new password</h1>
    <p class="auth-subheading">Set a new password for your Zerkun account.</p>

    @if ($errors->any())
        <div class="auth-error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="auth-card">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="auth-field">
            <label class="auth-label" for="email">Email address</label>
            <input id="email" name="email" type="email" autocomplete="email"
                   class="auth-input" value="{{ old('email', $email) }}" required />
        </div>
        <div class="auth-field">
            <label class="auth-label" for="password">New password</label>
            <input id="password" name="password" type="password" autocomplete="new-password"
                   class="auth-input" minlength="8" required />
        </div>
        <div class="auth-field">
            <label class="auth-label" for="password_confirmation">Confirm new password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                   class="auth-input" minlength="8" required />
        </div>
        <button type="submit" class="auth-btn"><span>Reset password</span><i class="fa-solid fa-key" aria-hidden="true"></i></button>
    </form>
@endsection
