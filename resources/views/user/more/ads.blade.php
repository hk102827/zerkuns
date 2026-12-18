@php $activeNav='ads'; @endphp
@extends('layouts.user-shell')

@section('content')
<div class="ads-page">
<div class="mb-4 flex justify-end">
    <a href="{{ route('user.ads.history') }}" class="inline-flex items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-2.5 text-xs font-bold text-cyan-200 transition hover:bg-cyan-400/15">
        <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>History
    </a>
</div>
<div class="ads-page-header">
    <div>
        <div class="ads-kicker"><i class="fa-solid fa-bolt" aria-hidden="true"></i> Tasks &amp; rewards</div>
        <h1 class="ads-page-title">Available tasks</h1>
        <p class="ads-page-subtitle">Complete a task once to earn its ZRK reward.</p>
    </div>
</div>
<style>
.ads-page{width:100%;max-width:920px;margin:0 auto;padding-top:12px}
.ads-page-header{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:18px;border:1px solid rgba(0,217,255,.18);border-radius:20px;background:radial-gradient(ellipse at 92% 0%,rgba(0,169,255,.16),transparent 42%),linear-gradient(145deg,#102847,#091629 76%);box-shadow:0 14px 38px rgba(0,0,0,.2)}
.ads-kicker{display:flex;align-items:center;gap:6px;color:#8eeaff;font-size:9px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.ads-page-title{margin-top:5px;color:#f5f9ff;font-size:clamp(18px,4vw,23px);font-weight:850;letter-spacing:-.03em}
.ads-page-subtitle{margin-top:4px;color:#9bb2ce;font-size:11px;line-height:1.5}
.ad-head{display:flex;align-items:center;gap:7px;margin:18px 0 10px;color:#eff8ff;font-size:13px;font-weight:800}
.ad-head i{color:#00d9ff;font-size:13px}
.ad-count{margin-left:auto;padding:4px 9px;border:1px solid rgba(0,169,255,.16);border-radius:999px;background:rgba(0,169,255,.08);color:#8eeaff;font-size:9px;font-weight:750}
.ad-sponsored{display:flex;align-items:center;gap:11px;margin-top:14px;padding:13px 15px;border:1px solid rgba(0,217,255,.16);border-radius:15px;background:linear-gradient(135deg,rgba(0,169,255,.11),rgba(8,20,38,.78))}
.ad-sponsored-icon{display:grid;width:35px;height:35px;flex:0 0 auto;place-items:center;border:1px solid rgba(0,217,255,.18);border-radius:11px;background:rgba(0,169,255,.12);color:#8eeaff}
.ad-sponsored-copy{min-width:0}.ad-sponsored-title{color:#eff8ff;font-size:11px;font-weight:800}.ad-sponsored-note{margin-top:2px;color:#8da6c5;font-size:9px;line-height:1.45}
.ad-card{position:relative;width:100%;overflow:hidden;margin-top:10px;padding:15px;border:1px solid rgba(40,145,255,.16);border-radius:16px;background:linear-gradient(145deg,rgba(16,35,65,.76),rgba(8,20,38,.86));box-shadow:inset 0 1px rgba(255,255,255,.025);transition:transform .18s ease,border-color .18s ease,box-shadow .18s ease}
.ad-card:hover{transform:translateY(-1px);border-color:rgba(0,217,255,.3);box-shadow:0 12px 28px rgba(0,0,0,.14)}
.ad-card:before{position:absolute;inset:0;background:radial-gradient(ellipse at 95% 0%,rgba(0,169,255,.1),transparent 44%);content:"";pointer-events:none}
.ad-card--special{border-color:rgba(0,217,255,.3);background:radial-gradient(ellipse at 100% 0%,rgba(0,169,255,.16),transparent 45%),linear-gradient(145deg,rgba(12,48,72,.82),rgba(8,20,38,.9))}
.ad-card-inner{position:relative}.ad-top{display:flex;align-items:center;gap:8px;margin-bottom:9px}
.ad-badge{display:inline-flex;align-items:center;padding:4px 9px;border:1px solid rgba(0,217,255,.17);border-radius:999px;background:rgba(0,169,255,.1);color:#8eeaff;font-size:9px;font-weight:800;letter-spacing:.07em;text-transform:uppercase}
.ad-badge--special{border-color:rgba(0,217,255,.32);background:rgba(0,169,255,.16);color:#a7f3ff}
.ad-title{color:#f5f9ff;font-size:14px;font-weight:850;line-height:1.35;overflow-wrap:anywhere}
.ad-desc{margin-top:5px;color:#9bb2ce;font-size:11px;line-height:1.6;overflow-wrap:anywhere}
.ad-meta{display:flex;align-items:center;justify-content:space-between;gap:9px;margin-top:13px;padding-top:11px;border-top:1px solid rgba(107,162,210,.12)}
.ad-reward{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border:1px solid rgba(32,230,160,.17);border-radius:999px;background:rgba(32,230,160,.08);color:#72f1c0;font-size:11px;font-weight:850;white-space:nowrap}
.ad-reward i{font-size:10px}
.ad-visit{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:36px;padding:8px 13px;border:1px solid rgba(0,217,255,.24);border-radius:10px;background:linear-gradient(100deg,#087bff,#00a9ff 66%,#00d9ff);color:#041422;font-size:11px;font-weight:850;text-decoration:none;box-shadow:0 5px 16px rgba(0,169,255,.16);transition:filter .15s ease,transform .15s ease}
.ad-visit:hover{filter:brightness(1.08);transform:translateY(-1px)}.ad-visit:active{transform:scale(.98)}
.ad-visit.is-completed{border-color:rgba(32,230,160,.18);background:rgba(32,230,160,.1);color:#72f1c0;box-shadow:none;cursor:default}
.ad-completion-feedback{min-height:14px;margin-top:7px;color:#8da6c5;font-size:10px;line-height:1.5}.ad-completion-feedback.is-error{color:#fca5a5}.ad-special-note{margin-top:6px;color:#8eeaff;font-size:10px;line-height:1.5}
.ad-empty{margin-top:10px;padding:34px 14px;border:1px dashed rgba(107,162,210,.2);border-radius:16px;background:rgba(8,20,38,.48);color:#8da6c5;font-size:11px;text-align:center}
.ad-empty i{display:block;margin-bottom:10px;color:#00d9ff;font-size:30px;opacity:.65}
@media(max-width:480px){.ads-page-header{align-items:flex-start;padding:15px}.ad-card{padding:13px}.ad-title{font-size:13px}}
</style>

<div class="ad-sponsored">
    <span class="ad-sponsored-icon"><i class="fa-solid fa-bolt" aria-hidden="true"></i></span>
    <span><span class="ad-sponsored-title">Sponsored Tasks</span><span class="ad-sponsored-note">Featured tasks and bonus opportunities</span></span>
</div>

@if($specialAd)
<div class="ad-card ad-card--special">
    <div class="ad-card-inner">
        <div class="ad-top"><span class="ad-badge ad-badge--special"><i class="fa-solid fa-star mr-1" aria-hidden="true"></i> Special Task</span></div>
        <div class="ad-title">{{ $specialAd->title }}</div>
        @if($specialAd->description)<div class="ad-desc">{{ $specialAd->description }}</div>@endif
        <div class="ad-meta"><span class="ad-reward"><i class="fa-solid fa-coins"></i> +@zrk($specialAd->reward_points) ZRK</span><div class="flex items-center gap-2">@if($specialAd->link)<a href="{{ route('user.ads.special.view', $specialAd) }}" class="ad-visit">View Task <i class="fa-solid fa-arrow-right ml-1"></i></a>@endif</div></div>
        <div class="ad-completion-feedback">{{ $specialAd->completion_mode === 'time' ? 'View for '.$specialAd->view_duration_seconds.' seconds to claim.' : 'Open the ad here and claim with one click.' }}</div>
        <div class="ad-special-note">Complete this task to unlock the next special task.</div>
    </div>
</div>
@endif

@if(session('success'))
<div class="mt-3 rounded-xl border border-green-400/20 bg-green-400/10 p-3 text-xs text-green-300">{{ session('success') }}</div>
@endif

<div class="ad-head">
    <i class="fa-solid fa-rectangle-ad"></i>
    Available Tasks
    <span class="ad-count">{{ $ads->count() }} active</span>
</div>

@forelse($ads as $ad)
<div class="ad-card">
    <div class="ad-card-inner">
        <div class="ad-top">
            <span class="ad-badge"><i class="fa-solid fa-rectangle-ad mr-1"></i> Task</span>
        </div>
        <div class="ad-title">{{ $ad->title }}</div>
        @if($ad->description)
        <div class="ad-desc">{{ $ad->description }}</div>
        @endif
        <div class="ad-meta">
            <span class="ad-reward"><i class="fa-solid fa-coins"></i> +@zrk($ad->reward_points) ZRK</span>
            @if($ad->link)
            <a href="{{ route('user.ads.view', $ad) }}" class="ad-visit">
                View Ad <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
            @else
            <span class="ad-visit">View</span>
            @endif
        </div>
        @if($ad->completion_mode === 'time')
        <div class="ad-completion-feedback">View for {{ $ad->view_duration_seconds }} seconds to claim.</div>
        @else
        <div class="ad-completion-feedback">Open the ad here and claim with one click.</div>
        @endif
    </div>
</div>
@empty
<div class="ad-empty">
    <i class="fa-solid fa-rectangle-ad" aria-hidden="true"></i>
    No tasks available right now.<br>Check back soon!
</div>
@endforelse

</div>
@endsection
