@php $activeNav = ''; @endphp
@extends('layouts.user-shell')

@section('content')
    @php
        $formatPlanPrice = static function ($value): string {
            $formatted = number_format((float) $value, 5, '.', ',');

            return strpos($formatted, '.') === false
                ? $formatted
                : rtrim(rtrim($formatted, '0'), '.');
        };
    @endphp
    <style>
        .card { position:relative; isolation:isolate; overflow:hidden; display:flex; flex-direction:column; gap:14px; width:100%; margin-bottom:12px; padding:16px; border:1px solid rgba(64,156,255,.2); border-radius:20px; background:linear-gradient(145deg,rgba(16,35,65,.88),rgba(7,17,33,.96)); box-shadow:inset 0 1px rgba(255,255,255,.035),0 12px 30px rgba(0,0,0,.16); transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease; }
        .card::before { position:absolute; z-index:-1; top:-70px; right:-50px; width:150px; height:150px; border-radius:50%; background:rgba(0,169,255,.1); content:""; filter:blur(35px); pointer-events:none; }
        .card:hover { transform:translateY(-2px); border-color:rgba(0,217,255,.38); box-shadow:inset 0 1px rgba(255,255,255,.05),0 16px 36px rgba(0,0,0,.22); }
        .card-head { display:flex; align-items:center; justify-content:space-between; gap:12px; }
        .ctit { color:#f5f9ff; font-size:14px; font-weight:800; letter-spacing:-.02em; }
        .crgt { flex-shrink:0; margin-left:auto; text-align:right; }
        .cprc { color:#52dbff; font-size:19px; font-weight:850; letter-spacing:-.03em; white-space:nowrap; }
        .obadge { display:inline-flex; align-items:center; gap:4px; margin-top:3px; padding:3px 8px; border:1px solid rgba(32,230,160,.18); border-radius:99px; background:rgba(32,230,160,.1); color:#78edc0; font-size:9px; font-weight:750; white-space:nowrap; }
        .obadge i { font-size:8px; }
        .card-stats { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px; }
        .card-stat { min-width:0; padding:11px 12px; border:1px solid rgba(64,156,255,.14); border-radius:13px; background:rgba(3,12,25,.38); }
        .card-stat-label { color:#8da6c5; font-size:9px; font-weight:750; letter-spacing:.08em; text-transform:uppercase; }
        .card-stat-value { margin-top:4px; color:#c8f5ff; font-size:12px; font-weight:800; overflow-wrap:anywhere; }
        .bbtn { display:flex; width:100%; min-height:48px; align-items:center; justify-content:center; gap:8px; margin-top:0; padding:0 18px; border:1px solid rgba(0,169,255,.42); border-radius:999px; background:linear-gradient(100deg,#087bff,#00a9ff 66%,#00d9ff); box-shadow:0 9px 28px rgba(0,132,255,.23),inset 0 1px rgba(255,255,255,.22); color:#fff; font-size:13px; font-weight:800; text-decoration:none; transition:transform .2s ease,filter .2s ease,box-shadow .2s ease; }
        .bbtn:hover { transform:translateY(-1px); filter:brightness(1.07); box-shadow:0 11px 26px rgba(0,169,255,.28); }
        .bbtn:focus-visible { outline:2px solid #00d9ff; outline-offset:3px; }
        @media(max-width:360px) { .card { padding:12px; } .card-stats { gap:7px; } .card-stat { padding:9px; } }
        @media (prefers-reduced-motion:reduce) {
            .bbtn:hover,.card:hover { transform:none; }
        }
    </style>
    <div class="pt-5 space-y-4">
        <div class="flex justify-end">
            <a href="{{ route('user.pro-membership.history') }}" class="inline-flex items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-2.5 text-xs font-bold text-cyan-200 transition hover:bg-cyan-400/15">
                <i class="fa-solid fa-clock-rotate-left"></i>History
            </a>
        </div>
        <section class="rounded-2xl border border-cyan-400/25 bg-gradient-to-br from-cyan-400/15 to-white/5 p-4">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-400/15 text-cyan-300"><i class="fa-solid fa-crown"></i></span>
                <div>
                    <h1 class="text-sm font-bold text-white">Premium Miner</h1>
                    <p class="mt-1 text-[11px] leading-5 text-white/55">Every Pro plan includes bonus of one month of auto-mining and its daily ZRK bonus for one month.</p>
                </div>
            </div>
        </section>

        @if(session('success'))
            <div class="rounded-xl border border-green-400/20 bg-green-400/10 p-3 text-xs text-green-300">{{ session('success') }}</div>
        @endif
        <div>
            @foreach($plans as $planId => $plan)
                <article class="card">
                    <div class="card-head">
                        <h2 class="ctit">{{ $plan['tier_name'] }}</h2>
                        <div class="crgt">
                            <div class="cprc">{{ $formatPlanPrice($plan['price']) }} USDT</div>
                        </div>
                    </div>
                    <div class="card-stats">
                        <div class="card-stat">
                            <div class="card-stat-label">ZRK purchase</div>
                            <div class="card-stat-value">
                                Buy ZRK worth {{ $formatPlanPrice($plan['price']) }} USDT
                            </div>
                        </div>
                        <div class="card-stat">
                            <div class="card-stat-label">Bonus</div>
                            <div class="card-stat-value">+{{ number_format($plan['daily_bonus']) }} ZRK / 24 hours for one month</div>
                            <div class="card-stat-value">+1 month auto-mining</div>
                        </div>
                    </div>

                    <a href="{{ route('user.crypto.deposit', ['amount' => $plan['price'], 'purpose' => 'pro_membership', 'purpose_id' => $planId]) }}"
                       class="bbtn">
                        <i class="fa-solid fa-bolt" aria-hidden="true"></i>
                        <span>Buy Now</span>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
@endsection
