<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="theme-color" content="#050b18" />
    <meta name="mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <meta name="apple-mobile-web-app-title" content="Zerkun" />
    <script>
        window.deferredPrompt = null;
        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            window.deferredPrompt = e;
            window.dispatchEvent(new CustomEvent('pwa-ready'));
        });
    </script>
    <link rel="manifest" href="{{ asset('manifest.json') }}" />
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=13" />
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon-192x192.png') }}?v=12" />
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('icons/icon-512x512.png') }}?v=12" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/favicon-32x32.png') }}?v=12" />
    <link rel="shortcut icon" href="{{ asset('icons/icon-192x192.png') }}?v=12" />
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192x192.png') }}?v=12" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/apple-touch-icon.png') }}?v=12" />
    <link rel="stylesheet" href="{{ asset('pwa.css') }}?v=13" />
    <script src="{{ asset('pwa.js') }}?v=13"></script>
    <title>{{ $title ?? 'Zerkun Account' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            color-scheme: dark;
            --auth-bg: #050b18;
            --auth-panel: #0b1930;
            --auth-raised: #102341;
            --auth-blue: #087bff;
            --auth-electric: #00a9ff;
            --auth-cyan: #00d9ff;
            --auth-text: #f5f9ff;
            --auth-muted: #8da6c5;
            --auth-border: rgba(40,145,255,.2);
        }
        * { box-sizing:border-box; }
        html,body { min-width:320px; min-height:100%; margin:0; }
        body {
            min-height:100vh;
            min-height:100dvh;
            overflow-x:hidden;
            background:
                radial-gradient(ellipse at 18% 0%,rgba(0,123,255,.17),transparent 42%),
                radial-gradient(ellipse at 100% 80%,rgba(0,217,255,.07),transparent 40%),
                var(--auth-bg);
            color:var(--auth-text);
            font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
        }
        .auth-shell { min-height:100vh; min-height:100dvh; display:grid; place-items:center; padding:32px 22px; }
        .auth-frame {
            display:grid;
            width:min(100%,960px);
            min-height:560px;
            grid-template-columns:minmax(0,1fr) minmax(0,1fr);
            overflow:hidden;
            border:1px solid rgba(40,145,255,.18);
            border-radius:28px;
            background:rgba(8,20,38,.68);
            box-shadow:0 30px 100px rgba(0,0,0,.42),0 0 70px rgba(0,123,255,.08),inset 0 1px rgba(255,255,255,.04);
            backdrop-filter:blur(18px);
            -webkit-backdrop-filter:blur(18px);
        }
        .auth-showcase {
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
                radial-gradient(ellipse at 50% 48%,rgba(0,132,255,.14),transparent 45%),
                linear-gradient(145deg,rgba(16,35,65,.82),rgba(5,11,24,.75));
        }
        .auth-showcase:before,.auth-showcase:after { position:absolute; z-index:-1; border-radius:50%; content:""; pointer-events:none; }
        .auth-showcase:before { top:15%; left:24%; width:260px; height:260px; background:rgba(0,169,255,.13); filter:blur(78px); }
        .auth-showcase:after { right:-120px; bottom:-150px; width:300px; height:300px; background:rgba(0,217,255,.08); filter:blur(80px); }
        .auth-brand { display:inline-flex; align-items:center; gap:11px; color:var(--auth-text); text-decoration:none; }
        .auth-brand-mark { display:grid; width:42px; height:42px; flex:0 0 auto; place-items:center; overflow:hidden; border:1px solid rgba(0,217,255,.38); border-radius:13px; background:linear-gradient(145deg,rgba(0,169,255,.23),rgba(8,39,78,.82)); box-shadow:0 0 23px rgba(0,169,255,.2),inset 0 1px rgba(255,255,255,.12); }
        .auth-brand-mark img { width:100%; height:100%; object-fit:cover; transform:scale(2); }
        .auth-brand-copy { line-height:1.15; }
        .auth-brand-name { display:block; font-size:17px; font-weight:850; letter-spacing:.02em; }
        .auth-brand-tagline { display:block; margin-top:4px; color:var(--auth-muted); font-size:8px; font-weight:700; letter-spacing:.13em; }
        .auth-art { position:relative; display:grid; min-height:300px; place-items:center; }
        .auth-orbit { position:absolute; width:235px; height:235px; border:1px solid rgba(0,217,255,.18); border-radius:50%; transform:rotateX(68deg); box-shadow:0 0 25px rgba(0,169,255,.08); }
        .auth-orbit-two { width:190px; height:190px; border-color:rgba(8,123,255,.24); transform:rotateX(68deg) rotate(34deg); }
        .auth-crystal-glow { position:absolute; width:145px; height:145px; border-radius:50%; background:rgba(0,169,255,.34); filter:blur(44px); animation:authGlow 3s ease-in-out infinite; }
        .auth-crystal { position:relative; width:104px; height:136px; clip-path:polygon(50% 0,100% 30%,79% 100%,21% 100%,0 30%); background:linear-gradient(145deg,#b3faff 0%,#16cfff 18%,#087bff 52%,#0b2450 100%); filter:drop-shadow(0 0 23px rgba(0,201,255,.8)); animation:authFloat 3.2s ease-in-out infinite; }
        .auth-crystal:before { position:absolute; inset:0; clip-path:polygon(50% 0,50% 100%,0 30%); background:linear-gradient(155deg,rgba(235,255,255,.94),rgba(0,217,255,.28) 60%,rgba(0,217,255,.05)); content:""; }
        .auth-crystal:after { position:absolute; inset:0; clip-path:polygon(50% 0,100% 30%,50% 47%); background:linear-gradient(120deg,rgba(255,255,255,.8),rgba(0,169,255,.2)); content:""; }
        .auth-art-copy { position:absolute; bottom:0; left:0; right:0; text-align:center; }
        .auth-art-copy strong { display:block; color:#e7f8ff; font-size:11px; font-weight:800; letter-spacing:.19em; }
        .auth-art-copy span { display:block; margin-top:6px; color:var(--auth-muted); font-size:11px; }
        .auth-showcase-foot { color:#718aa8; font-size:10px; }
        .auth-content { display:flex; min-width:0; flex-direction:column; justify-content:center; padding:clamp(28px,5vw,58px); }
        .auth-mobile-brand { display:none; }
        .auth-heading { margin:0 0 6px; color:var(--auth-text); font-size:clamp(26px,3vw,32px); font-weight:800; letter-spacing:-.04em; }
        .auth-subheading { margin:0 0 26px; color:var(--auth-muted); font-size:13px; line-height:1.6; }
        .auth-card { width:100%; }
        .auth-input {
            display:block;
            width:100%;
            min-height:48px;
            padding:11px 14px;
            border:1px solid rgba(104,151,202,.2);
            border-radius:12px;
            outline:none;
            background:rgba(5,11,24,.58);
            color:var(--auth-text);
            font-size:16px;
            transition:border-color .18s ease,box-shadow .18s ease,background .18s ease;
        }
        .auth-input::placeholder { color:#7188a5; }
        .auth-input:hover { border-color:rgba(40,145,255,.35); }
        .auth-input:focus { border-color:rgba(0,217,255,.65); background:rgba(5,15,32,.8); box-shadow:0 0 0 3px rgba(0,169,255,.12); }
        .auth-label { display:block; margin:0 0 7px; color:#b3c5da; font-size:11px; font-weight:750; letter-spacing:.07em; }
        .auth-field + .auth-field { margin-top:17px; }
        .auth-input-wrap { position:relative; }
        .auth-input-wrap .auth-input { padding-right:48px; }
        .auth-toggle {
            position:absolute; top:50%; right:7px; display:grid; width:34px; height:34px; transform:translateY(-50%); place-items:center;
            border:0; border-radius:9px; background:transparent; color:#8da6c5; cursor:pointer;
        }
        .auth-toggle:hover { background:rgba(0,169,255,.1); color:var(--auth-cyan); }
        .auth-toggle:focus-visible { outline:2px solid var(--auth-cyan); outline-offset:1px; }
        .auth-btn {
            display:flex; width:100%; min-height:49px; align-items:center; justify-content:center; gap:9px; margin-top:23px; padding:10px 16px;
            border:1px solid rgba(0,217,255,.4); border-radius:13px;
            background:linear-gradient(105deg,#087bff,#00a9ff 66%,#00d9ff);
            box-shadow:0 10px 28px rgba(0,132,255,.23),inset 0 1px rgba(255,255,255,.23);
            color:#fff; font-size:14px; font-weight:800; cursor:pointer;
            transition:transform .18s ease,filter .18s ease,box-shadow .18s ease;
        }
        .auth-btn:hover { transform:translateY(-1px); filter:brightness(1.08); box-shadow:0 13px 32px rgba(0,169,255,.3); }
        .auth-btn:active { transform:scale(.99); }
        .auth-btn:focus-visible,.auth-link:focus-visible,.auth-ghost:focus-visible { outline:2px solid var(--auth-cyan); outline-offset:3px; }
        .auth-ghost {
            display:flex; width:100%; min-height:46px; align-items:center; justify-content:center; gap:9px; margin-top:13px; padding:9px 14px;
            border:1px solid rgba(104,151,202,.2); border-radius:12px; background:rgba(16,35,65,.42);
            color:#d5e4f3; font-size:13px; font-weight:700; text-decoration:none; transition:background .18s ease,border-color .18s ease;
        }
        .auth-ghost:hover { border-color:var(--auth-border); background:rgba(16,35,65,.76); }
        .auth-divider { display:flex; align-items:center; gap:12px; margin:18px 0; color:#7188a5; font-size:9px; font-weight:750; letter-spacing:.15em; }
        .auth-divider:before,.auth-divider:after { height:1px; flex:1; background:rgba(104,151,202,.16); content:""; }
        .auth-error { margin-bottom:16px; padding:11px 13px; border:1px solid rgba(255,105,117,.3); border-radius:12px; background:rgba(126,31,48,.2); color:#ffc0c6; font-size:12px; line-height:1.6; }
        .auth-error div + div { margin-top:3px; }
        .auth-switch { margin-top:23px; color:#92a8c2; font-size:12px; text-align:center; }
        .auth-link { color:var(--auth-cyan); font-weight:750; text-decoration:none; }
        .auth-link:hover { color:#a0f4ff; text-decoration:underline; }
        .auth-back { display:inline-flex; align-items:center; gap:6px; margin-top:16px; color:#7188a5; font-size:10px; text-decoration:none; }
        .auth-back:hover { color:var(--auth-cyan); }
        @keyframes authFloat { 0%,100% { transform:translateY(0) rotate(-2deg); } 50% { transform:translateY(-8px) rotate(2deg); } }
        @keyframes authGlow { 50% { opacity:.62; transform:scale(1.12); } }
        @media (max-width:720px) {
            .auth-shell { padding:24px 16px; }
            .auth-frame { display:block; width:min(100%,460px); min-height:0; border-radius:22px; }
            .auth-showcase { display:none; }
            .auth-content { padding:28px clamp(20px,7vw,34px); }
            .auth-mobile-brand { display:flex; justify-content:center; margin-bottom:25px; }
            .auth-heading { font-size:27px; }
            .auth-subheading { margin-bottom:22px; }
        }
        @media (max-width:380px) {
            .auth-shell { padding:16px 12px; }
            .auth-content { padding:24px 18px; }
            .auth-mobile-brand { margin-bottom:22px; }
        }
        @media (prefers-reduced-motion:reduce) {
            *,*::before,*::after { scroll-behavior:auto !important; animation-duration:.01ms !important; animation-iteration-count:1 !important; transition-duration:.01ms !important; }
        }
    </style>
</head>
<body>
    <main class="auth-shell">
        <div class="auth-frame">
            <aside class="auth-showcase" aria-label="Zerkun">
                <a class="auth-brand" href="{{ url('/') }}">
                    <span class="auth-brand-mark" aria-hidden="true">
                        <img src="{{ asset('logo.png') }}" alt="" />
                    </span>
                    <span class="auth-brand-copy"><span class="auth-brand-name">Zerkun</span><span class="auth-brand-tagline">MINE MORE. EARN MORE.</span></span>
                </a>
                <div class="auth-art" aria-hidden="true">
                    <span class="auth-orbit"></span><span class="auth-orbit auth-orbit-two"></span>
                    <span class="auth-crystal-glow"></span><span class="auth-crystal"></span>
                    <div class="auth-art-copy"><strong>YOUR NEXT LEVEL STARTS HERE</strong><span>Mining, rewards and community — all in one place.</span></div>
                </div>
                <div class="auth-showcase-foot">A brighter way to build your mining journey.</div>
            </aside>
            <section class="auth-content">
                <div class="auth-mobile-brand">
                    <a class="auth-brand" href="{{ url('/') }}">
                        <span class="auth-brand-mark" aria-hidden="true">
                            <img src="{{ asset('logo.png') }}" alt="" />
                        </span>
                        <span class="auth-brand-copy"><span class="auth-brand-name">Zerkun</span><span class="auth-brand-tagline">MINE MORE. EARN MORE.</span></span>
                    </a>
                </div>
                @yield('auth-content')
                <a class="auth-back" href="{{ url('/') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to home</a>
            </section>
        </div>
    </main>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @stack('scripts')
</body>
</html>
