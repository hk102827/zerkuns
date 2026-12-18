<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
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
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('icons/icon-192x192.png') }}?v=12" />
    <link rel="apple-touch-icon" sizes="512x512" href="{{ asset('icons/icon-512x512.png') }}?v=12" />
    <link rel="stylesheet" href="{{ asset('pwa.css') }}?v=13" />
    <script src="{{ asset('pwa.js') }}?v=13"></script>
    <title>{{ $title ?? 'Zerkun' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            color-scheme: dark;
            --mm-bg: #050b18;
            --mm-bg-secondary: #081426;
            --mm-card: #0b1930;
            --mm-card-raised: #102341;
            --mm-blue: #087bff;
            --mm-electric: #00a9ff;
            --mm-cyan: #00d9ff;
            --mm-text: #f5f9ff;
            --mm-muted: #8da6c5;
            --mm-green: #20e6a0;
            --mm-border: rgba(40, 145, 255, .2);
            --mm-glow: 0 0 32px rgba(0, 169, 255, .14);
        }

        * { box-sizing: border-box; }
        html { min-height: 100%; max-width: 100%; overflow-x: clip; }
        body {
            min-height: 100%;
            max-width: 100%;
            overflow-x: clip;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            margin: 0;
            color: var(--mm-text);
            background:
                radial-gradient(ellipse at 50% -18%, rgba(0, 132, 255, .19), transparent 42%),
                radial-gradient(ellipse at 0% 40%, rgba(0, 217, 255, .05), transparent 35%),
                var(--mm-bg) !important;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .app-card {
            position: relative;
            isolation: isolate;
            width: 100%;
            max-width: 1080px;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            margin: 0 auto;
            overflow: clip;
            background:
                radial-gradient(ellipse at 50% 0%, rgba(8, 39, 78, .36), transparent 54%),
                linear-gradient(180deg, rgba(5, 11, 24, .98), rgba(8, 20, 38, .98)) !important;
            border-left: 1px solid rgba(40, 145, 255, .08);
            border-right: 1px solid rgba(40, 145, 255, .08);
        }

        .app-header {
            position: sticky;
            top: 0;
            z-index: 20;
            padding: max(12px, env(safe-area-inset-top)) clamp(16px, 4vw, 36px) 0;
            background: rgba(5, 11, 24, .86);
            border-bottom: 1px solid rgba(40, 145, 255, .14);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .app-brand-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .app-header-actions { display:flex; align-items:center; gap:9px; }
        .app-more-link { display:grid; width:34px; height:34px; place-items:center; border:1px solid rgba(40,145,255,.16); border-radius:11px; color:var(--mm-muted); text-decoration:none; transition:color .2s ease,border-color .2s ease,background .2s ease; }
        .app-more-link:hover { border-color:var(--mm-border); background:rgba(0,169,255,.08); color:var(--mm-cyan); }
        .app-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            color: var(--mm-text);
            text-decoration: none;
        }
        .app-brand-mark {
            display: grid;
            width: 38px;
            height: 38px;
            flex: 0 0 auto;
            place-items: center;
            overflow: hidden;
            border: 1px solid rgba(0, 217, 255, .38);
            border-radius: 12px;
            background: linear-gradient(145deg, rgba(0, 169, 255, .22), rgba(8, 39, 78, .8));
            box-shadow: 0 0 22px rgba(0, 169, 255, .19), inset 0 1px rgba(255,255,255,.12);
        }
        .app-brand-mark img { width: 100%; height: 100%; object-fit: cover; transform: scale(2); }
        .app-brand-copy { min-width: 0; line-height: 1.15; }
        .app-brand-name { display: block; font-size: 15px; font-weight: 800; letter-spacing: .03em; }
        .app-brand-tagline { display: block; margin-top: 3px; color: var(--mm-muted); font-size: 9px; font-weight: 600; letter-spacing: .08em; }
        .app-profile {
            display: grid;
            width: 36px;
            height: 36px;
            flex: 0 0 auto;
            place-items: center;
            border: 1px solid rgba(0, 169, 255, .32);
            border-radius: 50%;
            background: linear-gradient(145deg, rgba(0, 169, 255, .3), rgba(8, 20, 38, .9));
            color: #dff8ff;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 0 18px rgba(0, 169, 255, .12);
        }
        .app-card > main {
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
            padding: 12px clamp(16px, 4vw, 36px) 28px !important;
        }
        .app-page-topbar {
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
            padding: 16px clamp(16px, 4vw, 36px) 0;
        }

        .bottom-nav {
            position: sticky;
            z-index: 30;
            bottom: 0;
            margin-top: auto;
            padding: 8px max(10px, env(safe-area-inset-left)) max(10px, env(safe-area-inset-bottom)) max(10px, env(safe-area-inset-right));
            background: rgba(5, 11, 24, .95);
            border-top: 1px solid rgba(40, 145, 255, .18);
            box-shadow: 0 -12px 34px rgba(0, 0, 0, .25);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .bottom-nav-inner { display: grid; width: min(100%, 720px); margin: 0 auto; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 3px; }
        .bottom-nav-link {
            position: relative;
            display: flex;
            min-width: 0;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 7px 2px 6px;
            color: #7790ae;
            font-size: 10px;
            font-weight: 650;
            text-decoration: none;
            transition: color .2s ease, transform .2s ease;
        }
        .bottom-nav-link:hover { color: #c3eaff; }
        .bottom-nav-link.active { color: var(--mm-cyan); }
        .bottom-nav-link.active::before {
            position: absolute;
            top: -7px;
            width: 24px;
            height: 2px;
            border-radius: 0 0 3px 3px;
            background: linear-gradient(90deg, var(--mm-blue), var(--mm-cyan));
            box-shadow: 0 0 12px rgba(0, 217, 255, .65);
            content: "";
        }
        .bottom-nav-link i { font-size: 17px; }
        .bottom-nav-link.active i { filter: drop-shadow(0 0 7px rgba(0, 217, 255, .6)); }

        .app-card main img, .app-card main video, .app-card main canvas, .app-card main svg, .app-card main iframe { max-width: 100%; }
        .app-card input, .app-card select, .app-card textarea, .app-card button { max-width: 100%; }
        .app-card main [class*="border-white/10"] { border-color: var(--mm-border) !important; }
        .app-card main [class*="bg-white/[.04]"],
        .app-card main [class*="bg-white/5"],
        .app-card main [class*="bg-white/10"] { background-color: rgba(16, 35, 65, .56) !important; }
        .app-card main [class*="bg-black/20"] { background-color: rgba(5, 11, 24, .46) !important; }
        .app-card main [class*="text-white/40"],
        .app-card main [class*="text-white/55"],
        .app-card main [class*="text-white/60"] { color: var(--mm-muted) !important; }
        .app-card main [class*="text-yellow-"],
        .app-card main [class*="text-orange-"],
        .app-card main [class*="text-violet-"],
        .app-card main [class*="text-purple-"] { color: var(--mm-cyan) !important; }
        .app-card main [class*="border-yellow-"],
        .app-card main [class*="border-orange-"],
        .app-card main [class*="border-violet-"],
        .app-card main [class*="border-purple-"] { border-color: var(--mm-border) !important; }
        .app-card main [class*="bg-yellow-"],
        .app-card main [class*="bg-orange-"],
        .app-card main [class*="bg-violet-"],
        .app-card main [class*="bg-purple-"] { background-color: rgba(0, 169, 255, .13) !important; }
        .app-card main [class*="from-yellow-"],
        .app-card main [class*="from-orange-"],
        .app-card main [class*="from-violet-"],
        .app-card main [class*="from-purple-"] {
            --tw-gradient-from: rgba(0, 169, 255, .2) var(--tw-gradient-from-position) !important;
            --tw-gradient-to: rgba(0, 169, 255, 0) var(--tw-gradient-to-position) !important;
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important;
        }
        .app-card main [style*="#ffd54d"],
        .app-card main [style*="#ffbe2d"] { color: var(--mm-cyan) !important; border-color: var(--mm-border) !important; }
        .app-card main [style*="255,213,77"],
        .app-card main [style*="255,190,45"],
        .app-card main [style*="255,152,0"],
        .app-card main [style*="156,39,176"] {
            background: linear-gradient(135deg,rgba(0,169,255,.16),rgba(0,217,255,.04)) !important;
            border-color: var(--mm-border) !important;
        }
        .app-card main .btab.active,
        .app-card main .rtab.active { border-color: var(--mm-border) !important; background: linear-gradient(135deg,rgba(0,169,255,.2),rgba(0,217,255,.08)) !important; color: var(--mm-cyan) !important; }
        .app-card main .invite-hero { border-color: var(--mm-border) !important; background: radial-gradient(circle at 100% 0%,rgba(0,169,255,.16),transparent 42%),linear-gradient(135deg,rgba(16,35,65,.92),rgba(8,20,38,.85)) !important; }
        .app-card main .reward-pill,
        .app-card main .level-rate,
        .app-card main .stat-num.gold { color: var(--mm-cyan) !important; }
        .app-card main .ref-link-box button,
        .app-card main .bbtn { background: linear-gradient(100deg,var(--mm-blue),var(--mm-cyan)) !important; color: #04111f !important; }
        .app-card main .dash-hint { color: var(--mm-muted); text-decoration: none; }
        .app-card main .card,
        .app-card main .ref-card,
        .app-card main .stat-box,
        .app-card main .level-box,
        .app-card main .comm-card,
        .app-card main .lb-card {
            border-color: var(--mm-border) !important;
            background: linear-gradient(145deg, rgba(16, 35, 65, .78), rgba(8, 20, 38, .88)) !important;
            box-shadow: inset 0 1px rgba(255,255,255,.025);
        }

        @media (max-width: 380px) {
            .app-brand-tagline { font-size: 8px; }
            .bottom-nav-link { font-size: 9px; }
            .bottom-nav-link i { font-size: 16px; }
        }
        @media (min-width: 768px) {
            .app-card { min-height: 100vh; min-height: 100dvh; }
            .app-card > main { padding-top: 24px !important; }
            .bottom-nav { padding-top: 9px; }
            .bottom-nav-link { font-size: 11px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-[#111820] text-white">
    <div class="app-card">
        <header class="app-header">
            <div class="app-brand-row">
                <a class="app-brand" href="{{ route('user.dashboard') }}" aria-label="Zerkun home">
                    
                        <img src="{{ asset('logo.png') }}" alt="" style="width: 40px; height: 40px;" />
                    
                    <span class="app-brand-copy">
                        <span class="app-brand-name">Zerkun</span>
                        <span class="app-brand-tagline">MINE & MUCH MORE.</span>
                    </span>
                </a>
                <div class="app-header-actions">
                    @if(($activeNav ?? '') !== 'dashboard')
                        <a class="app-more-link" href="{{ route('user.exchanger-profile') }}" aria-label="Open profile" title="Profile" @if($activeNav === 'profile') aria-current="page" @endif>
                            <i class="fa-solid fa-user" aria-hidden="true"></i>
                        </a>
                    @endif
                    <a class="app-more-link" href="{{ route('user.notifications') }}" aria-label="Open notifications" title="Notifications" @if(request()->routeIs('user.notifications')) aria-current="page" @endif>
                        <i class="fa-solid fa-bell" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </header>

        @hasSection('topbar')
            <section class="app-page-topbar" aria-label="Page overview">
                @yield('topbar')
            </section>
        @endif

        <main class="flex-1">
            @yield('content')
        </main>

        @php
            $active = $activeNav ?? '';
        @endphp
        <nav class="bottom-nav" aria-label="Main navigation">
            <div class="bottom-nav-inner">
                <a href="{{ route('user.dashboard') }}" class="bottom-nav-link {{ $active === 'dashboard' ? 'active' : '' }}" @if($active === 'dashboard') aria-current="page" @endif>
                    <i class="fa-solid fa-house" aria-hidden="true"></i><span>Home</span>
                </a>
                <a href="{{ route('user.ads') }}" class="bottom-nav-link {{ $active === 'ads' ? 'active' : '' }}" @if($active === 'ads') aria-current="page" @endif>
                    <i class="fa-solid fa-list-check" aria-hidden="true"></i><span>Tasks</span>
                </a>
                <a href="{{ route('user.refer') }}" class="bottom-nav-link {{ $active === 'refer' ? 'active' : '' }}" @if($active === 'refer') aria-current="page" @endif>
                    <i class="fa-solid fa-users" aria-hidden="true"></i><span>Team</span>
                </a>
                <a href="{{ route('user.more') }}" class="bottom-nav-link {{ $active === 'more' ? 'active' : '' }}" @if($active === 'more') aria-current="page" @endif>
                    <i class="fa-solid fa-ellipsis" aria-hidden="true"></i><span>More</span>
                </a>
            </div>
        </nav>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @stack('scripts')
    <script>
        (function () {
            var balanceElements = document.querySelectorAll('[data-user-token-balance]');
            if (!balanceElements.length) return;
            var liveMiningDashboard = Boolean(document.querySelector('[data-live-mining-dashboard]'));

            var balanceUrl = @json(route('user.balance'));

            async function syncTokenBalance() {
                try {
                    var response = await fetch(balanceUrl, {
                        headers: { 'Accept': 'application/json' },
                        cache: 'no-store',
                        credentials: 'same-origin'
                    });

                    if (!response.ok) {
                        throw new Error('Balance refresh failed with status ' + response.status);
                    }

                    var data = await response.json();
                    var tokenCount = data.live_points !== undefined ? data.live_points : (data.tokens !== undefined ? data.tokens : data.points);
                    if (!Number.isFinite(Number(tokenCount))) {
                        throw new Error('Balance refresh returned an invalid ZRK balance');
                    }

                    var numberFormat = new Intl.NumberFormat('en-IN', { minimumFractionDigits: 5, maximumFractionDigits: 5 });
                    var formattedBalance = numberFormat.format(Number(tokenCount));
                    document.querySelectorAll('[data-user-token-balance]').forEach(function (element) {
                        if (!liveMiningDashboard) element.textContent = formattedBalance;
                    });
                    var totalMinedElement = document.getElementById('totalMinedText');
                    if (totalMinedElement && Number.isFinite(Number(data.total_mined_tokens))) {
                        totalMinedElement.textContent = numberFormat.format(Number(data.total_mined_tokens));
                    }
                    var totalEarningElement = document.getElementById('totalEarningText');
                    if (totalEarningElement && Number.isFinite(Number(data.total_earning))) {
                        if (liveMiningDashboard) {
                            totalEarningElement.dataset.totalOffset = String(Number(data.total_earning) - Number(tokenCount));
                        } else {
                            totalEarningElement.textContent = numberFormat.format(Number(data.total_earning));
                        }
                    }
                } catch (error) {
                    console.error('Unable to refresh ZRK balance:', error);
                }
            }

            syncTokenBalance();
            window.setInterval(syncTokenBalance, 1000);
            document.addEventListener('visibilitychange', function () {
                if (!document.hidden) syncTokenBalance();
            });
        })();
    </script>
</body>
</html>
