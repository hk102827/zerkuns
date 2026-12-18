@php $activeNav = ''; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
*{box-sizing:border-box}.st-wrap{width:100%;padding-top:14px}.st-hero{position:relative;overflow:hidden;border:1px solid rgba(0,217,255,.2);border-radius:18px;padding:20px 16px;background:radial-gradient(circle at 50% 0%,rgba(0,169,255,.18),transparent 62%),linear-gradient(145deg,rgba(16,35,65,.92),rgba(5,11,24,.98));text-align:center}.st-emoji{font-size:36px}.st-title{margin-top:5px;color:#f5f9ff;font-size:21px;font-weight:850}.st-sub{max-width:420px;margin:6px auto 0;color:#8da6c5;font-size:11px;line-height:1.55}.st-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin-top:12px}.st-stat{min-width:0;padding:11px 6px;border:1px solid rgba(40,145,255,.17);border-radius:13px;background:linear-gradient(145deg,rgba(16,35,65,.78),rgba(8,20,38,.88));text-align:center}.st-stat .lbl{color:#8da6c5;font-size:9px;font-weight:700;letter-spacing:.04em;text-transform:uppercase}.st-stat .val{margin-top:4px;color:#f5f9ff;font-size:clamp(13px,3.8vw,17px);font-weight:850}.st-stat .val.gold{color:#52dbff}.st-stat .val.green{color:#53e6b3}.st-progress-wrap{margin-top:15px}.st-progress-inner{display:flex;align-items:center;gap:10px}.st-progress-bar{height:8px;flex:1;overflow:hidden;border-radius:99px;background:rgba(255,255,255,.08)}.st-progress-fill{height:100%;border-radius:99px;background:linear-gradient(90deg,#087bff,#00d9ff);transition:width .4s ease}.st-progress-text{color:#52dbff;font-size:11px;font-weight:800;white-space:nowrap}.st-days{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:6px;margin-top:14px}.st-day{display:flex;min-width:0;flex-direction:column;align-items:center;gap:4px;padding:9px 3px;border:1px solid rgba(40,145,255,.15);border-radius:11px;background:rgba(16,35,65,.48)}.st-day .d-emoji{font-size:16px;line-height:1}.st-day .d-name{color:#8da6c5;font-size:8px;font-weight:750;text-transform:uppercase}.st-day .d-status{color:#7188a5;font-size:8px;font-weight:700}.st-day.claimed{border-color:rgba(32,230,160,.3);background:rgba(32,230,160,.08)}.st-day.claimed .d-status{color:#53e6b3}.st-day.disabled{opacity:.55}.weekly-claim-btn{display:flex;width:100%;align-items:center;justify-content:center;gap:8px;margin-top:14px;padding:13px;border:1px solid rgba(0,217,255,.28);border-radius:12px;background:linear-gradient(100deg,#087bff,#00a9ff 66%,#00d9ff);color:#04111f;font-size:13px;font-weight:850;cursor:pointer;box-shadow:0 8px 24px rgba(0,132,255,.2)}.weekly-claim-btn:disabled{opacity:.5;cursor:not-allowed}.weekly-claim-btn.secondary{border-color:rgba(40,145,255,.16);background:rgba(16,35,65,.6);color:#8da6c5;box-shadow:none}.st-hint,.st-flash{text-align:center;margin-top:11px;color:#8da6c5;font-size:10px;line-height:1.5}.st-flash{padding:10px;border:1px solid rgba(32,230,160,.2);border-radius:10px;background:rgba(32,230,160,.07);color:#9ff0d0}.st-flash.error{border-color:rgba(255,110,110,.25);background:rgba(255,110,110,.07);color:#ffb6b6}@media(max-width:360px){.st-stats{gap:5px}.st-stat{padding:9px 3px}.st-day{padding:8px 1px}}
</style>

<div class="st-wrap">
    <div class="mb-4 flex justify-end">
        <a href="{{ route('user.weekly-streak.history') }}" class="inline-flex items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-2.5 text-xs font-bold text-cyan-200 transition hover:bg-cyan-400/15">
            <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> History
        </a>
    </div>
    <div class="st-hero">
        <div class="st-title">Weekly Streak</div>
        <div class="st-sub">Your streak is counted automatically on your first signed-in visit each day. After 7 consecutive days, claim 100 ZRK.</div>
    </div>

    <div class="st-stats">
        <div class="st-stat"><div class="lbl">Claimed streaks</div><div class="val gold">{{ number_format($claimedStreakCount) }}</div></div>
        <div class="st-stat"><div class="lbl">Current mining time</div><div class="val green">{{ $currentMiningTime }}</div></div>
        <div class="st-stat"><div class="lbl">Streak reward</div><div class="val">{{ number_format($weeklyRewardZrk) }} ZRK</div></div>
    </div>

    <div class="st-progress-wrap">
        <div class="st-progress-inner">
            <div class="st-progress-bar"><div class="st-progress-fill" style="width: {{ ($weekCompleted / 7) * 100 }}%"></div></div>
            <div class="st-progress-text">{{ $weekCompleted }}/7</div>
        </div>
    </div>

    @php $days = ['Day 1','Day 2','Day 3','Day 4','Day 5','Day 6','Day 7']; @endphp
    <div class="st-days">
        @foreach($days as $i => $name)
        @php
            $isClaimed = array_key_exists($i, $claimedDays);
            $cls = $isClaimed ? 'claimed' : 'disabled';
        @endphp
        <div class="st-day {{ $cls }}">
            <span class="d-emoji">{{ $isClaimed ? '✅' : '🔒' }}</span>
            <span class="d-name">{{ $name }}</span>
            <span class="d-status">{{ $isClaimed ? 'Done' : 'Locked' }}</span>
        </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('user.streak.claim-weekly-bonus') }}">
        @csrf
        <button type="submit" class="weekly-claim-btn {{ $canClaimWeeklyBonus ? '' : 'secondary' }}" {{ $canClaimWeeklyBonus ? '' : 'disabled' }}>
            <i class="fa-solid fa-clock"></i>
            {{ $canClaimWeeklyBonus ? 'Claim weekly reward ('.number_format($weeklyRewardZrk).' ZRK)' : 'Complete the next 7 consecutive days to unlock your reward' }}
        </button>
    </form>

    @if(session('success'))<div class="st-flash">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="st-flash error">{{ session('error') }}</div>@endif
    <div class="st-hint">Weeks are counted in 7-day streak blocks. Missing a day restarts progress. No daily check-in button is needed.</div>
</div>
@endsection
