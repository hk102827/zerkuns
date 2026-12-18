@php($title = 'Create account — Zerkun')
@extends('layouts.auth')

@section('auth-content')
    <h1 class="auth-heading">Sign Up</h1>
    <p class="auth-subheading">Get started your mining journey with Zerkun.</p>

    @if ($errors->any())
        <div class="auth-error" role="alert">
            @foreach ($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

   

    <form id="register-form" method="POST" action="{{ $registerUrl }}{{ !empty($refCode) ? '?ref=' . urlencode($refCode) : '' }}" class="auth-card">
        @csrf
        <div class="auth-field">
            <label class="auth-label" for="name">Your name</label>
            <input id="name" name="name" type="text" autocomplete="name"
                   class="auth-input" placeholder="Name" value="{{ old('name') }}" required />
        </div>
        <div class="auth-field">
            <label class="auth-label" for="email">Email address</label>
            <input id="email" name="email" type="email" inputmode="email" autocomplete="email"
                   class="auth-input" placeholder="Email" value="{{ old('email') }}" required />
        </div>
        <div class="auth-field">
            <label class="auth-label" for="password">Password</label>
            <div class="auth-input-wrap">
                <input id="password" name="password" type="password" maxlength="20" autocomplete="new-password"
                       class="auth-input" placeholder="Password" required />
                <button type="button" class="auth-toggle" onclick="togglePw('password', this)" aria-label="Show password" aria-pressed="false">
                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="auth-field">
            <label class="auth-label" for="password_confirmation">Confirm password</label>
            <div class="auth-input-wrap">
                <input id="password_confirmation" name="password_confirmation" type="password" maxlength="20" autocomplete="new-password"
                       class="auth-input" placeholder="Password" required />
                <button type="button" class="auth-toggle" onclick="togglePw('password_confirmation', this)" aria-label="Show password" aria-pressed="false">
                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="auth-field">
            <label class="auth-label" for="ref">
                Referral code <span class="font-normal text-white/45">(optional)</span>
            </label>
            @if(!empty($refCode))
                <input id="ref" name="ref" type="text" maxlength="20"
                       class="auth-input" value="{{ $refCode }}" readonly aria-readonly="true"
                       style="opacity:.72; cursor:not-allowed;" />
            @else
                <input id="ref" name="ref" type="text" maxlength="20" autocomplete="off"
                       class="auth-input" placeholder="Referral code"
                       value="{{ old('ref') }}" />
            @endif
            @error('ref')<div class="mt-1 text-[11px] text-red-300">{{ $message }}</div>@enderror
        </div>
        <div class="auth-field">
            <label class="flex items-start gap-2 text-xs leading-5 text-white/65" for="accept_legal">
                <input id="accept_legal" name="accept_legal" type="checkbox" value="1" required @checked(old('accept_legal')) class="mt-1 shrink-0 accent-cyan-400" />
                <span>I have read and agree to the <a href="{{ route('terms') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-cyan-300 underline">Terms &amp; Conditions</a> and acknowledge the <a href="{{ route('privacy') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-cyan-300 underline">Privacy Policy</a>.</span>
            </label>
            @error('accept_legal')<div class="mt-1 text-[11px] text-red-300">Please accept the Terms &amp; Conditions and Privacy Policy to create an account.</div>@enderror
        </div>
        <button id="register-submit" type="submit" class="auth-btn"><span>Sign Up</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
    </form>

    <p class="auth-switch">Already have an account? <a href="{{ url('/login') }}" class="auth-link">Sign in</a></p>

    <script>
        document.getElementById('register-form').addEventListener('submit', function () {
            var button = document.getElementById('register-submit');
            button.disabled = true;
            button.style.opacity = '.75';
            button.style.cursor = 'not-allowed';
            button.querySelector('span').textContent = 'Creating account...';
        });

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
