<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="theme-color" content="#050b18" />
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=13" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/favicon-32x32.png') }}?v=12" />
    <title>Admin Sign In — Zerkun</title>
    <style>
        :root {
            color-scheme: dark;
            --bg: #050b18;
            --panel: #0b1930;
            --blue: #087bff;
            --cyan: #00d9ff;
            --text: #f5f9ff;
            --muted: #8da6c5;
            --border: rgba(40,145,255,.2);
        }
        * { box-sizing:border-box; }
        html,body { min-width:320px; min-height:100%; margin:0; }
        body {
            min-height:100vh;
            min-height:100dvh;
            overflow-x:hidden;
            background:
                radial-gradient(ellipse at 16% 0%,rgba(0,123,255,.17),transparent 42%),
                radial-gradient(ellipse at 100% 85%,rgba(0,217,255,.08),transparent 40%),
                var(--bg);
            color:var(--text);
            font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
        }
        .page { display:grid; min-height:100vh; min-height:100dvh; place-items:center; padding:32px 20px; }
        .frame {
            display:grid;
            width:min(100%,920px);
            min-height:540px;
            grid-template-columns:1fr 1fr;
            overflow:hidden;
            border:1px solid var(--border);
            border-radius:26px;
            background:rgba(8,20,38,.78);
            box-shadow:0 30px 100px rgba(0,0,0,.42),0 0 70px rgba(0,123,255,.08),inset 0 1px rgba(255,255,255,.04);
            backdrop-filter:blur(18px);
            -webkit-backdrop-filter:blur(18px);
        }
        .showcase {
            position:relative;
            isolation:isolate;
            display:flex;
            min-width:0;
            flex-direction:column;
            justify-content:space-between;
            overflow:hidden;
            padding:34px;
            border-right:1px solid rgba(40,145,255,.13);
            background:
                radial-gradient(ellipse at 50% 48%,rgba(0,132,255,.16),transparent 45%),
                linear-gradient(145deg,rgba(16,35,65,.82),rgba(5,11,24,.75));
        }
        .showcase:before,.showcase:after { position:absolute; z-index:-1; border-radius:50%; content:""; pointer-events:none; }
        .showcase:before { top:15%; left:24%; width:260px; height:260px; background:rgba(0,169,255,.13); filter:blur(78px); }
        .showcase:after { right:-120px; bottom:-150px; width:300px; height:300px; background:rgba(0,217,255,.08); filter:blur(80px); }
        .brand { display:inline-flex; align-items:center; gap:11px; color:var(--text); text-decoration:none; }
        .brand-mark {
            display:grid;
            width:42px;
            height:42px;
            flex:0 0 auto;
            place-items:center;
            overflow:hidden;
            border:1px solid rgba(0,217,255,.38);
            border-radius:13px;
            background:linear-gradient(145deg,rgba(0,169,255,.23),rgba(8,39,78,.82));
            box-shadow:0 0 23px rgba(0,169,255,.2),inset 0 1px rgba(255,255,255,.12);
        }
        .brand-mark img { width:100%; height:100%; object-fit:cover; transform:scale(2); }
        .brand-name { display:block; font-size:17px; font-weight:850; letter-spacing:.02em; line-height:1.15; }
        .brand-tagline { display:block; margin-top:4px; color:var(--muted); font-size:8px; font-weight:700; letter-spacing:.13em; }
        .art { position:relative; display:grid; min-height:300px; place-items:center; }
        .orbit { position:absolute; width:230px; height:230px; border:1px solid rgba(0,217,255,.18); border-radius:50%; transform:rotateX(68deg); box-shadow:0 0 25px rgba(0,169,255,.08); }
        .orbit-two { width:186px; height:186px; border-color:rgba(8,123,255,.24); transform:rotateX(68deg) rotate(34deg); }
        .crystal-glow { position:absolute; width:145px; height:145px; border-radius:50%; background:rgba(0,169,255,.34); filter:blur(44px); animation:glow 3s ease-in-out infinite; }
        .crystal { position:relative; width:98px; height:130px; clip-path:polygon(50% 0,100% 30%,79% 100%,21% 100%,0 30%); background:linear-gradient(145deg,#b3faff 0%,#16cfff 18%,#087bff 52%,#0b2450 100%); filter:drop-shadow(0 0 23px rgba(0,201,255,.8)); animation:float 3.2s ease-in-out infinite; }
        .crystal:before { position:absolute; inset:0; clip-path:polygon(50% 0,50% 100%,0 30%); background:linear-gradient(155deg,rgba(235,255,255,.94),rgba(0,217,255,.28) 60%,rgba(0,217,255,.05)); content:""; }
        .crystal:after { position:absolute; inset:0; clip-path:polygon(50% 0,100% 30%,50% 47%); background:linear-gradient(120deg,rgba(255,255,255,.8),rgba(0,169,255,.2)); content:""; }
        .art-copy { position:absolute; right:0; bottom:0; left:0; text-align:center; }
        .art-copy strong { display:block; color:#e7f8ff; font-size:11px; font-weight:800; letter-spacing:.19em; }
        .art-copy span { display:block; margin-top:6px; color:var(--muted); font-size:11px; }
        .showcase-foot { color:#718aa8; font-size:10px; }
        .content { display:flex; min-width:0; flex-direction:column; justify-content:center; padding:clamp(28px,5vw,58px); }
        .eyebrow { display:flex; align-items:center; gap:8px; margin-bottom:16px; color:#8da6c5; font-size:10px; font-weight:800; letter-spacing:.15em; text-transform:uppercase; }
        .eyebrow-mark { width:7px; height:7px; border-radius:50%; background:#00d9ff; box-shadow:0 0 12px rgba(0,217,255,.8); }
        h1 { margin:0 0 7px; font-size:clamp(27px,4vw,34px); font-weight:820; letter-spacing:-.045em; }
        .subtitle { margin:0 0 28px; color:var(--muted); font-size:13px; line-height:1.65; }
        .alert { margin:0 0 17px; padding:12px 13px; border:1px solid rgba(248,113,113,.26); border-radius:12px; background:rgba(239,68,68,.09); color:#fecaca; font-size:12px; line-height:1.55; }
        .alert div + div { margin-top:4px; }
        .field + .field { margin-top:17px; }
        label { display:block; margin:0 0 7px; color:#b3c5da; font-size:11px; font-weight:750; letter-spacing:.04em; }
        .input-wrap { position:relative; }
        input {
            display:block;
            width:100%;
            min-height:49px;
            padding:12px 14px;
            border:1px solid rgba(104,151,202,.2);
            border-radius:12px;
            outline:none;
            background:rgba(5,11,24,.58);
            color:var(--text);
            font:inherit;
            font-size:14px;
            transition:border-color .18s ease,box-shadow .18s ease,background .18s ease;
        }
        input::placeholder { color:#7188a5; }
        input:hover { border-color:rgba(40,145,255,.35); }
        input:focus { border-color:rgba(0,217,255,.65); background:rgba(5,15,32,.8); box-shadow:0 0 0 3px rgba(0,169,255,.12); }
        .password-input { padding-right:52px; }
        .toggle {
            position:absolute;
            top:50%;
            right:7px;
            display:grid;
            width:36px;
            height:36px;
            transform:translateY(-50%);
            place-items:center;
            border:0;
            border-radius:9px;
            background:transparent;
            color:#8da6c5;
            cursor:pointer;
        }
        .toggle:hover { background:rgba(0,169,255,.1); color:var(--cyan); }
        .toggle:focus-visible { outline:2px solid var(--cyan); outline-offset:1px; }
        .toggle svg { width:18px; height:18px; }
        .submit {
            display:flex;
            width:100%;
            min-height:50px;
            align-items:center;
            justify-content:center;
            gap:10px;
            margin-top:24px;
            padding:11px 16px;
            border:1px solid rgba(0,217,255,.4);
            border-radius:13px;
            background:linear-gradient(105deg,#087bff,#00a9ff 66%,#00d9ff);
            box-shadow:0 10px 28px rgba(0,132,255,.23),inset 0 1px rgba(255,255,255,.23);
            color:#fff;
            font:inherit;
            font-size:14px;
            font-weight:800;
            cursor:pointer;
            transition:transform .18s ease,filter .18s ease,box-shadow .18s ease;
        }
        .submit:hover { transform:translateY(-1px); filter:brightness(1.08); box-shadow:0 13px 32px rgba(0,169,255,.3); }
        .submit:active { transform:scale(.99); }
        .submit:focus-visible { outline:2px solid #fff; outline-offset:3px; }
        .submit svg { width:17px; height:17px; }
        .secure-note { display:flex; align-items:center; justify-content:center; gap:7px; margin:19px 0 0; color:#7188a5; font-size:10px; }
        .secure-note svg { width:14px; height:14px; color:#00d9ff; }
        .back-link { display:block; margin-top:24px; color:#91a9c5; font-size:11px; text-align:center; text-decoration:none; transition:color .18s ease; }
        .back-link:hover { color:#00d9ff; }
        @keyframes float { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-9px); } }
        @keyframes glow { 0%,100% { opacity:.7; transform:scale(.94); } 50% { opacity:1; transform:scale(1.08); } }
        @media (max-width:680px) {
            .page { padding:18px 14px; }
            .frame { width:min(100%,440px); min-height:0; grid-template-columns:1fr; border-radius:22px; }
            .showcase { min-height:116px; padding:19px 21px; border-right:0; border-bottom:1px solid rgba(40,145,255,.13); }
            .art,.showcase-foot { display:none; }
            .content { padding:30px 23px 26px; }
            .subtitle { margin-bottom:23px; }
        }
        @media (prefers-reduced-motion:reduce) {
            *,*:before,*:after { scroll-behavior:auto !important; animation-duration:.01ms !important; animation-iteration-count:1 !important; transition-duration:.01ms !important; }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="frame" aria-label="Zerkun administrator sign in">
            <div class="showcase">
                <a class="brand" href="{{ url('/') }}" aria-label="Zerkun home">
                    <span class="brand-mark" aria-hidden="true">
                        <img src="{{ asset('logo.png') }}" alt="" />
                    </span>
                    <span>
                        <span class="brand-name">Zerkun</span>
                        <span class="brand-tagline">MINE MORE. EARN MORE.</span>
                    </span>
                </a>

                <div class="art" aria-hidden="true">
                    <span class="orbit"></span>
                    <span class="orbit orbit-two"></span>
                    <span class="crystal-glow"></span>
                    <span class="crystal"></span>
                    <div class="art-copy">
                        <strong>ADMIN CONTROL CENTER</strong>
                        <span>Manage your Zerkun platform</span>
                    </div>
                </div>

                <div class="showcase-foot">Secure access for authorized administrators only.</div>
            </div>

            <div class="content">
                <div class="eyebrow"><span class="eyebrow-mark"></span>Administrator access</div>
                <h1>Welcome back</h1>
                <p class="subtitle">Sign in to manage your platform, users, and ZRK settings.</p>

                @if(session('error'))
                    <div class="alert" role="alert">{{ session('error') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert" role="alert">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.post') }}">
                    @csrf
                    <div class="field">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" inputmode="email" autocomplete="username"
                               value="{{ old('email') }}" placeholder="admin@example.com" required autofocus />
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <input id="password" class="password-input" name="password" type="password"
                                   autocomplete="current-password" placeholder="Enter your password" required />
                            <button class="toggle" type="button" id="togglePassword" aria-label="Show password" aria-pressed="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button class="submit" type="submit">
                        <span>Sign in to admin</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </button>
                </form>

                <p class="secure-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
                    </svg>
                    Your administrator session is protected
                </p>
                <a class="back-link" href="{{ url('/') }}">← Back to Zerkun</a>
            </div>
        </section>
    </main>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            var password = document.getElementById('password');
            var visible = password.type === 'password';
            password.type = visible ? 'text' : 'password';
            this.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
            this.setAttribute('aria-pressed', visible ? 'true' : 'false');
        });
    </script>
</body>
</html>
