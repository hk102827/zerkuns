@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.wsh-page{width:100%;max-width:920px;margin:0 auto;padding:12px 0 24px;color:#eff8ff}
.wsh-hero,.wsh-card{overflow:hidden;border:1px solid rgba(0,217,255,.18);border-radius:20px;background:radial-gradient(ellipse at 92% 0%,rgba(0,169,255,.14),transparent 42%),linear-gradient(145deg,#102847,#091629 76%);box-shadow:0 14px 38px rgba(0,0,0,.2)}
.wsh-hero{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:clamp(17px,4vw,24px)}
.wsh-kicker{display:flex;align-items:center;gap:7px;color:#8eeaff;font-size:9px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.wsh-title{margin-top:7px;color:#f5f9ff;font-size:clamp(19px,4vw,25px);font-weight:850;letter-spacing:-.03em}
.wsh-subtitle{margin-top:5px;color:#9bb2ce;font-size:11px;line-height:1.55}
.wsh-back{display:inline-flex;min-height:40px;flex:0 0 auto;align-items:center;justify-content:center;gap:7px;padding:9px 12px;border:1px solid rgba(0,217,255,.2);border-radius:12px;background:rgba(0,169,255,.1);color:#8eeaff;font-size:10px;font-weight:800;text-decoration:none}
.wsh-back:hover{background:rgba(0,169,255,.17)}
.wsh-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:12px}
.wsh-stat{padding:14px;border:1px solid rgba(40,145,255,.16);border-radius:15px;background:linear-gradient(145deg,rgba(16,35,65,.78),rgba(8,20,38,.85));text-align:center}
.wsh-stat-label{color:#8da6c5;font-size:9px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.wsh-stat-value{margin-top:5px;color:#8eeaff;font-size:22px;font-weight:850}
.wsh-card{margin-top:12px}
.wsh-card-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:14px 16px;border-bottom:1px solid rgba(107,162,210,.12)}
.wsh-card-title{display:flex;align-items:center;gap:8px;color:#eff8ff;font-size:12px;font-weight:800}
.wsh-card-title i{color:#00d9ff}
.wsh-count{padding:4px 8px;border:1px solid rgba(0,169,255,.16);border-radius:999px;background:rgba(0,169,255,.08);color:#8eeaff;font-size:9px;font-weight:800;white-space:nowrap}
.wsh-list{display:grid;gap:8px;padding:12px}
.wsh-row{display:grid;grid-template-columns:38px minmax(0,1fr) auto;align-items:center;gap:10px;padding:11px;border:1px solid rgba(107,162,210,.11);border-radius:13px;background:rgba(5,15,29,.42)}
.wsh-icon{display:grid;width:36px;height:36px;place-items:center;border:1px solid rgba(0,217,255,.17);border-radius:11px;background:rgba(0,169,255,.1);color:#8eeaff;font-size:13px}
.wsh-copy{min-width:0}.wsh-week{color:#eaf5ff;font-size:11px;font-weight:800}.wsh-date{margin-top:3px;color:#819ab7;font-size:9px}
.wsh-hours{color:#72f1c0;font-size:11px;font-weight:850;text-align:right;white-space:nowrap}.wsh-hours small{display:block;margin-top:3px;color:#819ab7;font-size:9px;font-weight:650}
.wsh-empty{padding:32px 14px;color:#819ab7;font-size:11px;text-align:center}.wsh-empty i{display:block;margin-bottom:9px;color:#00d9ff;font-size:25px;opacity:.7}
.wsh-pagination{display:flex;justify-content:center;gap:6px;padding:0 12px 14px;flex-wrap:wrap}
.wsh-pagination a,.wsh-pagination span{padding:7px 10px;border:1px solid rgba(0,217,255,.16);border-radius:8px;background:rgba(255,255,255,.025);color:#8eeaff;font-size:10px;text-decoration:none}
.wsh-pagination .current{background:rgba(0,169,255,.17);font-weight:800}
@media(max-width:420px){.wsh-hero{align-items:flex-start}.wsh-back{padding:8px 9px;font-size:9px}.wsh-row{grid-template-columns:34px minmax(0,1fr) auto;gap:8px;padding:9px}.wsh-icon{width:32px;height:32px}}
@media(max-width:520px){.wsh-stats{grid-template-columns:1fr}}
@media(max-width:350px){.wsh-hero{flex-direction:column}.wsh-back{align-self:flex-end}}
</style>

<div class="wsh-page">
    <header class="wsh-hero">
        <div>
            <div class="wsh-kicker"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Personal history</div>
            <h1 class="wsh-title">Weekly Streak History</h1>
            <p class="wsh-subtitle">Your claimed weekly streak rewards and mining time added to your account.</p>
        </div>
        <a href="{{ route('user.weekly-streak') }}" class="wsh-back"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Weekly Streak</a>
    </header>

    <div class="wsh-stats" aria-label="Your weekly streak totals">
        <article class="wsh-stat"><div class="wsh-stat-label">Rewards claimed</div><div class="wsh-stat-value">{{ number_format($totalClaims) }}</div></article>
                <article class="wsh-stat"><div class="wsh-stat-label">ZRK rewarded</div><div class="wsh-stat-value">@zrk($totalRewardPoints)</div></article>
                <article class="wsh-stat"><div class="wsh-stat-label">Mining hours added</div><div class="wsh-stat-value">{{ number_format($totalBonusHours) }}</div></article>
    </div>

    <section class="wsh-card" aria-labelledby="weeklyHistoryListTitle">
        <div class="wsh-card-head">
            <h2 class="wsh-card-title" id="weeklyHistoryListTitle"><i class="fa-solid fa-calendar-week" aria-hidden="true"></i>Claim history</h2>
            <span class="wsh-count">{{ number_format($claims->total()) }} records</span>
        </div>
        @if($claims->isNotEmpty())
            <div class="wsh-list">
                @foreach($claims as $claim)
                    <article class="wsh-row">
                        <div class="wsh-icon" aria-hidden="true"><i class="fa-solid fa-check"></i></div>
                        <div class="wsh-copy">
                            <div class="wsh-week">Week {{ number_format((int) ceil($claim->streak_day / 7)) }} · {{ number_format($claim->streak_day) }} consecutive days</div>
                            <div class="wsh-date">Claimed {{ $claim->claimed_at?->format('d M Y · H:i') ?? 'Date unavailable' }}</div>
                        </div>
                        <div class="wsh-hours">+@zrk($claim->reward_points) ZRK<small>Weekly streak reward</small></div>
                    </article>
                @endforeach
            </div>
            @if($claims->hasPages())
                <nav class="wsh-pagination" aria-label="Weekly streak history pages">
                    @if($claims->onFirstPage())<span>← Previous</span>@else<a href="{{ $claims->previousPageUrl() }}">← Previous</a>@endif
                    @foreach($claims->getUrlRange(1, $claims->lastPage()) as $page => $url)
                        @if($page === $claims->currentPage())<span class="current" aria-current="page">{{ $page }}</span>@else<a href="{{ $url }}">{{ $page }}</a>@endif
                    @endforeach
                    @if($claims->hasMorePages())<a href="{{ $claims->nextPageUrl() }}">Next →</a>@else<span>Next →</span>@endif
                </nav>
            @endif
        @else
            <div class="wsh-empty"><i class="fa-solid fa-inbox" aria-hidden="true"></i>No weekly streak rewards claimed yet. Complete 7 consecutive check-ins to unlock your first reward.</div>
        @endif
    </section>
</div>
@endsection
