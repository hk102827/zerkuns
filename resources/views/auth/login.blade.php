@php($title = 'Sign in — Zerkun')
@extends('layouts.auth')

@section('auth-content')
    <h1 class="auth-heading">Welcome back</h1>
    <p class="auth-subheading">Sign in to your account and continue your mining journey with Zerkun.</p>

    @if (session('error'))
        <div class="auth-error" role="alert">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="auth-error" role="alert">
            @foreach ($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}" class="auth-card">
        @csrf
        <div class="auth-field">
            <label class="auth-label" for="email">Email address</label>
            <input id="email" name="email" type="email" inputmode="email" autocomplete="email"
                   class="auth-input" placeholder="Email" value="{{ old('email') }}" required />
        </div>
        <div class="auth-field">
            <label class="auth-label" for="password">Password</label>
            <div class="auth-input-wrap">
                <input id="password" name="password" type="password" autocomplete="current-password"
                       class="auth-input" placeholder="Password" required />
                <button type="button" class="auth-toggle" onclick="togglePw('password', this)" aria-label="Show password" aria-pressed="false">
                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="mt-3 text-right">
            <a href="{{ route('password.request') }}" class="auth-link text-xs">Forgot password?</a>
        </div>
        <button type="submit" class="auth-btn"><span>Sign in</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
    </form>

   

    <p class="auth-switch">New to Zerkun? <a href="{{ url('/register') }}" class="auth-link">Sign Up</a></p>

    <script>
        function togglePw(id, btn) {
            var input = document.getElementById(id);
            var visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            btn.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
            btn.setAttribute('aria-pressed', visible ? 'true' : 'false');
            btn.innerHTML = '<i class="fa-regular fa-eye' + (visible ? '-slash' : '') + '" aria-hidden="true"></i>';
        }
    </script>
@endsection
