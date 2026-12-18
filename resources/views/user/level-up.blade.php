@php
    $title = 'Monthly Streak';
    $activeNav = 'rewards';
@endphp
@extends('layouts.user-shell')

@section('content')
<style>
*{box-sizing:border-box}.monthly-wrap{width:100%;padding-top:14px}.monthly-hero{position:relative;overflow:hidden;padding:20px 16px;border:1px solid rgba(0,217,255,.2);border-radius:18px;background:radial-gradient(circle at 50% 0%,rgba(0,169,255,.18),transparent 62%),linear-gradient(145deg,rgba(16,35,65,.92),rgba(5,11,24,.98));text-align:center}.monthly-kicker{color:#52dbff;font-size:9px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}.monthly-title{margin-top:5px;color:#f5f9ff;font-size:21px;font-weight:850}.monthly-copy{max-width:420px;margin:6px auto 0;color:#8da6c5;font-size:11px;line-height:1.55}.monthly-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin-top:12px}.monthly-stat{min-width:0;padding:11px 6px;border:1px solid rgba(40,145,255,.17);border-radius:13px;background:linear-gradient(145deg,rgba(16,35,65,.78),rgba(8,20,38,.88));text-align:center}.monthly-stat-label{color:#8da6c5;font-size:9px;font-weight:700;letter-spacing:.05em;text-transform:uppercase}.monthly-stat-value{margin-top:4px;color:#52dbff;font-size:clamp(12px,3.8vw,17px);font-weight:850}.monthly-stat-value.green{color:#53e6b3}.monthly-progress{display:flex;align-items:center;gap:10px;margin-top:15px}.monthly-progress-bar{height:8px;flex:1;overflow:hidden;border-radius:99px;background:rgba(255,255,255,.08)}.monthly-progress-fill{height:100%;border-radius:99px;background:linear-gradient(90deg,#087bff,#00d9ff)}.monthly-progress-label{color:#52dbff;font-size:11px;font-weight:800;white-space:nowrap}.monthly-days{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:6px;margin-top:14px}.monthly-day{display:flex;min-width:0;flex-direction:column;align-items:center;gap:3px;padding:7px 2px;border:1px solid rgba(40,145,255,.15);border-radius:9px;background:rgba(16,35,65,.48)}.monthly-day-number{color:#8da6c5;font-size:10px;font-weight:800}.monthly-day-state{color:#7188a5;font-size:7px;font-weight:700}.monthly-day.complete{border-color:rgba(32,230,160,.3);background:rgba(32,230,160,.08)}.monthly-day.complete .monthly-day-number,.monthly-day.complete .monthly-day-state{color:#53e6b3}.monthly-claim{width:100%;margin-top:15px;padding:13px;border:1px solid rgba(0,217,255,.28);border-radius:12px;background:linear-gradient(100deg,#087bff,#00a9ff 66%,#00d9ff);color:#04111f;font-size:13px;font-weight:850;cursor:pointer;box-shadow:0 8px 24px rgba(0,132,255,.2)}.monthly-claim:disabled{opacity:.5;cursor:not-allowed}.monthly-claim.secondary{border-color:rgba(40,145,255,.16);background:rgba(16,35,65,.6);color:#8da6c5;box-shadow:none}.monthly-notice,.monthly-flash{margin-top:11px;color:#8da6c5;font-size:10px;line-height:1.5;text-align:center}.monthly-flash{padding:10px;border:1px solid rgba(32,230,160,.2);border-radius:10px;background:rgba(32,230,160,.07);color:#9ff0d0}.monthly-flash.error{border-color:rgba(255,110,110,.25);background:rgba(255,110,110,.07);color:#ffb6b6}
</style>

<div class="monthly-wrap">
    <div class="mb-3 flex justify-end">
        <a href="{{ route('user.monthly-streak.history') }}" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-3 py-2 text-[10px] font-extrabold text-cyan-200 transition hover:border-cyan-300/40 hover:bg-cyan-400/15">
            <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> History
        </a>
    </div>
    <section class="monthly-hero">
        <div class="monthly-kicker">{{ now()->format('F Y') }} · Monthly streak</div>
        <div class="monthly-title">Build your mining streak</div>
        <div class="monthly-copy">Complete {{ $requiredDays }} consecutive active days this month-length cycle to earn 200 ZRK.</div>
    </section>

    <div class="monthly-stats">
        <div class="monthly-stat">
            <div class="monthly-stat-label">Claimed streaks</div>
            <div class="monthly-stat-value">{{ number_format($claimedStreakCount) }}</div>
        </div>
        <div class="monthly-stat">
            <div class="monthly-stat-label">Current mining rate</div>
            <div class="monthly-stat-value green">{{ number_format($currentMiningRate, 5, '.', ',') }} ZRK/sec</div>
        </div>
        <div class="monthly-stat">
            <div class="monthly-stat-label">Streak reward</div>
            <div class="monthly-stat-value">{{ number_format($monthlyRewardZrk) }} ZRK</div>
        </div>
    </div>

    <div class="monthly-progress">
        <div class="monthly-progress-bar">
            <div class="monthly-progress-fill" style="width: {{ min(100, ($activeDays / $requiredDays) * 100) }}%"></div>
        </div>
        <div class="monthly-progress-label">{{ min($activeDays, $requiredDays) }}/{{ $requiredDays }}</div>
    </div>

    <div class="monthly-days" aria-label="Monthly streak progress">
        @for($day = 1; $day <= $requiredDays; $day++)
            @php $completed = $day <= $activeDays; @endphp
            <div class="monthly-day {{ $completed ? 'complete' : '' }}">
                <span class="monthly-day-number">{{ $day }}</span>
                <span class="monthly-day-state">{{ $completed ? 'Done' : 'Day' }}</span>
            </div>
        @endfor
    </div>

    @if(session('success'))
        <div class="monthly-flash">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="monthly-flash error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('user.monthly-streak.claim') }}">
        @csrf
        @if($canClaim)
            <button type="submit" class="monthly-claim">Claim Monthly Streak ({{ number_format($monthlyRewardZrk) }} ZRK)</button>
        @else
            <button type="button" class="monthly-claim secondary" disabled>Need {{ $requiredDays }} Active Days</button>
        @endif
    </form>

    <div class="monthly-notice">The required streak automatically follows the current month length: {{ $requiredDays }} days. Missing a day resets active-day progress.</div>
</div>
@endsection
