@php
    $title = 'Zerkun Dashboard';
    $activeNav = 'dashboard';
@endphp
@extends('layouts.user-shell')

@section('topbar')
    <div class="dash-heading">
        <div class="dash-heading-main">

            <div class="dash-heading-user-row">
                <h1 class="dash-heading-title">
                    <a class="dash-profile-link" href="{{ route('user.exchanger-profile') }}" aria-label="Open profile for {{ $user->name }}" title="Profile">
                        <span class="dash-profile-icon"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
                        <span class="dash-profile-name">{{ $user->name }}</span>
                    </a>
                </h1>
                <form method="POST" action="{{ route('logout') }}" class="dash-logout-form">
                    @csrf
                    <button type="submit" class="dash-logout-btn" aria-label="Log out of your account">
                        <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i><span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection


@section('content')
<style>
    .dashboard { --blue: #087bff; --electric: #00a9ff; --cyan: #00d9ff; --muted: #8da6c5; }
    .dash-heading { display:flex; width:100%; max-width:860px; margin:0 auto; }
    .dash-heading-main { min-width:0; flex:1; }
    .dash-heading-user-row { display:flex; align-items:center; justify-content:space-between; gap:10px; }
    .dash-eyebrow { margin:0 0 3px; color:var(--mm-cyan); font-size:9px; font-weight:800; letter-spacing:.16em; }
    .dash-heading-title { min-width:0; margin:0; font-size:clamp(17px,4vw,22px); font-weight:750; letter-spacing:-.03em; line-height:1.25; }
    .dash-profile-link { display:inline-flex; max-width:100%; min-height:40px; align-items:center; gap:10px; padding:2px 3px 2px 0; border:1px solid transparent; border-radius:999px; color:#f5f9ff; text-decoration:none; }
    .dash-profile-name { min-width:0; overflow-wrap:anywhere; }
    .dash-profile-icon { display:grid; width:36px; height:36px; flex:0 0 auto; place-items:center; border:1px solid rgba(0,169,255,.32); border-radius:50%; background:linear-gradient(145deg,rgba(0,169,255,.3),rgba(8,20,38,.9)); color:#dff8ff; font-size:13px; box-shadow:0 0 18px rgba(0,169,255,.12); }
    .dash-profile-link:hover { color:#fff; }
    .dash-profile-link:hover .dash-profile-icon { border-color:rgba(0,217,255,.55); }
    .dash-profile-link:focus-visible { outline:2px solid var(--mm-cyan); outline-offset:3px; }
    .dash-logout-form { flex:0 0 auto; margin:0; }
    .dash-logout-btn { display:inline-flex; min-height:38px; align-items:center; justify-content:center; gap:7px; padding:8px 11px; border:1px solid rgba(255,110,110,.22); border-radius:11px; background:rgba(255,90,90,.08); color:#ffb8b8; font-size:10px; font-weight:800; cursor:pointer; transition:background .15s ease,border-color .15s ease; }
    .dash-logout-btn:hover { border-color:rgba(255,110,110,.4); background:rgba(255,90,90,.14); }
    .dash-logout-btn:focus-visible { outline:2px solid #ff8e8e; outline-offset:3px; }
    .dashboard { width:100%; max-width:860px; margin:0 auto; padding:2px 0 14px; }
    .dash-hero { position:relative; isolation:isolate; overflow:hidden; padding:22px 18px 20px; border:1px solid rgba(40,145,255,.2); border-radius:24px; background:radial-gradient(ellipse at 50% 32%,rgba(0,132,255,.15),transparent 42%),linear-gradient(145deg,rgba(11,25,48,.94),rgba(5,11,24,.98)); box-shadow:0 18px 56px rgba(0,0,0,.24),inset 0 1px rgba(255,255,255,.035); text-align:center; }
    .dash-hero:before,.dash-hero:after { position:absolute; z-index:-1; border-radius:50%; content:""; pointer-events:none; }
    .dash-hero:before { top:-100px; left:50%; width:270px; height:270px; transform:translateX(-50%); background:rgba(0,169,255,.12); filter:blur(75px); }
    .dash-hero:after { right:-80px; bottom:-130px; width:220px; height:220px; background:rgba(0,217,255,.07); filter:blur(70px); }
    .dash-balance-label { color:#9bb2ce; font-size:11px; font-weight:650; letter-spacing:.12em; text-transform:uppercase; }
    .dash-balance-line { display:flex; align-items:baseline; justify-content:center; gap:9px; margin-top:5px; }
    .dash-balance { color:#f5f9ff; font-size:clamp(31px,8vw,42px); font-weight:800; line-height:1.05; letter-spacing:-.045em; overflow-wrap:anywhere; text-shadow:0 0 30px rgba(0,169,255,.18); }
    .dash-balance-unit { color:var(--mm-cyan); font-size:12px; font-weight:750; letter-spacing:.1em; }
    .dash-balance-note { margin:7px 0 0; color:#7f9ab9; font-size:10px; }

    .dash-avatar-wrap { display:flex; justify-content:center; margin:17px auto 0; }
    .dash-miner { position:relative; display:grid; width:min(262px,72vw); height:min(262px,72vw); place-items:center; }
    .miner-core { --progress:0deg; position:relative; display:grid; width:88%; height:88%; place-items:center; border-radius:50%; background:conic-gradient(var(--mm-cyan) var(--progress),rgba(55,105,159,.16) var(--progress)); box-shadow:0 0 35px rgba(0,169,255,.13); transition:filter .25s ease; }
    .miner-core:after { position:absolute; inset:7px; border:1px solid rgba(61,155,255,.2); border-radius:50%; background:radial-gradient(circle at 50% 36%,rgba(11,49,89,.94),rgba(5,13,28,.98) 66%); box-shadow:inset 0 0 32px rgba(0,108,255,.13); content:""; }
    .crystal-stage { position:absolute; inset:20px; display:grid; place-items:center; }
    .miner-logo { position:relative; z-index:3; width:74%; height:74%; object-fit:contain; filter:drop-shadow(0 0 14px rgba(0,201,255,.42)); animation:crystalFloat 3.1s ease-in-out infinite; }
    .energy-ring { position:absolute; width:88%; height:88%; border:1px solid rgba(0,217,255,.2); border-radius:50%; transform:rotateX(68deg); box-shadow:0 0 14px rgba(0,169,255,.12); }
    .energy-ring.ring-two { width:72%; height:72%; border-color:rgba(38,128,255,.28); transform:rotateX(68deg) rotate(34deg); }
    .crystal-light { position:absolute; width:118px; height:118px; border-radius:50%; background:rgba(0,169,255,.3); filter:blur(35px); animation:crystalGlow 3.2s ease-in-out infinite; }
  .crystal-svg {
    display:none;
    position: relative;
    z-index: 2;
    width: 100px;
    height: 120px;
    overflow: visible;
    filter: drop-shadow(0 0 12px rgba(0,201,255,.65));
    animation: crystalFloat 3.1s ease-in-out infinite;
}

.crystal-light {
    position: absolute;
    width: 118px;
    height: 118px;
    border-radius: 50%;
    background: rgba(0,169,255,.3);
    filter: blur(35px);
    animation: crystalGlow 3.2s ease-in-out infinite;
}

@keyframes crystalGlow {
    50% {
        opacity: .62;
        transform: scale(1.14);
    }
}

@keyframes crystalFloat {
    0%, 100% {
        transform: translateY(0) rotate(-2deg);
    }
    50% {
        transform: translateY(-7px) rotate(2deg);
    }
}

@media (prefers-reduced-motion: reduce) {
    .crystal-svg,
    .crystal-light,
    .miner-logo {
        animation: none;
    }
}
    .miner-core-content { position:absolute; z-index:2; bottom:19px; text-align:center; }
    .miner-core-title { display:block; color:#cdeeff; font-size:9px; font-weight:850; letter-spacing:.2em; }
    .miner-core-state { display:flex; align-items:center; justify-content:center; gap:6px; margin-top:5px; color:#8da6c5; font-size:8px; font-weight:800; letter-spacing:.12em; }
    .miner-status-dot { width:6px; height:6px; border-radius:50%; background:#38bfff; box-shadow:0 0 8px #00a9ff; }
    .dash-miner.is-active .miner-status-dot { background:#20e6a0; box-shadow:0 0 9px #20e6a0; animation:minerPulse 1.3s ease-in-out infinite; }
    .dash-miner.is-active .miner-core { filter:brightness(1.13); }
    @keyframes crystalGlow { 50% { opacity:.62; transform:scale(1.14); } }
    @keyframes crystalFloat { 0%,100% { transform:translateY(0) rotate(-2deg); } 50% { transform:translateY(-7px) rotate(2deg); } }
    @keyframes minerPulse { 50% { opacity:.42; transform:scale(.75); } }

    .dash-timer { margin-top:8px; color:#dffaff; font-size:22px; font-weight:800; font-variant-numeric:tabular-nums; letter-spacing:.05em; text-shadow:0 0 18px rgba(0,169,255,.3); }
    .dash-hint { max-width:430px; margin:5px auto 0; color:var(--muted); font-size:11px; line-height:1.55; }
    .dash-boost-wrap { display:flex; justify-content:center; margin-top:13px; }
    .dash-boost-btn { display:inline-flex; min-width:min(100%,240px); min-height:48px; align-items:center; justify-content:center; gap:8px; padding:0 24px; border:1px solid rgba(0,169,255,.42) !important; border-radius:999px !important; background:linear-gradient(100deg,#087bff,#00a9ff 66%,#00d9ff) !important; box-shadow:0 9px 28px rgba(0,132,255,.23),inset 0 1px rgba(255,255,255,.22); color:#fff !important; font-size:14px; font-weight:800; cursor:pointer; transition:transform .2s ease,filter .2s ease,box-shadow .2s ease; }
    .dash-boost-btn:hover:not(:disabled) { transform:translateY(-2px); filter:brightness(1.08); box-shadow:0 12px 32px rgba(0,169,255,.32); }
    .dash-boost-btn.is-active { cursor:default; opacity:.78; }
    .dash-boost-btn:focus-visible { outline:2px solid var(--mm-cyan); outline-offset:4px; }
    .dash-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px; margin:14px 0; }
    .dash-stats--summary { grid-template-columns:repeat(2,minmax(0,1fr)); align-items:start; }
    .dash-stat-stack { display:grid; min-width:0; gap:9px; }
    .dash-stat { min-width:0; padding:13px 10px; border:1px solid var(--mm-border); border-radius:16px; background:linear-gradient(145deg,rgba(16,35,65,.82),rgba(8,20,38,.78)); box-shadow:inset 0 1px rgba(255,255,255,.025); transition:transform .2s ease,border-color .2s ease; }
    .dash-stat:hover { transform:translateY(-2px); border-color:rgba(0,217,255,.36); }
    .dash-stat-head { display:flex; align-items:center; gap:7px; color:var(--muted); font-size:9px; font-weight:750; letter-spacing:.07em; text-transform:uppercase; }
    .dash-stat-icon { display:grid; width:25px; height:25px; flex:0 0 auto; place-items:center; border-radius:8px; background:rgba(0,169,255,.12); color:var(--mm-cyan); font-size:11px; }
    .dash-stat .val { margin-top:9px; color:#f5f9ff; font-size:clamp(16px,4vw,22px); font-weight:800; overflow-wrap:anywhere; }
    .dash-premium-rewards { display:grid; gap:4px; margin-top:9px; padding-top:8px; border-top:1px solid rgba(40,145,255,.12); text-align:left; }
    .dash-premium-reward { display:flex; align-items:center; justify-content:space-between; gap:6px; color:#8da6c5; font-size:9px; line-height:1.35; }
    .dash-premium-reward strong { color:#b9d8f5; font-size:9px; font-weight:800; white-space:nowrap; }
    .dash-stat-unit { color:var(--mm-cyan); font-size:.72em; font-weight:750; }
    .dash-stat .sub { margin-top:3px; color:#7892b1; font-size:9px; }

    .auto-card { display:flex; align-items:center; gap:11px; margin:14px 0; padding:12px 14px; border:1px solid rgba(32,230,160,.2); border-radius:16px; background:linear-gradient(120deg,rgba(32,230,160,.08),rgba(11,25,48,.55)); }
    .auto-ico { display:grid; width:38px; height:38px; flex:0 0 auto; place-items:center; border-radius:12px; background:rgba(32,230,160,.1); color:var(--mm-green); }
    .auto-info { flex:1; min-width:0; }
    .auto-info strong { display:block; color:#e7fff5; font-size:12px; }
    .auto-info div { margin-top:2px; color:var(--muted); font-size:10px; }
    .auto-rate { color:var(--mm-green); font-size:12px; font-weight:800; white-space:nowrap; }
    .dash-shortcuts { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:9px; margin:14px 0 16px; }
    .dash-shortcuts--streak,
    .dash-shortcuts--premium { grid-template-columns:repeat(2,minmax(0,1fr)); }
    .dash-shortcut { display:flex; min-width:0; min-height:72px; align-items:center; gap:10px; padding:11px; border:1px solid rgba(40,145,255,.18); border-radius:16px; background:linear-gradient(145deg,rgba(16,35,65,.8),rgba(8,20,38,.88)); color:#eff8ff; text-decoration:none; box-shadow:inset 0 1px rgba(255,255,255,.025); transition:transform .18s ease,border-color .18s ease,background .18s ease; }
    .dash-shortcut:hover { transform:translateY(-2px); border-color:rgba(0,217,255,.4); background:linear-gradient(145deg,rgba(16,49,82,.88),rgba(8,20,38,.94)); }
    .dash-shortcut:focus-visible { outline:2px solid var(--mm-cyan); outline-offset:3px; }
    .dash-shortcut-icon { display:grid; width:38px; height:38px; flex:0 0 auto; place-items:center; border:1px solid rgba(0,217,255,.18); border-radius:12px; background:rgba(0,169,255,.1); color:var(--mm-cyan); font-size:15px; }
    .dash-shortcut-copy { min-width:0; flex:1; }
    .dash-shortcut-title { display:block; color:#f5f9ff; font-size:11px; font-weight:800; line-height:1.3; }
    .dash-shortcut-caption { display:block; margin-top:3px; color:var(--muted); font-size:9px; line-height:1.35; }
    .dash-shortcut-arrow { flex:0 0 auto; color:#6f94b5; font-size:10px; }
    .dash-shortcut-heading { margin:16px 0 8px; color:#8da6c5; font-size:10px; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
    .toast-fix { position:fixed; z-index:9999; top:14px; left:50%; width:min(90%,320px); padding:10px 16px; transform:translateX(-50%); border:1px solid rgba(32,230,160,.25); border-radius:12px; background:rgba(8,30,48,.94); color:#b4ffe2; font-size:12px; font-weight:650; text-align:center; backdrop-filter:blur(10px); }
    .toast-fix.err { border-color:rgba(255,110,110,.3); color:#ffb6b6; }

    @media (min-width:561px) and (max-width:900px) {
        .dash-hero { padding:20px 16px 18px; }
        .dash-stats { gap:9px; }
        .dash-shortcut { min-height:78px; }
        .dashboard { max-width:820px; }
    }
    @media (max-width:560px) {
        .dash-hero { padding:18px 12px 17px; border-radius:20px; }
        .dash-heading-user-row { align-items:flex-start; }
        .dash-logout-btn { min-width:38px; padding:8px 9px; }
        .dash-logout-btn span { display:none; }
        .dash-boost-wrap { width:100%; }
        .dash-boost-btn { width:100%; max-width:none; min-height:52px; border-radius:13px !important; }
        .dash-stats { grid-template-columns:minmax(0,1fr); gap:8px; }
        .dash-stats--summary { grid-template-columns:minmax(0,1fr); gap:8px; }
        .dash-stat-stack { grid-template-columns:minmax(0,1fr); gap:8px; }
        .dash-stat { padding:12px; border-radius:14px; }
        .dash-stat-head { gap:7px; font-size:9px; letter-spacing:.04em; }
        .dash-stat-icon { width:26px; height:26px; font-size:11px; }
        .dash-stat .sub { font-size:9px; }
        .dash-stat .val { font-size:clamp(18px,6vw,22px); }

        .dash-shortcuts,
        .dash-shortcuts--streak,
        .dash-shortcuts--premium { grid-template-columns:minmax(0,1fr); gap:8px; }
        .dash-shortcut {
            flex-direction:row;
            justify-content:flex-start;
            width:100%;
            min-height:64px;
            padding:12px;
            gap:10px;
            text-align:left;
        }
        .dash-shortcut-arrow { display:block; margin-left:auto; }
        .dash-shortcut-icon { width:38px; height:38px; font-size:14px; margin:0; }
        .dash-shortcut-copy { text-align:left; }
        .dash-shortcut-title { font-size:12px; font-weight:800; line-height:1.25; overflow-wrap:anywhere; }
        .dash-shortcut-caption { font-size:9px; line-height:1.2; }
    }
    @media (max-width:360px) {
        .dash-stat { padding:9px 6px; }
        .dash-shortcuts { gap:6px; }
        .dash-shortcut { min-height:74px; gap:5px; padding:10px 6px; border-radius:13px; }
        .dash-shortcut-icon { width:30px; height:30px; border-radius:10px; font-size:12px; }
        .dash-shortcut-title { font-size:10px; }
        .dash-shortcut-caption { font-size:8px; }
        .dash-shortcuts--premium .dash-shortcut,
        .dash-shortcuts--streak .dash-shortcut { min-height:64px; gap:6px; padding:8px; }
        .dash-shortcuts--premium .dash-shortcut-icon,
        .dash-shortcuts--streak .dash-shortcut-icon { width:28px; height:28px; border-radius:9px; font-size:11px; }
        .dash-shortcuts--premium .dash-shortcut-title,
        .dash-shortcuts--streak .dash-shortcut-title { font-size:9px; }
        .dash-shortcuts--premium .dash-shortcut-caption,
        .dash-shortcuts--streak .dash-shortcut-caption { font-size:8px; }
    }
    @media (prefers-reduced-motion:reduce) {
        .crystal,.crystal-light,.dash-miner.is-active .miner-status-dot { animation:none; }
        .dash-stat:hover,.dash-boost-btn:hover { transform:none; }
    }
    @media (max-width:720px) {
        .dash-stats,
        .dash-stats--summary,
        .dash-stat-stack,
        .dash-shortcuts,
        .dash-shortcuts--streak,
        .dash-shortcuts--premium {
            grid-template-columns:minmax(0,1fr);
        }
        .dash-boost-wrap,
        .dash-boost-btn,
        .auto-card,
        .dash-shortcut {
            width:100%;
        }
    }
</style>

<div class="dashboard" data-live-mining-dashboard>
    

    @if($specialAd)
        <section class="mb-3 rounded-2xl border border-cyan-400/30 bg-cyan-400/10 p-4">
            <div class="text-sm font-bold text-cyan-200"><i class="fa-solid fa-bolt"></i> Super Task</div>
            <div class="mt-1 text-xs text-white/55">Complete super task to earn super reward.</div>
            <a href="{{ route('user.ads') }}" class="mt-3 inline-flex rounded-lg bg-cyan-400 px-3 py-2 text-xs font-bold text-slate-950"><i class="fa-solid fa-arrow-right mr-1"></i> View Task</a>
        </section>
    @endif

    <section class="dash-hero" aria-labelledby="balanceTitle">
        <div class="dash-balance-label" id="balanceTitle">Total Mined</div>
        <div class="dash-balance-line">
            <span class="dash-balance" id="totalMinedText">@zrk($user->total_mined_tokens ?? 0)</span>
            <span class="dash-balance-unit">ZRK</span>
        </div>

        <div class="dash-avatar-wrap">
            <div class="dash-miner" aria-hidden="true">
                <span class="miner-core">
                    <span class="crystal-stage" aria-hidden="true">
                     <img class="miner-logo" src="{{ asset('logo.png') }}" alt="Zerkun" />
                     <span class="energy-ring"></span>
<span class="energy-ring ring-two"></span>
<span class="crystal-light"></span>

<svg class="crystal-svg"
     viewBox="0 0 120 140"
     xmlns="http://www.w3.org/2000/svg"
     aria-hidden="true">

    <defs>
        <linearGradient id="crystalGradient" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#b5ffff"/>
            <stop offset="30%" stop-color="#27dcff"/>
            <stop offset="65%" stop-color="#087bff"/>
            <stop offset="100%" stop-color="#102d65"/>
        </linearGradient>

        <linearGradient id="crystalSide" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#8dfaff"/>
            <stop offset="100%" stop-color="#087bff"/>
        </linearGradient>

        <filter id="crystalGlow">
            <feGaussianBlur stdDeviation="5" result="blur"/>
            <feMerge>
                <feMergeNode in="blur"/>
                <feMergeNode in="SourceGraphic"/>
            </feMerge>
        </filter>
    </defs>

    <!-- Main Crystal -->
    <g filter="url(#crystalGlow)">
        <path d="M60 5 L108 35 L91 130 L29 130 L12 35 Z"
              fill="url(#crystalGradient)"
              stroke="#9bfaff"
              stroke-width="1.5"
              stroke-linejoin="round"/>

        <!-- Top Facets -->
        <path d="M60 5 L12 35 L60 48 Z"
              fill="#8cfaff"
              fill-opacity=".55"/>

        <path d="M60 5 L108 35 L60 48 Z"
              fill="#20cfff"
              fill-opacity=".75"/>

        <!-- Left Facet -->
        <path d="M12 35 L29 130 L60 48 Z"
              fill="#087bff"
              fill-opacity=".65"/>

        <!-- Right Facet -->
        <path d="M108 35 L91 130 L60 48 Z"
              fill="#00cfff"
              fill-opacity=".45"/>

        <!-- Bottom Facets -->
        <path d="M29 130 L60 48 L60 130 Z"
              fill="#0754b5"
              fill-opacity=".65"/>

        <path d="M60 48 L91 130 L60 130 Z"
              fill="#0b2f70"
              fill-opacity=".8"/>

        <!-- Crystal Facet Lines -->
        <g fill="none"
           stroke="#b8ffff"
           stroke-opacity=".85"
           stroke-width="1.2">
            <path d="M60 5 L60 130"/>
            <path d="M12 35 L91 130"/>
            <path d="M108 35 L29 130"/>
            <path d="M12 35 L108 35"/>
            <path d="M60 5 L29 130"/>
            <path d="M60 5 L91 130"/>
        </g>
    </g>
</svg>
                    </span>
                    <span class="miner-core-content">
                        <span class="miner-core-state"><span class="miner-status-dot"></span><span id="minerActionLabel">READY</span></span>
                    </span>
                </span>
            </div>
        </div>
        <div class="dash-timer" id="miningTimerText">00:00:00</div>
        <div class="dash-boost-wrap">
            <button id="miner" type="button" class="dash-boost-btn" aria-label="Start mining">
                <i class="fa-solid fa-bolt" aria-hidden="true"></i><span id="minerButtonText">Mine Now</span>
            </button>
        </div>
    </section>

    <section class="dash-stats dash-stats--summary" aria-label="Mining statistics">
        <div class="dash-stat-stack">
            <article class="dash-stat">
                <div class="dash-stat-head"><span class="dash-stat-icon"><i class="fa-solid fa-wallet"></i></span>Total Earning</div>
                <div class="val"><span id="totalEarningText" data-total-offset="{{ $totalEarning - (int) $user->points }}">@zrk($totalEarning)</span> <span class="dash-stat-unit">ZRK</span></div>
            </article>
            <article class="dash-stat">
                <div class="dash-stat-head"><span class="dash-stat-icon"><i class="fa-solid fa-scale-balanced"></i></span>Current Balance</div>
                <div class="val"><span id="pointsText" data-user-token-balance>@zrk($user->points ?? 0)</span> <span class="dash-stat-unit">ZRK</span></div>
            </article>
        </div>
        <div class="dash-stat-stack">
            <article class="dash-stat">
                <div class="dash-stat-head"><span class="dash-stat-icon"><i class="fa-solid fa-gauge-high"></i></span>Mining rate</div>
                <div class="val">30 ZRK / 24 hours</div>
            </article>
            <article class="dash-stat">
                <div class="dash-stat-head"><span class="dash-stat-icon"><i class="fa-solid fa-clock"></i></span>Mining hours</div>
                <div class="val">{{ $currentMiningTime }}</div>
            </article>
        </div>
    </section>

    <nav class="dash-shortcuts dash-shortcuts--streak" aria-label="Streak pages">
        <a class="dash-shortcut" href="{{ route('user.weekly-streak') }}">
            <span class="dash-shortcut-icon"><i class="fa-solid fa-fire" aria-hidden="true"></i></span>
            <span class="dash-shortcut-copy">
                <span class="dash-shortcut-title">Weekly Streak</span>
            </span>
            <i class="dash-shortcut-arrow fa-solid fa-chevron-right" aria-hidden="true"></i>
        </a>
        
        <a class="dash-shortcut" href="{{ route('user.monthly-streak') }}">
            <span class="dash-shortcut-icon"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
            <span class="dash-shortcut-copy">
                <span class="dash-shortcut-title">Monthly Streak</span>
            </span>
            <i class="dash-shortcut-arrow fa-solid fa-chevron-right" aria-hidden="true"></i>
        </a>
    </nav>

    <h2 class="dash-shortcut-heading">Bonus Miners Plans</h2>
    <nav class="dash-shortcuts dash-shortcuts--premium" aria-label="Premium mining pages">
       

         <a class="dash-shortcut" href="{{ route('user.boost.time') }}">
            <span class="dash-shortcut-icon"><i class="fa-solid fa-clock" aria-hidden="true"></i></span>
            <span class="dash-shortcut-copy">
                <span class="dash-shortcut-title">Auto Miner Bonus</span>
            </span>
            <i class="dash-shortcut-arrow fa-solid fa-chevron-right" aria-hidden="true"></i>
        </a>

        
        <a class="dash-shortcut" href="{{ route('user.boost.speed') }}">
            <span class="dash-shortcut-icon"><i class="fa-solid fa-rocket" aria-hidden="true"></i></span>
            <span class="dash-shortcut-copy">
                <span class="dash-shortcut-title">Mining Booster Bonus</span>
            </span>
            <i class="dash-shortcut-arrow fa-solid fa-chevron-right" aria-hidden="true"></i>
        </a>
        
        
         <a class="dash-shortcut" href="{{ route('user.pro-membership') }}">
            <span class="dash-shortcut-icon"><i class="fa-solid fa-crown" aria-hidden="true"></i></span>
            <span class="dash-shortcut-copy">
                <span class="dash-shortcut-title">Mining Premium Bonus</span>
            </span>
            <i class="dash-shortcut-arrow fa-solid fa-chevron-right" aria-hidden="true"></i>
        </a>
        <a class="dash-shortcut" href="{{ route('user.lucky-draw') }}">
            <span class="dash-shortcut-icon"><i class="fa-solid fa-gift" aria-hidden="true"></i></span>
            <span class="dash-shortcut-copy">
                <span class="dash-shortcut-title">Lucky Draw</span>
            </span>
            <i class="dash-shortcut-arrow fa-solid fa-chevron-right" aria-hidden="true"></i>
        </a>
    </nav>

</div>

<script>
function indianFormatJS(num) {
    var str = String(Math.floor(Math.abs(num)));
    if (str.length < 4) return str;
    var last3 = str.slice(-3);
    var rest = str.slice(0, -3);
    var groups = [];
    while (rest.length > 0) {
        groups.unshift(rest.slice(-2));
        rest = rest.slice(0, -2);
    }
    return (num < 0 ? '-' : '') + groups.join(',') + ',' + last3;
}

function formatTokenAmount(value) {
    return Number(value || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 5,
        maximumFractionDigits: 5
    });
}

function formatMiningRate(value) {
    return Number(value || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 5,
        maximumFractionDigits: 5
    });
}

(function() {
    var btn = document.getElementById('miner');
    var pointsText = document.getElementById('pointsText');
    var totalEarningText = document.getElementById('totalEarningText');
    var totalMinedText = document.getElementById('totalMinedText');
    var actionLabel = document.getElementById('minerActionLabel');
    var buttonText = document.getElementById('minerButtonText');
    var liveMiningRate = document.getElementById('liveMiningRate');
    var liveMiningEarned = document.getElementById('liveMiningEarned');
    var miningTimerText = document.getElementById('miningTimerText');
    var liveMiningState = document.getElementById('liveMiningState');
    var miningRateDay = document.getElementById('miningRateDay');
    var miningRateSecond = document.getElementById('miningRateSecond');
    var crystal = document.querySelector('.dash-miner');
    var minerCore = document.querySelector('.miner-core');
    if (!btn) return;

    var serverPoints = Number(@json((float) ($user->points ?? 0)));
    var serverMined = Number(@json((float) ($user->total_mined_tokens ?? 0)));
    var pendingPoints = 0;
    var pendingMined = 0;
    var miningCycleMined = 0;
    var miningCycleStartedAt = null;
    var miningStorageKey = 'zerkun:mining-live:' + @json($user->id);
    var pointsPerSecond = Number(@json((float) ($miningRate / 86400)));
    var miningActive = false;
    var lifetimeMining = false;
    var remainingSeconds = 0;
    var lastTick = performance.now();

    function renderAmounts() {
        if (pointsText) pointsText.innerText = formatTokenAmount(serverPoints + pendingPoints);
        if (totalEarningText) {
            totalEarningText.innerText = formatTokenAmount(serverPoints + pendingPoints + Number(totalEarningText.dataset.totalOffset || 0));
        }
        if (totalMinedText) totalMinedText.innerText = formatTokenAmount(serverMined + pendingMined);
        if (liveMiningEarned) liveMiningEarned.innerText = formatTokenAmount(miningCycleMined);
        if (miningTimerText) miningTimerText.innerText = lifetimeMining ? 'Lifetime' : (miningActive ? formatTime(remainingSeconds) : '00:00:00');
        if (liveMiningRate) liveMiningRate.innerText = formatMiningRate(pointsPerSecond);
        if (miningRateDay) miningRateDay.innerText = formatTokenAmount(pointsPerSecond * 86400);
        if (miningRateSecond) miningRateSecond.innerText = formatMiningRate(pointsPerSecond);
    }

    function formatTime(seconds) {
        seconds = Math.max(0, Math.floor(seconds));
        var days = Math.floor(seconds / 86400);
        seconds %= 86400;
        var hours = Math.floor(seconds / 3600);
        var minutes = Math.floor((seconds % 3600) / 60);
        var secs = seconds % 60;
        var time = String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        return days > 0 ? days + 'd ' + time : time;
    }

    function restoreMiningCycle(startedAt, data) {
        if (!startedAt || startedAt === miningCycleStartedAt) return;

        miningCycleStartedAt = startedAt;
        var currentRate = Number(data.tokens_per_second || data.points_per_second || pointsPerSecond);
        var elapsedSeconds = data.lifetime
            ? Math.max(0, (Date.now() - Date.parse(startedAt)) / 1000)
            : Math.max(0, Number(data.duration || 0) - Number(data.remaining || 0));
        miningCycleMined = data.active ? elapsedSeconds * currentRate : 0;

        try {
            var saved = JSON.parse(localStorage.getItem(miningStorageKey) || 'null');
            if (saved && saved.startedAt === startedAt && Number.isFinite(Number(saved.mined))) {
                var savedAt = Number(saved.savedAt);
                var elapsedSinceSave = data.active && Number.isFinite(savedAt)
                    ? Math.max(0, (Date.now() - savedAt) / 1000)
                    : 0;
                miningCycleMined = Math.max(0, Number(saved.mined) + elapsedSinceSave * currentRate);
            }
        } catch (error) {
            console.error('Unable to restore live mining progress:', error);
        }
    }

    function persistMiningCycle() {
        if (!miningCycleStartedAt) return;

        try {
            localStorage.setItem(miningStorageKey, JSON.stringify({
                startedAt: miningCycleStartedAt,
                mined: miningCycleMined,
                savedAt: Date.now()
            }));
        } catch (error) {
            console.error('Unable to save live mining progress:', error);
        }
    }

    function render(data) {
        restoreMiningCycle(data.mining_started_at, data);
        var currentPoints = data.tokens !== undefined ? data.tokens : data.points;
        if (Number.isFinite(Number(currentPoints))) {
            serverPoints = Number(currentPoints);
        }
        if (data.total_mined_tokens !== undefined) {
            var updatedMined = Number(data.total_mined_tokens);
            if (Number.isFinite(updatedMined)) {
                var newlyCredited = Math.max(0, updatedMined - serverMined);
                pendingPoints = Math.max(0, pendingPoints - newlyCredited);
                pendingMined = Math.max(0, pendingMined - newlyCredited);
                serverMined = updatedMined;
            }
        }
        pointsPerSecond = Number(data.tokens_per_second || data.points_per_second || pointsPerSecond);
        var serverPendingMining = Number(data.live_mining);
        if (Number.isFinite(serverPendingMining)) {
            pendingPoints = Math.max(0, serverPendingMining);
            pendingMined = Math.max(0, serverPendingMining);
        }
        var wasMiningActive = miningActive;
        miningActive = Boolean(data.active);
        lifetimeMining = Boolean(data.lifetime);
        remainingSeconds = Math.max(0, Number(data.remaining || 0));
        if (miningActive && !wasMiningActive) lastTick = performance.now();
        renderAmounts();

        if (data.active) {
            if (actionLabel) actionLabel.innerText = 'MINING';
            if (buttonText) buttonText.innerText = 'Mining active';
            if (liveMiningState) {
                liveMiningState.innerText = 'Mining';
                liveMiningState.classList.add('text-emerald-200', 'border-emerald-400/30');
            }
            btn.classList.add('is-active');
            if (crystal) crystal.classList.add('is-active');
            btn.setAttribute('aria-label', 'Mining active');
            if (data.lifetime) {
                if (minerCore) minerCore.style.setProperty('--progress', '360deg');
            } else {
                if (minerCore && data.duration) minerCore.style.setProperty('--progress', ((data.duration - data.remaining) / data.duration * 360) + 'deg');
            }
        } else {
            remainingSeconds = 0;
            lifetimeMining = false;
            if (miningTimerText) miningTimerText.innerText = '00:00:00';
            btn.classList.remove('is-active');
            if (actionLabel) actionLabel.innerText = 'READY';
            if (buttonText) buttonText.innerText = 'Mine Now';
            if (liveMiningState) {
                liveMiningState.innerText = 'Ready';
                liveMiningState.classList.remove('text-emerald-200', 'border-emerald-400/30');
            }
            btn.setAttribute('aria-label', 'Start mining');
            if (crystal) crystal.classList.remove('is-active');
            if (minerCore) minerCore.style.setProperty('--progress', '0deg');
        }
    }

    async function syncMining(url, method) {
        try {
            var res = await fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            var data = await res.json();
            if (data.ok) render(data);
        } catch (err) {
            console.error('Mining sync error:', err);
        }
    }

    btn.addEventListener('click', function() {
        if (!btn.classList.contains('is-active')) {
            syncMining('{{ route('user.miner.start') }}', 'POST');
        }
    });

    syncMining('{{ route('user.miner.status') }}', 'GET');
    setInterval(function() {
        syncMining('{{ route('user.miner.status') }}', 'GET');
    }, 1000);
    function advanceMiningCounter() {
        var now = performance.now();
        var elapsed = Math.max(0, (now - lastTick) / 1000);
        lastTick = now;
        if (miningActive) {
            var creditedSeconds = lifetimeMining ? elapsed : Math.min(elapsed, remainingSeconds);
            var earned = pointsPerSecond * creditedSeconds;
            pendingPoints += earned;
            pendingMined += earned;
            miningCycleMined += earned;
            if (!lifetimeMining) remainingSeconds = Math.max(0, remainingSeconds - creditedSeconds);
            persistMiningCycle();
        }
        renderAmounts();
    }

    setInterval(advanceMiningCounter, 1000);
    window.addEventListener('pagehide', advanceMiningCounter);
    window.addEventListener('pageshow', function() {
        lastTick = performance.now();
    });
})();
</script>
@endsection
