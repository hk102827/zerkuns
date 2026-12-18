<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=13" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/favicon-32x32.png') }}?v=12" />
    <title>@yield('title', 'Admin') — Zerkun Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root {
            color-scheme: dark;
            --admin-bg: #050b18;
            --admin-panel: #0b1930;
            --admin-raised: #102341;
            --admin-blue: #087bff;
            --admin-cyan: #00d9ff;
            --admin-text: #f5f9ff;
            --admin-muted: #8da6c5;
            --admin-border: rgba(40,145,255,.2);
        }
        * { box-sizing:border-box; }
        html,body { min-height:100%; }
        body.admin-body {
            min-height:100vh;
            margin:0;
            overflow-x:hidden;
            background:
                radial-gradient(ellipse at 68% -20%,rgba(0,132,255,.15),transparent 42%),
                radial-gradient(ellipse at 0% 50%,rgba(0,217,255,.04),transparent 38%),
                var(--admin-bg);
            color:var(--admin-text);
            font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
        }
        .admin-sidebar {
            position:sticky;
            top:0;
            width:264px;
            height:100vh;
            height:100dvh;
            overflow:hidden;
            background:linear-gradient(180deg,rgba(8,20,38,.98),rgba(5,11,24,.98)) !important;
            border-right:1px solid rgba(40,145,255,.16) !important;
            box-shadow:12px 0 40px rgba(0,0,0,.12);
        }
        .admin-brand {
            display:flex;
            align-items:center;
            gap:11px;
            min-height:78px;
            padding:16px 18px !important;
            border-bottom:1px solid rgba(40,145,255,.14) !important;
            background:rgba(16,35,65,.28);
        }
        .admin-brand-mark {
            display:grid;
            width:40px;
            height:40px;
            flex:0 0 auto;
            place-items:center;
            overflow:hidden;
            border:1px solid rgba(0,217,255,.38);
            border-radius:13px;
            background:linear-gradient(145deg,rgba(0,169,255,.23),rgba(8,39,78,.82));
            box-shadow:0 0 22px rgba(0,169,255,.18),inset 0 1px rgba(255,255,255,.12);
            color:#8af2ff;
        }
        .admin-brand-mark img { width:100%; height:100%; object-fit:cover; transform:scale(2); }
        .admin-brand-name { color:var(--admin-text); font-size:15px; font-weight:850; letter-spacing:.02em; line-height:1.2; }
        .admin-brand-caption { margin-top:4px; color:var(--admin-muted); font-size:9px; font-weight:700; letter-spacing:.12em; }
        .admin-sidebar nav {
            min-height:0;
            overflow-y:auto;
            overscroll-behavior:contain;
            scrollbar-color:rgba(0,169,255,.25) transparent;
            scrollbar-width:thin;
            padding:13px 12px !important;
        }
        .admin-sidebar nav a {
            min-height:42px;
            padding:10px 12px !important;
            border:1px solid transparent;
            border-radius:12px !important;
            color:#8da6c5 !important;
            font-size:12px !important;
            font-weight:600;
            transition:color .18s ease,background .18s ease,border-color .18s ease,transform .18s ease;
        }
        .admin-sidebar nav a i { color:#718aa8; transition:color .18s ease; }
        .admin-sidebar nav a:hover {
            transform:translateX(2px);
            border-color:rgba(40,145,255,.14);
            background:rgba(0,169,255,.07) !important;
            color:#e7f8ff !important;
        }
        .admin-sidebar nav a:hover i { color:var(--admin-cyan); }
        .admin-sidebar nav a.bg-\[\#F53003\]\/20 {
            border-color:rgba(0,217,255,.18);
            background:linear-gradient(100deg,rgba(0,123,255,.17),rgba(0,217,255,.07)) !important;
            color:#8af2ff !important;
            box-shadow:inset 2px 0 var(--admin-cyan),0 6px 18px rgba(0,123,255,.08);
        }
        .admin-sidebar nav a.bg-\[\#F53003\]\/20 i { color:var(--admin-cyan); }
        .admin-sidebar > div:last-child { padding:12px !important; border-color:rgba(40,145,255,.14) !important; }
        .admin-sidebar > div:last-child button {
            min-height:42px;
            border:1px solid rgba(255,255,255,.06);
            border-radius:12px;
            transition:background .18s ease,color .18s ease,border-color .18s ease;
        }
        .admin-sidebar > div:last-child button:hover { border-color:rgba(248,113,113,.16); }
        .admin-main { min-width:0; flex:1; min-height:100vh; }
        .admin-topbar {
            position:sticky;
            top:0;
            z-index:30;
            display:flex;
            min-height:68px;
            align-items:center;
            justify-content:space-between;
            gap:14px;
            padding:12px clamp(20px,3vw,42px);
            border-bottom:1px solid rgba(40,145,255,.13);
            background:rgba(5,11,24,.82);
            backdrop-filter:blur(18px);
            -webkit-backdrop-filter:blur(18px);
        }
        .admin-topbar-label { color:var(--admin-muted); font-size:10px; font-weight:750; letter-spacing:.12em; text-transform:uppercase; }
        .admin-topbar-title { margin-top:3px; color:#f5f9ff; font-size:15px; font-weight:750; }
        .admin-status {
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:8px 11px;
            border:1px solid rgba(0,217,255,.15);
            border-radius:999px;
            background:rgba(0,169,255,.06);
            color:#a8bed6;
            font-size:10px;
            font-weight:650;
            white-space:nowrap;
        }
        .admin-status i { color:#20e6a0; font-size:7px; filter:drop-shadow(0 0 5px rgba(32,230,160,.8)); }
        .admin-topbar-actions { display:flex; align-items:center; gap:10px; }
        .admin-notification-link {
            position:relative;
            display:inline-grid;
            width:40px;
            height:40px;
            flex:0 0 auto;
            place-items:center;
            border:1px solid rgba(0,217,255,.16);
            border-radius:13px;
            background:rgba(0,169,255,.06);
            color:#a8bed6;
            text-decoration:none;
            transition:background .18s ease,border-color .18s ease,color .18s ease;
        }
        .admin-notification-link:hover { border-color:rgba(0,217,255,.4); background:rgba(0,169,255,.12); color:#8af2ff; }
        .admin-notification-count {
            position:absolute;
            top:-6px;
            right:-6px;
            display:grid;
            min-width:18px;
            height:18px;
            padding:0 4px;
            place-items:center;
            border:2px solid var(--admin-bg);
            border-radius:999px;
            background:#ef4444;
            color:#fff;
            font-size:9px;
            font-weight:850;
            line-height:1;
        }
        .admin-main > .admin-page { width:min(100%,1500px); margin:0 auto; padding:30px clamp(18px,3vw,42px) 40px !important; }
        .admin-page h1,.admin-page h2,.admin-page h3 { color:#f5f9ff; letter-spacing:-.025em; }
        .admin-page .text-3xl { font-size:clamp(23px,3vw,30px) !important; line-height:1.2; }
        .admin-page :is(div,section,article)[class*="bg-white/5"][class*="rounded-2xl"] {
            border-color:rgba(40,145,255,.17) !important;
            background:linear-gradient(145deg,rgba(16,35,65,.72),rgba(8,20,38,.86)) !important;
            box-shadow:inset 0 1px rgba(255,255,255,.025),0 12px 34px rgba(0,0,0,.09);
        }
        .admin-page [class*="border-white/10"] { border-color:rgba(40,145,255,.17) !important; }
        .admin-page [class*="border-white/5"] { border-color:rgba(40,145,255,.11) !important; }
        .admin-page [class*="bg-black/20"] { background:rgba(5,11,24,.45) !important; }
        .admin-page [class*="text-white/70"],
        .admin-page [class*="text-white/60"],
        .admin-page [class*="text-white/50"],
        .admin-page [class*="text-white/40"] { color:var(--admin-muted) !important; }
        .admin-page [class*="text-[#F53003]"] { color:#59cfff !important; }
        .admin-page [class*="bg-[#F53003]"] {
            border:1px solid rgba(0,217,255,.35);
            background:linear-gradient(105deg,#087bff,#00a9ff 66%,#00c8ee) !important;
            box-shadow:0 8px 22px rgba(0,132,255,.17);
            color:#fff !important;
        }
        .admin-page [class*="bg-[#F53003]"]:hover { filter:brightness(1.08); }
        .admin-page input:not([type="checkbox"]):not([type="radio"]),
        .admin-page select,
        .admin-page textarea {
            border-color:rgba(104,151,202,.22) !important;
            background-color:rgba(5,11,24,.54) !important;
            color:#f5f9ff !important;
        }
        .admin-page input::placeholder,.admin-page textarea::placeholder { color:#7188a5 !important; }
        .admin-page input:focus,.admin-page select:focus,.admin-page textarea:focus {
            border-color:rgba(0,217,255,.62) !important;
            box-shadow:0 0 0 3px rgba(0,169,255,.1);
        }
        .admin-page label { color:#b3c5da; }
        .admin-page table { border-collapse:collapse; }
        .admin-page thead { background:rgba(5,11,24,.38); }
        .admin-page thead th { color:#8da6c5 !important; font-size:10px; font-weight:750; letter-spacing:.08em; }
        .admin-page tbody tr { transition:background .16s ease; }
        .admin-page tbody tr:hover { background:rgba(0,169,255,.045); }
        .admin-page tbody td { border-color:rgba(40,145,255,.1) !important; }
        .admin-page a[class*="text-cyan-"] { color:#56d9ff !important; }
        .admin-page a[class*="text-[#F53003]"] { color:#59cfff !important; }
        .admin-page input[type="checkbox"],.admin-page input[type="radio"] { accent-color:#00bfff; }
        .admin-page .pagination,.admin-page nav[role="navigation"] { color:var(--admin-muted); }
        .sb-toggle,.sb-overlay { display:none; }
        @media (max-width:900px) {
            .admin-sidebar {
                position:fixed;
                z-index:60;
                top:0;
                bottom:0;
                left:0;
                height:100vh;
                height:100dvh;
                transform:translateX(-105%);
                transition:transform .24s ease;
                box-shadow:0 0 48px rgba(0,0,0,.55);
            }
            body.sb-open .admin-sidebar { transform:translateX(0); }
            .sb-toggle {
                position:fixed;
                z-index:71;
                top:12px;
                left:12px;
                display:grid;
                width:42px;
                height:42px;
                place-items:center;
                border:1px solid rgba(40,145,255,.25);
                border-radius:13px;
                background:rgba(11,25,48,.94);
                box-shadow:0 8px 24px rgba(0,0,0,.22);
                color:#b9efff;
                font-size:16px;
                cursor:pointer;
            }
            .sb-toggle:focus-visible { outline:2px solid var(--admin-cyan); outline-offset:2px; }
            .sb-overlay {
                position:fixed;
                z-index:55;
                inset:0;
                display:block;
                background:rgba(0,0,0,.62);
                opacity:0;
                pointer-events:none;
                transition:opacity .2s ease;
            }
            body.sb-open .sb-overlay { opacity:1; pointer-events:auto; }
            .admin-topbar { min-height:66px; padding-left:66px; }
            .admin-main > .admin-page { padding:24px 16px 30px !important; }
            .admin-page table { display:block; overflow-x:auto; -webkit-overflow-scrolling:touch; white-space:nowrap; }
            .admin-page img { max-width:100%; height:auto; }
        }
        @media (max-width:480px) {
            .admin-topbar { min-height:62px; padding-right:14px; }
            .admin-topbar-title { font-size:13px; }
            .admin-status { padding:7px 9px; font-size:9px; }
            .admin-topbar-actions { gap:7px; }
            .admin-notification-link { width:36px; height:36px; }
            .admin-main > .admin-page { padding:20px 13px 26px !important; }
            .admin-page form.flex { width:100%; }
            .admin-page form.flex input { min-width:0; flex:1; }
        }
        @media (prefers-reduced-motion:reduce) {
            *,*::before,*::after { scroll-behavior:auto !important; animation-duration:.01ms !important; animation-iteration-count:1 !important; transition-duration:.01ms !important; }
        }
    </style>
</head>
<body class="admin-body flex">

    <!-- Sidebar -->
    <aside class="admin-sidebar flex flex-col shrink-0">
        <div class="admin-brand">
            <span class="admin-brand-mark" aria-hidden="true"><img src="{{ asset('logo.png') }}" alt="" /></span>
            <span>
                <span class="admin-brand-name block">Zerkun</span>
                <span class="admin-brand-caption block">ADMIN CONTROL CENTER</span>
            </span>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 space-y-1" aria-label="Admin navigation">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-chart-pie w-5 text-center"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.users') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.users*') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-users w-5 text-center"></i>
                <span>Manage Users</span>
            </a>
            <a href="{{ route('admin.add-tasks') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.add-tasks') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-ad w-5 text-center"></i>
                <span>Add Tasks</span>
            </a>
            <a href="{{ route('admin.task-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.task-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-clock-rotate-left w-5 text-center"></i>
                <span>Tasks History</span>
            </a>
            <a href="{{ route('admin.special-ads') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.special-ads') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-bolt w-5 text-center"></i>
                <span>Special Ads</span>
            </a>
            <a href="{{ route('admin.notifications') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.notifications*') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-bell w-5 text-center"></i>
                <span>Notifications</span>
            </a>
            <a href="{{ route('admin.paid-promotion-requests') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.paid-promotion-requests*') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-bullhorn w-5 text-center"></i>
                <span>Paid Promotion Requests</span>
                @php($pendingPromotionRequestCount = \App\Models\UserPromotion::where('status', 'pending_admin_review')->count())
                @if($pendingPromotionRequestCount > 0)
                    <span class="ml-auto inline-flex min-w-5 h-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-extrabold text-white">{{ $pendingPromotionRequestCount > 99 ? '99+' : $pendingPromotionRequestCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.paid-promotion-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.paid-promotion-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-clock-rotate-left w-5 text-center"></i>
                <span>Paid Promotion History</span>
            </a>
            <a href="{{ route('admin.collab-requests') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.collab-requests') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-handshake w-5 text-center"></i>
                <span>Collab Requests</span>
                @php($pendingCollabRequestCount = \App\Models\CollaborationProject::where('status', 'pending')->whereNotNull('paid_at')->count())
                @if($pendingCollabRequestCount > 0)
                    <span class="ml-auto inline-flex min-w-5 h-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-extrabold text-white">{{ $pendingCollabRequestCount > 99 ? '99+' : $pendingCollabRequestCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.collab-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.collab-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-clock-rotate-left w-5 text-center"></i>
                <span>Collab History</span>
            </a>
            <a href="{{ route('admin.add-collab') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.add-collab') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-plus-circle w-5 text-center"></i>
                <span>Add Collabed Project</span>
            </a>
            <a href="{{ route('admin.added-collab-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.added-collab-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-clock-rotate-left w-5 text-center"></i>
                <span>Added Collab Projects History</span>
            </a>
            <a href="{{ route('admin.exchanger-requests') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.exchanger-requests*') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-user-clock w-5 text-center"></i>
                <span>Exchanger Requests</span>
                @php($pendingExchangerRequestCount = \App\Models\MiddleManApplication::where('fee_paid', '>', 0)->where('status', 'pending_admin_review')->count())
                @if($pendingExchangerRequestCount > 0)
                    <span class="ml-auto inline-flex min-w-5 h-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-extrabold text-white">{{ $pendingExchangerRequestCount > 99 ? '99+' : $pendingExchangerRequestCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.verified-exchangers') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.verified-exchangers') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-user-shield w-5 text-center"></i>
                <span>Exchangers</span>
            </a>
            <a href="{{ route('admin.exchange-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.exchange-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-right-left w-5 text-center"></i>
                <span>Exchange History</span>
            </a>
            <a href="{{ route('admin.speed-booster-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.speed-booster-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-gauge-high w-5 text-center"></i>
                <span>Speed Boosters History</span>
            </a>
            <a href="{{ route('admin.time-booster-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.time-booster-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-clock w-5 text-center"></i>
                <span>Time Booster History</span>
            </a>
            <a href="{{ route('admin.pro-membership-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.pro-membership-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-crown w-5 text-center"></i>
                <span>Pro Memberships</span>
            </a>
            <a href="{{ route('admin.weekly-streak') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.weekly-streak') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-calendar-week w-5 text-center"></i>
                <span>Weekly Streak</span>
            </a>
            <a href="{{ route('admin.level-up-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.level-up-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-arrow-up w-5 text-center"></i>
                <span>Monthly Streak History</span>
            </a>
            <a href="{{ route('admin.task-token-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.task-token-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-list-check w-5 text-center"></i>
                <span>Task ZRK History</span>
            </a>
            <a href="{{ route('admin.added-token-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.added-token-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-circle-plus w-5 text-center"></i>
                <span>Added ZRK History</span>
            </a>
            <a href="{{ route('admin.subtracted-token-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.subtracted-token-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-circle-minus w-5 text-center"></i>
                <span>Subtracted ZRK History</span>
            </a>
            <a href="{{ route('admin.lucky-draws') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.lucky-draws') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-gift w-5 text-center"></i>
                <span>Lucky Draws</span>
            </a>
            <a href="{{ route('admin.lucky-draw-winners') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.lucky-draw-winners') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-crown w-5 text-center"></i>
                <span>Lucky Draw Winners</span>
            </a>
            <a href="{{ route('admin.lucky-draw-participants-history') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-colors {{ request()->routeIs('admin.lucky-draw-participants-history') ? 'bg-[#F53003]/20 text-[#F53003] font-semibold' : 'text-white/60 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-ticket w-5 text-center"></i>
                <span>Lucky Draw Participants History</span>
            </a>
        </nav>

        <!-- Logout -->
        <div class="p-4 border-t border-white/10">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-sm text-white/50 hover:text-red-400 hover:bg-red-500/10 transition-colors">
                    <i class="fas fa-sign-out-alt w-5 text-center"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <div class="admin-topbar-label">Zerkun workspace</div>
                <div class="admin-topbar-title">@yield('title', 'Admin')</div>
            </div>
            <div class="admin-topbar-actions">
                @php($adminNotificationCount = \App\Models\PlatformNotification::count())
                <a href="{{ route('admin.notifications') }}" class="admin-notification-link" aria-label="Notifications, {{ $adminNotificationCount }} published">
                    <i class="fa-solid fa-bell" aria-hidden="true"></i>
                    @if($adminNotificationCount > 0)
                        <span class="admin-notification-count" aria-hidden="true">{{ $adminNotificationCount > 99 ? '99+' : $adminNotificationCount }}</span>
                    @endif
                </a>
                <div class="admin-status"><i class="fa-solid fa-circle" aria-hidden="true"></i> Secure admin session</div>
            </div>
        </header>
        <div class="admin-page">
            @yield('content')
        </div>
    </main>

    <button class="sb-toggle" type="button" aria-label="Open admin menu" aria-expanded="false"><i class="fas fa-bars"></i></button>
    <div class="sb-overlay" aria-hidden="true"></div>
    <script>
        var menuToggle = document.querySelector('.sb-toggle');
        var menuOverlay = document.querySelector('.sb-overlay');

        function setAdminMenuOpen(open) {
            document.body.classList.toggle('sb-open', open);
            menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            menuToggle.setAttribute('aria-label', open ? 'Close admin menu' : 'Open admin menu');
        }

        menuToggle.addEventListener('click', function () {
            setAdminMenuOpen(!document.body.classList.contains('sb-open'));
        });
        menuOverlay.addEventListener('click', function () {
            setAdminMenuOpen(false);
        });
        document.querySelectorAll('.admin-sidebar nav a').forEach(function (link) {
            link.addEventListener('click', function () { setAdminMenuOpen(false); });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') setAdminMenuOpen(false);
        });
    </script>
</body>
</html>
