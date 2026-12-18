<!doctype html>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>Zerkun — ZRK Mining, Tasks & Rewards</title>
    <meta name="description" content="Mine ZRK, complete reward tasks, track streaks and referrals, and explore lucky draws with the Zerkun platform." />
    <style>
        :root {
            --bg: #050b18; --purple: #102341;
            --gold: #00a9ff; --gold-2: #00d9ff;
            --text: #f5f9ff; --muted: #8da6c5;
            --card: rgba(11,25,48,.78); --border: rgba(40,145,255,.2);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0; color: var(--text);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(1000px 500px at 80% -10%, rgba(0,132,255,.22) 0%, transparent 60%),
                radial-gradient(800px 400px at 0% 30%, rgba(0,217,255,.06) 0%, transparent 60%),
                var(--bg);
            line-height: 1.5;
        }
        a { color: var(--gold); }
        .wrap { max-width: 1080px; margin: 0 auto; padding: 0 18px; }
        header {
            position: sticky; top: 0; z-index: 50;
            background: rgba(5,11,24,.86);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
        }
        .nav { display: flex; align-items: center; gap: 14px; min-width: 0; padding: 10px 0; }
        .brand { display: flex; align-items: center; gap: 10px; min-width: 0; text-decoration: none; color: var(--text); }
        .brand-icon { display: grid; width: 38px; height: 38px; place-items: center; border: 1px solid rgba(0,217,255,.35); border-radius: 10px; background: linear-gradient(145deg,rgba(0,169,255,.2),rgba(8,20,38,.9)); box-shadow: 0 0 18px rgba(0,169,255,.16); }
        .brand-icon svg { width: 26px; height: 26px; filter: drop-shadow(0 0 5px rgba(0,217,255,.55)); }
        .brand b { font-size: 18px; letter-spacing: .02em; }
        .brand b span { color: var(--gold); }
        .nav .spacer { flex: 1; }
        .nav-links { display: flex; gap: 6px; align-items: center; min-width: 0; }
        .nav-links a.hide-sm { color: var(--muted); text-decoration: none; font-size: 14px; padding: 8px 10px; border-radius: 8px; }
        .nav-links a.hide-sm:hover { color: var(--text); background: var(--card); }
        .btn-sm { text-decoration: none; font-size: 13.5px; font-weight: 700; padding: 8px 14px; border-radius: 10px; white-space: nowrap; }
        .btn-sm.ghost { color: var(--text); border: 1px solid var(--border); }
        .btn-sm.gold { background: linear-gradient(180deg, var(--gold-2), var(--gold)); color: #221602; }
        @media (max-width: 560px) { .hide-sm { display: none; } }
        .hero { padding: 56px 0 34px; text-align: center; }
        .hero-eyebrow { display:inline-flex; align-items:center; justify-content:center; max-width:100%; gap:7px; margin:0 auto 17px; padding:7px 12px; border:1px solid var(--border); border-radius:999px; background:rgba(16,35,65,.58); color:#a9d8f6; font-size:11px; font-weight:750; letter-spacing:.04em; }
        .hero-eyebrow i { color:var(--gold-2); font-size:10px; }
        .hero-icon {
            display: block; margin: 0 auto;
            width: 118px; height: 118px; border-radius: 28px;
            border: 1px solid rgba(0,217,255,.35);
            background: radial-gradient(circle at 50% 36%,rgba(0,169,255,.24),rgba(8,20,38,.92) 72%);
            box-shadow: 0 14px 60px rgba(0,169,255,.22),inset 0 1px rgba(255,255,255,.12);
            animation: float 3.2s ease-in-out infinite;
        }
        .hero-icon svg { width: 72px; height: 82px; margin-top: 17px; filter: drop-shadow(0 0 16px rgba(0,217,255,.65)); }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        .hero h1 { font-size: clamp(32px,6vw,48px); line-height:1.08; letter-spacing:-.045em; margin: 18px 0 10px; }
        .hero h1 span { color: var(--gold); }
        .hero p.sub { color: var(--muted); font-size: 16px; max-width: 560px; margin: 0 auto 24px; }
        .chips { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; margin-bottom: 26px; }
        .chip {
            background: var(--card); border: 1px solid var(--border);
            padding: 6px 12px; border-radius: 999px; font-size: 12px; color: var(--muted);
        }
        .cta-row { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .btn {
            display: inline-block; text-decoration: none; text-align: center;
            padding: 16px 30px; border-radius: 14px; font-size: 17px; font-weight: 800;
            min-width: min(100%,230px); max-width: 100%;
        }
        .btn-install { min-width: 280px; cursor: pointer; }
        .btn-gold {
            background: linear-gradient(135deg, var(--gold-2), var(--gold)); color: #04111f;
            box-shadow: 0 12px 34px rgba(0,169,255,.32);
        }
        .btn-gold:active { transform: scale(.98); }
        .btn-gold small { display: block; font-weight: 600; font-size: 12px; opacity: .8; margin-top: 3px; }
        .btn-ghost { color: var(--text); border: 1px solid var(--border); background: var(--card); font-weight: 700; font-size: 15px; }
        .phone-note { margin-top: 14px; color: var(--muted); font-size: 13px; }
        section { padding: 34px 0; }
        .sec-title { text-align: center; margin: 0 0 6px; font-size: 26px; }
        .sec-sub { text-align: center; color: var(--muted); margin: 0 auto 26px; max-width: 520px; font-size: 14.5px; }
        .grid { display: grid; gap: 14px; grid-template-columns: repeat(3, 1fr); }
        @media (max-width: 860px) { .grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 520px) { .grid { grid-template-columns: 1fr; } }
        .card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 16px; padding: 20px;
            transition: transform .15s ease, border-color .15s ease;
        }
        .card:hover { transform: translateY(-3px); border-color: rgba(0,217,255,.4); }
        .card .ico {
            width: 46px; height: 46px; border-radius: 12px;
            background: var(--purple); border: 1px solid rgba(0,169,255,.35);
            display: flex; align-items: center; justify-content: center;
            color:var(--gold-2); font-size: 18px; margin-bottom: 12px;
        }
        .card h3 { margin: 0 0 6px; font-size: 16.5px; }
        .card p { margin: 0; color: var(--muted); font-size: 13.5px; }

        .steps-box {
            max-width: 640px; margin: 0 auto;
            background: var(--card); border: 1px solid var(--border);
            border-radius: 18px; padding: 22px;
        }
        .step { display: flex; gap: 14px; margin: 14px 0; color: var(--muted); font-size: 14.5px; }
        .step b { color: var(--text); }
        .n {
            flex: 0 0 28px; height: 28px; border-radius: 999px;
            background: var(--purple); border: 1px solid var(--gold); color: var(--gold);
            font-weight: 700; font-size: 13px;
            display: flex; align-items: center; justify-content: center; margin-top: 1px;
        }

        .final {
            margin-top: 10px; padding: 40px 18px; text-align: center;
            background: linear-gradient(180deg, transparent, rgba(0,169,255,.08));
            border-top: 1px solid var(--border);
        }
        .final h2 { margin: 0 0 8px; font-size: 26px; }
        .final p { color: var(--muted); margin: 0 0 22px; }

        footer { border-top: 1px solid var(--border); padding: 20px 0 30px; text-align: center; color: var(--muted); font-size: 13px; }
        footer .share { word-break: break-all; color: var(--text); }
        @media (max-width:560px) {
            .wrap { padding-right:16px; padding-left:16px; }
            .nav { gap:8px; }
            .brand { gap:7px; }
            .brand-icon { width:34px; height:34px; }
            .brand b { font-size:16px; }
            .nav-links { gap:4px; }
            .btn-sm { padding:8px 9px; font-size:12px; }
            .hero { padding:38px 0 25px; }
            .hero-icon { width:96px; height:96px; border-radius:23px; }
            .hero-icon svg { width:60px; height:70px; margin-top:12px; }
            .hero p.sub { font-size:14px; }
            .cta-row { flex-direction:column; align-items:center; }
            .btn, .btn-install { width:100%; max-width:320px; min-width:0; padding:14px 18px; font-size:15px; }
            .sec-title { font-size:23px; }
            .steps-box { padding:16px; }
            .final { padding:34px 16px; }
        }
        @media (max-width:320px) {
            .wrap { padding-right:12px; padding-left:12px; }
            .nav { flex-wrap:wrap; gap:8px; }
            .nav .spacer { display:none; }
            .nav-links { width:100%; justify-content:flex-end; }
            .brand b { font-size:15px; }
            .btn-sm { padding:7px 10px; }
            .hero { padding-top:30px; }
            .hero h1 { font-size:clamp(28px,11vw,32px); }
            .hero-icon { width:84px; height:84px; border-radius:21px; }
            .hero-icon svg { width:52px; height:62px; margin-top:10px; }
            .chips { gap:6px; }
            .chip { padding:5px 9px; font-size:11px; }
            .steps-box { padding:14px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
    </style>
    <style>
        body {
            color: #f5f9ff;
            background:
                radial-gradient(820px 500px at 88% 8%, rgba(0,132,255,.2), transparent 68%),
                radial-gradient(700px 460px at 0% 40%, rgba(0,217,255,.08), transparent 70%),
                #050b18;
        }
        .site-container { width:min(1120px,calc(100% - 40px)); margin:0 auto; }
        .site-header { position:sticky; top:0; z-index:50; border-bottom:1px solid rgba(95,163,232,.15); background:rgba(5,11,24,.84); backdrop-filter:blur(16px); }
        .site-nav { display:flex; min-height:74px; align-items:center; gap:32px; }
        .site-brand { display:inline-flex; flex:0 0 auto; align-items:center; gap:10px; color:#f5f9ff; text-decoration:none; }
        .site-brand-mark { display:grid; width:38px; height:38px; place-items:center; overflow:hidden; border:1px solid rgba(0,217,255,.35); border-radius:12px; background:linear-gradient(145deg,rgba(0,169,255,.2),rgba(8,20,38,.9)); color:#67e7ff; box-shadow:0 0 24px rgba(0,169,255,.12); }
        .site-brand-mark img { width:100%; height:100%; object-fit:cover; transform:scale(2); }
        .site-brand-name { font-size:19px; font-weight:850; letter-spacing:-.04em; }
        .site-brand-name span { color:#00d9ff; }
        .site-nav-links { display:flex; align-items:center; gap:26px; margin-left:auto; }
        .site-nav-links a { color:#9bb2ce; font-size:13px; font-weight:650; text-decoration:none; transition:color .18s ease; }
        .site-nav-links a:hover { color:#fff; }
        .site-nav-actions { display:flex; align-items:center; gap:10px; }
        .site-login { padding:9px 13px; border-radius:10px; color:#c8d8eb; font-size:13px; font-weight:700; text-decoration:none; }
        .site-login:hover { background:rgba(255,255,255,.06); color:#fff; }
        .site-button { display:inline-flex; min-height:48px; align-items:center; justify-content:center; gap:9px; padding:0 19px; border:1px solid transparent; border-radius:12px; font:inherit; font-size:14px; font-weight:800; text-align:center; text-decoration:none; cursor:pointer; transition:transform .18s ease,border-color .18s ease,filter .18s ease,background .18s ease; }
        .site-button:hover { transform:translateY(-2px); }
        .site-button-primary { background:linear-gradient(120deg,#087bff,#00a9ff 66%,#00d9ff); color:#04111f; box-shadow:0 12px 30px rgba(0,132,255,.2); }
        .site-button-secondary { border-color:rgba(114,173,228,.23); background:rgba(11,25,48,.66); color:#e7f2ff; }
        .site-button-secondary:hover { border-color:rgba(0,217,255,.42); }
        .site-hero { padding:76px 0 64px; }
        .site-hero-grid { display:grid; grid-template-columns:minmax(0,1.08fr) minmax(340px,.92fr); align-items:center; gap:72px; }
        .site-eyebrow { display:inline-flex; align-items:center; gap:8px; padding:7px 11px; border:1px solid rgba(0,217,255,.2); border-radius:99px; background:rgba(0,169,255,.08); color:#9beaff; font-size:11px; font-weight:800; letter-spacing:.08em; text-transform:uppercase; }
        .site-eyebrow i { color:#00d9ff; }
        .site-hero h1 { max-width:650px; margin:21px 0 16px; color:#f6faff; font-size:clamp(43px,6.1vw,70px); font-weight:850; letter-spacing:-.065em; line-height:1.02; }
        .site-hero h1 span { color:#43d9ff; }
        .site-hero-copy { max-width:570px; margin:0; color:#a0b4cd; font-size:17px; line-height:1.75; }
        .site-hero-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:27px; }
        .site-hero-note { display:flex; flex-wrap:wrap; gap:16px; margin-top:24px; color:#8299b5; font-size:11px; }
        .site-hero-note span { display:inline-flex; align-items:center; gap:7px; }
        .site-hero-note i { color:#52dbff; }
        .site-preview-wrap { position:relative; isolation:isolate; }
        .site-preview-wrap::before { position:absolute; z-index:-1; inset:12% 8%; border-radius:50%; background:rgba(0,132,255,.24); content:""; filter:blur(70px); }
        .site-preview { position:relative; overflow:hidden; padding:22px; border:1px solid rgba(91,167,238,.23); border-radius:25px; background:linear-gradient(145deg,rgba(15,35,64,.96),rgba(6,15,30,.98)); box-shadow:0 26px 70px rgba(0,0,0,.32),inset 0 1px rgba(255,255,255,.06); }
        .site-preview::after { position:absolute; top:-130px; right:-100px; width:270px; height:270px; border-radius:50%; background:rgba(0,217,255,.1); content:""; filter:blur(40px); pointer-events:none; }
        .site-preview-top { position:relative; z-index:1; display:flex; align-items:center; justify-content:space-between; gap:12px; }
        .site-preview-brand { display:flex; align-items:center; gap:10px; }
        .site-preview-icon { display:grid; width:37px; height:37px; place-items:center; border:1px solid rgba(0,217,255,.22); border-radius:12px; background:rgba(0,169,255,.11); color:#65e8ff; }
        .site-preview-brand strong { display:block; font-size:13px; }
        .site-preview-brand small { display:block; margin-top:2px; color:#829ab7; font-size:10px; }
        .site-preview-label { padding:6px 9px; border:1px solid rgba(0,217,255,.18); border-radius:99px; color:#93eaff; font-size:9px; font-weight:800; letter-spacing:.08em; text-transform:uppercase; }
        .site-preview-main { display:grid; grid-template-columns:145px minmax(0,1fr); align-items:center; gap:19px; margin-top:24px; padding:18px; border:1px solid rgba(98,155,214,.13); border-radius:18px; background:rgba(3,12,25,.45); }
        .site-crystal-stage { position:relative; display:grid; width:132px; height:132px; place-items:center; border:1px solid rgba(0,217,255,.16); border-radius:50%; background:radial-gradient(circle,rgba(0,169,255,.15),rgba(3,12,25,.12) 68%); box-shadow:inset 0 0 30px rgba(0,169,255,.08),0 0 35px rgba(0,132,255,.08); }
        .site-crystal-stage::before,.site-crystal-stage::after { position:absolute; inset:10px; border:1px solid rgba(0,217,255,.1); border-radius:50%; content:""; }
        .site-crystal-stage::after { inset:23px; border-color:rgba(0,132,255,.2); }
        .site-crystal-stage svg { position:relative; z-index:1; width:66px; height:78px; filter:drop-shadow(0 0 17px rgba(0,217,255,.55)); }
        .site-preview-status { display:flex; align-items:center; gap:7px; margin-bottom:8px; color:#80e7c2; font-size:10px; font-weight:750; }
        .site-status-dot { width:7px; height:7px; border-radius:50%; background:#35dfa9; box-shadow:0 0 10px rgba(53,223,169,.7); }
        .site-preview-main h2 { margin:0; color:#f3f8ff; font-size:18px; letter-spacing:-.03em; }
        .site-preview-main p { margin:7px 0 0; color:#8da6c5; font-size:11px; line-height:1.6; }
        .site-preview-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:9px; margin-top:12px; }
        .site-preview-stat { min-width:0; padding:13px 11px; border:1px solid rgba(98,155,214,.13); border-radius:14px; background:rgba(3,12,25,.38); }
        .site-preview-stat i { color:#52dbff; font-size:12px; }
        .site-preview-stat strong { display:block; margin-top:8px; color:#eaf5ff; font-size:10px; line-height:1.35; }
        .site-preview-stat span { display:block; margin-top:3px; color:#829ab7; font-size:9px; }
        .site-trust-row { display:flex; flex-wrap:wrap; justify-content:center; gap:10px; padding:17px 0; border-top:1px solid rgba(95,163,232,.12); border-bottom:1px solid rgba(95,163,232,.12); }
        .site-trust-item { display:inline-flex; align-items:center; gap:8px; padding:7px 12px; border-radius:99px; color:#9bb2ce; font-size:11px; font-weight:650; }
        .site-trust-item i { color:#50dfff; }
        .site-section { padding:82px 0; }
        .site-section-heading { max-width:640px; margin:0 auto 34px; text-align:center; }
        .site-section-kicker { color:#4ddcff; font-size:10px; font-weight:850; letter-spacing:.15em; text-transform:uppercase; }
        .site-section-heading h2 { margin:10px 0 10px; color:#f5f9ff; font-size:clamp(27px,4vw,38px); font-weight:820; letter-spacing:-.045em; line-height:1.12; }
        .site-section-heading p { margin:0; color:#91a9c5; font-size:14px; line-height:1.7; }
        .site-feature-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; }
        .site-feature-card { min-width:0; padding:22px; border:1px solid rgba(83,151,220,.16); border-radius:18px; background:linear-gradient(145deg,rgba(13,31,57,.8),rgba(7,17,33,.88)); box-shadow:inset 0 1px rgba(255,255,255,.025); transition:transform .2s ease,border-color .2s ease,background .2s ease; }
        .site-feature-card:hover { transform:translateY(-4px); border-color:rgba(0,217,255,.35); background:linear-gradient(145deg,rgba(15,39,69,.92),rgba(7,17,33,.94)); }
        .site-feature-icon { display:grid; width:43px; height:43px; place-items:center; border:1px solid rgba(0,217,255,.19); border-radius:13px; background:rgba(0,169,255,.1); color:#5ce2ff; font-size:16px; }
        .site-feature-card h3 { margin:17px 0 7px; color:#eff7ff; font-size:15px; font-weight:800; }
        .site-feature-card p { margin:0; color:#8da6c5; font-size:12px; line-height:1.7; }
        .site-how { background:linear-gradient(180deg,rgba(7,17,33,.08),rgba(11,27,49,.55),rgba(7,17,33,.08)); }
        .site-section#features { padding-bottom:28px; }
        .site-section.site-download-section { padding-top:28px; }
        .site-steps { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:15px; }
        .site-step { position:relative; padding:23px; border:1px solid rgba(83,151,220,.16); border-radius:18px; background:rgba(7,17,33,.68); }
        .site-step-number { display:grid; width:34px; height:34px; place-items:center; border:1px solid rgba(0,217,255,.25); border-radius:11px; background:rgba(0,169,255,.1); color:#69e6ff; font-size:12px; font-weight:850; }
        .site-step h3 { margin:17px 0 7px; color:#eff7ff; font-size:15px; }
        .site-step p { margin:0; color:#8da6c5; font-size:12px; line-height:1.7; }
        .site-cta { position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between; gap:28px; padding:32px; border:1px solid rgba(0,217,255,.2); border-radius:22px; background:radial-gradient(ellipse at 100% 0,rgba(0,169,255,.18),transparent 56%),linear-gradient(120deg,rgba(12,31,57,.96),rgba(7,17,33,.94)); }
        .site-cta h2 { margin:0 0 8px; color:#f5f9ff; font-size:clamp(23px,3vw,31px); letter-spacing:-.04em; }
        .site-cta p { max-width:600px; margin:0; color:#9ab1cb; font-size:13px; line-height:1.7; }
        .site-cta-actions { display:flex; flex:0 0 auto; flex-wrap:wrap; gap:10px; }
        .site-footer { margin-top:80px; padding:25px 0 32px; border-top:1px solid rgba(95,163,232,.14); color:#8097b3; font-size:11px; }
        .site-footer-inner { display:flex; align-items:center; justify-content:space-between; gap:18px; }
        .site-footer-links { display:flex; flex-wrap:wrap; gap:16px; }
        .site-footer a { color:#a8bed6; text-decoration:none; }
        .site-footer a:hover { color:#52dbff; }
        .site-share { margin-top:5px; color:#7088a5; overflow-wrap:anywhere; }
        .desktop-download-btn { display: inline-flex; flex:0 0 auto; margin-left:auto; white-space:nowrap; }
        @media (min-width:721px) {
            .site-nav-links,
            .site-nav-actions,
            .site-hero-actions {
                display: none !important;
            }
            .desktop-download-btn {
                display: inline-flex !important;
            }
        }

        @media (max-width:940px) {
            .site-hero-grid { grid-template-columns:minmax(0,1fr) minmax(300px,.9fr); gap:34px; }
            .site-hero { padding:64px 0 54px; }
            .site-feature-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
        }
        @media (max-width:720px) {
            .site-nav { min-height:66px; gap:16px; }
            .site-nav-links { gap:16px; }
            .site-hero { padding:50px 0 44px; }
            .site-hero-grid { grid-template-columns:minmax(0,1fr); gap:34px; }
            .site-hero-copy-wrap { max-width:650px; margin:0 auto; text-align:center; }
            .site-hero-actions,.site-hero-note { justify-content:center; }
            .site-preview-wrap { width:min(100%,520px); margin:0 auto; }
            .site-section { padding:64px 0; }
            .site-steps { grid-template-columns:1fr; }
            .site-step { display:grid; grid-template-columns:38px minmax(0,1fr); column-gap:12px; }
            .site-step-number { grid-row:1 / span 2; }
            .site-step h3 { margin:1px 0 5px; }
            .site-step p { grid-column:2; }
            .site-cta { align-items:flex-start; flex-direction:column; padding:26px; }
            .site-cta-actions { width:100%; }
        }
        @media (max-width:540px) {
            .site-container { width:calc(100% - 32px); }
            .site-nav { min-height:62px; gap:8px; }
            .site-brand { gap:7px; }
            .site-brand-mark { width:34px; height:34px; border-radius:10px; }
            .site-brand-name { font-size:17px; }
            .site-nav-links { display:none; }
            .site-nav-actions { gap:4px; margin-left:auto; }
            .site-login { padding:8px 9px; font-size:12px; }
            .site-nav-actions .site-button { min-height:38px; padding:0 11px; border-radius:10px; font-size:12px; }
            .site-hero { padding:42px 0 38px; }
            .site-hero h1 { margin-top:17px; font-size:clamp(38px,11vw,54px); }
            .site-hero-copy { font-size:14px; line-height:1.7; }
            .site-hero-actions { flex-direction:column; align-items:stretch; }
            .site-hero-actions .site-button { width:100%; }
            .site-hero-note { gap:9px 14px; font-size:10px; }
            .site-preview { padding:15px; border-radius:20px; }
            .site-preview-main { grid-template-columns:86px minmax(0,1fr); gap:13px; margin-top:17px; padding:13px; }
            .site-crystal-stage { width:82px; height:82px; }
            .site-crystal-stage svg { width:42px; height:50px; }
            .site-preview-main h2 { font-size:15px; }
            .site-preview-main p { font-size:10px; }
            .site-preview-stats { gap:6px; }
            .site-preview-stat { padding:10px 8px; }
            .site-preview-stat strong { font-size:9px; }
            .site-preview-stat span { font-size:8px; }
            .site-trust-row { justify-content:flex-start; gap:4px; }
            .site-trust-item { padding:6px 8px; font-size:10px; }
            .site-section { padding:54px 0; }
            .site-section-heading { margin-bottom:24px; }
            .site-section-heading p { font-size:13px; }
            .site-feature-grid { grid-template-columns:1fr; gap:10px; }
            .site-feature-card { display:grid; grid-template-columns:42px minmax(0,1fr); column-gap:13px; padding:16px; }
            .site-feature-icon { grid-row:1 / span 2; width:40px; height:40px; }
            .site-feature-card h3 { margin:1px 0 4px; }
            .site-feature-card p { grid-column:2; }
            .site-step { padding:18px; }
            .site-cta { gap:20px; padding:22px; }
            .site-cta-actions { flex-direction:column; }
            .site-cta-actions .site-button { width:100%; }
            .site-footer { margin-top:54px; }
            .site-footer-inner { align-items:flex-start; flex-direction:column; }
        }
        @media (max-width:360px) {
            .site-container { width:calc(100% - 24px); }
            .site-hero-copy-wrap,.site-preview-wrap,.site-preview { min-width:0; }
            .site-preview-top { flex-wrap:wrap; }
            .site-preview-main { grid-template-columns:1fr; text-align:center; }
            .site-crystal-stage { margin:0 auto; }
            .site-preview-status { justify-content:center; }
            .site-preview-stats { grid-template-columns:1fr; }
            .site-preview-stat { display:flex; align-items:center; gap:8px; }
            .site-preview-stat strong { margin:0; }
            .site-preview-stat span { margin:0 0 0 auto; }
            .site-nav-actions .site-login { display:none; }
        }
        @media (prefers-reduced-motion:reduce) {
            .site-button:hover,.site-feature-card:hover { transform:none; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <nav class="site-nav site-container" aria-label="Main navigation">
        <a class="site-brand" href="{{ url('/') }}" aria-label="Zerkun home">
            <img src="{{ asset('logo.png') }}" alt="Zerkun Logo"
                style="width: 40px; height: 40px;">
            <span class="site-brand-name">Zerkun</span>
        </a>
            
            <button class="site-button site-button-primary desktop-download-btn" type="button" onclick="window.promptPwaInstall()">
                <i class="fa-solid fa-download" aria-hidden="true"></i> Download App
            </button>
        </nav>
    </header>

    <main>
       

        <section class="site-section" id="features" aria-labelledby="features-title">
            <div class="site-container">
                <div class="site-section-heading">
                    <div class="site-section-kicker">Explore the platform</div>
                    <h2 id="features-title">Zerkun.</h2>
                </div>
                <div class="site-feature-grid">
                    <article class="site-feature-card">
                        <div class="site-feature-icon"><i class="fa-solid fa-hammer" aria-hidden="true"></i></div>
                        <h3>Mining</h3>
                        <p>Start a mining cycle and follow your ZRK progress from your dashboard.</p>
                    </article>
                    <article class="site-feature-card">
                        <div class="site-feature-icon"><i class="fa-solid fa-list-check" aria-hidden="true"></i></div>
                        <h3>Tasks</h3>
                        <p>Complete available tasks and earn rewards for your activity.</p>
                    </article>
                    <article class="site-feature-card">
                        <div class="site-feature-icon"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></div>
                        <h3>Streaks</h3>
                        <p>Stay consistent with streak activities and eligible bonus rewards.</p>
                    </article>
                    <article class="site-feature-card">
                        <div class="site-feature-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></div>
                        <h3>Team</h3>
                        <p>Invite friends and keep track of your growing community.</p>
                    </article>
                    <article class="site-feature-card">
                        <div class="site-feature-icon"><i class="fa-solid fa-bolt" aria-hidden="true"></i></div>
                        <h3>Bonus rewards</h3>
                        <p>Explore extra rewards available through platform activities.</p>
                    </article>
                    <article class="site-feature-card">
                        <div class="site-feature-icon"><i class="fa-solid fa-ticket" aria-hidden="true"></i></div>
                        <h3>Lucky draws</h3>
                        <p>Join lucky draws and unlock reward prizes through monthly activities.</p>
                    </article>
                </div>
            </div>
        </section>

       


        <section class="site-section site-download-section" aria-labelledby="download-title">
            <div class="site-container">
                <div class="site-cta">
                    <div>
                        <h2 id="download-title">Get the Zerkun app</h2>
                        <p>Download the app to access mining, tasks, streaks and rewards on the go.</p>
                    </div>
                    <div class="site-cta-actions">
                        <button class="site-button site-button-primary" type="button" onclick="window.promptPwaInstall()">
                            <i class="fa-solid fa-download" aria-hidden="true"></i> Download App
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>

   

    <script>
        document.getElementById('yr').textContent = new Date().getFullYear();
        document.getElementById('shareUrl').textContent = location.href;
    </script>
</body>
</html>
