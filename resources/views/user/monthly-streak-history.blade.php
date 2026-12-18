@php $activeNav = 'rewards'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.monthly-history-page{width:100%;max-width:920px;margin:0 auto;padding:12px 0 24px;color:#eff8ff}
.msh-hero,.msh-card{overflow:hidden;border:1px solid rgba(0,217,255,.18);border-radius:20px;background:radial-gradient(ellipse at 92% 0%,rgba(0,169,255,.14),transparent 42%),linear-gradient(145deg,#102847,#091629 76%);box-shadow:0 14px 38px rgba(0,0,0,.2)}
.msh-hero{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:clamp(17px,4vw,24px)}
.msh-kicker{display:flex;align-items:center;gap:7px;color:#8eeaff;font-size:9px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.msh-title{margin-top:7px;color:#f5f9ff;font-size:clamp(19px,4vw,25px);font-weight:850;letter-spacing:-.03em}
.msh-subtitle{margin-top:5px;color:#9bb2ce;font-size:11px;line-height:1.55}
.msh-back{display:inline-flex;min-height:40px;flex:0 0 auto;align-items:center;justify-content:center;gap:7px;padding:9px 12px;border:1px solid rgba(0,217,255,.2);border-radius:12px;background:rgba(0,169,255,.1);color:#8eeaff;font-size:10px;font-weight:800;text-decoration:none}
.msh-back:hover{background:rgba(0,169,255,.17)}
.msh-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:12px}
.msh-stat{padding:14px;border:1px solid rgba(40,145,255,.16);border-radius:15px;background:linear-gradient(145deg,rgba(16,35,65,.78),rgba(8,20,38,.85));text-align:center}
.msh-stat-label{color:#8da6c5;font-size:9px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.msh-stat-value{margin-top:5px;color:#8eeaff;font-size:22px;font-weight:850}
.msh-card{margin-top:12px}
.msh-card-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:14px 16px;border-bottom:1px solid rgba(107,162,210,.12)}
.msh-card-title{display:flex;align-items:center;gap:8px;color:#eff8ff;font-size:12px;font-weight:800}
.msh-card-title i{color:#00d9ff}
.msh-count{padding:4px 8px;border:1px solid rgba(0,169,255,.16);border-radius:999px;background:rgba(0,169,255,.08);color:#8eeaff;font-size:9px;font-weight:800;white-space:nowrap}
.msh-list{display:grid;gap:8px;padding:12px}
.msh-row{display:grid;grid-template-columns:38px minmax(0,1fr) auto;align-items:center;gap:10px;padding:11px;border:1px solid rgba(107,162,210,.11);border-radius:13px;background:rgba(5,15,29,.42)}
.msh-icon{display:grid;width:36px;height:36px;place-items:center;border:1px solid rgba(0,217,255,.17);border-radius:11px;background:rgba(0,169,255,.1);color:#8eeaff;font-size:13px}
.msh-copy{min-width:0}.msh-level{color:#eaf5ff;font-size:11px;font-weight:800}.msh-date{margin-top:3px;color:#819ab7;font-size:9px}
.msh-increase{color:#72f1c0;font-size:11px;font-weight:850;text-align:right;white-space:nowrap}.msh-increase small{display:block;margin-top:3px;color:#819ab7;font-size:9px;font-weight:650}
.msh-empty{padding:32px 14px;color:#819ab7;font-size:11px;text-align:center}.msh-empty i{display:block;margin-bottom:9px;color:#00d9ff;font-size:25px;opacity:.7}
.msh-pagination{display:flex;justify-content:center;gap:6px;padding:0 12px 14px;flex-wrap:wrap}
.msh-pagination a,.msh-pagination span{padding:7px 10px;border:1px solid rgba(0,217,255,.16);border-radius:8px;background:rgba(255,255,255,.025);color:#8eeaff;font-size:10px;text-decoration:none}
.msh-pagination .current{background:rgba(0,169,255,.17);font-weight:800}
@media(max-width:420px){.msh-hero{align-items:flex-start}.msh-back{padding:8px 9px;font-size:9px}.msh-row{grid-template-columns:34px minmax(0,1fr) auto;gap:8px;padding:9px}.msh-icon{width:32px;height:32px}}
@media(max-width:520px){.msh-stats{grid-template-columns:1fr}}
@media(max-width:350px){.msh-hero{flex-direction:column}.msh-back{align-self:flex-end}}
</style>

<div class="monthly-history-page">
    <header class="msh-hero">
        <div>
            <div class="msh-kicker"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Personal history</div>
            <h1 class="msh-title">Monthly Streak History</h1>
            <p class="msh-subtitle">Your monthly streak claims and ZRK rewards.</p>
        </div>
        <a href="{{ route('user.monthly-streak') }}" class="msh-back"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Monthly Streak</a>
    </header>

    <div class="msh-stats" aria-label="Your monthly streak totals">
        <article class="msh-stat"><div class="msh-stat-label">Rewards claimed</div><div class="msh-stat-value">{{ number_format($totalClaims) }}</div></article>
        <article class="msh-stat"><div class="msh-stat-label">ZRK rewarded</div><div class="msh-stat-value">@zrk($totalRewardZrk)</div></article>
        <article class="msh-stat"><div class="msh-stat-label">Mining rate gained</div><div class="msh-stat-value">0.00000 ZRK/sec</div></article>
    </div>

    <section class="msh-card" aria-labelledby="monthlyHistoryListTitle">
        <div class="msh-card-head">
            <h2 class="msh-card-title" id="monthlyHistoryListTitle"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i>Claim history</h2>
            <span class="msh-count">{{ number_format($histories->total()) }} records</span>
        </div>
        @if($histories->isNotEmpty())
            <div class="msh-list">
                @foreach($histories as $history)
                    <article class="msh-row">
                        <div class="msh-icon" aria-hidden="true"><i class="fa-solid fa-arrow-trend-up"></i></div>
                        <div class="msh-copy">
                            <div class="msh-level">Monthly streak reward</div>
                            <div class="msh-date">Claimed {{ $history->claimed_at?->format('d M Y · H:i') ?? 'Date unavailable' }}</div>
                        </div>
                        <div class="msh-increase">+@zrk($history->reward_points) ZRK<small>Monthly streak reward</small></div>
                    </article>
                @endforeach
            </div>
            @if($histories->hasPages())
                <nav class="msh-pagination" aria-label="Monthly streak history pages">
                    @if($histories->onFirstPage())<span>← Previous</span>@else<a href="{{ $histories->previousPageUrl() }}">← Previous</a>@endif
                    @foreach($histories->getUrlRange(1, $histories->lastPage()) as $page => $url)
                        @if($page === $histories->currentPage())<span class="current" aria-current="page">{{ $page }}</span>@else<a href="{{ $url }}">{{ $page }}</a>@endif
                    @endforeach
                    @if($histories->hasMorePages())<a href="{{ $histories->nextPageUrl() }}">Next →</a>@else<span>Next →</span>@endif
                </nav>
            @endif
        @else
            <div class="msh-empty"><i class="fa-solid fa-inbox" aria-hidden="true"></i>No monthly streak rewards claimed yet. Complete this month’s active days to claim 200.00000 ZRK.</div>
        @endif
    </section>
</div>
@endsection
