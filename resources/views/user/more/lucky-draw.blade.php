@php $activeNav = ''; @endphp
@extends('layouts.user-shell')

@section('content')
@php
    $compactDrawNumber = static function ($value): string {
        $formatted = number_format((float) $value, 5, '.', ',');

        return strpos($formatted, '.') === false
            ? $formatted
            : rtrim(rtrim($formatted, '0'), '.');
    };
@endphp
<style>
.ld-page{width:100%;max-width:920px;margin:0 auto;padding-top:12px}
.ld-hero{position:relative;overflow:hidden;border:1px solid rgba(0,217,255,.2);border-radius:24px;background:radial-gradient(ellipse at 92% 0%,rgba(0,169,255,.18),transparent 38%),linear-gradient(145deg,#102847,#091629 76%);box-shadow:0 18px 48px rgba(0,0,0,.28),inset 0 1px rgba(255,255,255,.045)}
.ld-hero-bg{position:absolute;inset:0;pointer-events:none;background:radial-gradient(ellipse at 8% 100%,rgba(32,230,160,.07),transparent 42%)}
.ld-hero-inner{position:relative;padding:clamp(18px,4vw,30px)}
.ld-kicker{display:inline-flex;align-items:center;gap:7px;padding:6px 10px;border:1px solid rgba(0,217,255,.2);border-radius:999px;background:rgba(0,169,255,.1);color:#8eeaff;font-size:9px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.ld-heading{display:flex;align-items:flex-start;gap:14px;margin-top:17px}
.ld-heading-icon{display:grid;width:48px;height:48px;flex:0 0 auto;place-items:center;border:1px solid rgba(0,217,255,.25);border-radius:15px;background:linear-gradient(145deg,rgba(0,217,255,.17),rgba(0,169,255,.06));color:#8eeaff;font-size:20px;box-shadow:0 8px 22px rgba(0,169,255,.12)}
.ld-heading-copy{min-width:0}
.ld-hero .ld-title{margin:0;color:#f5f9ff;font-size:clamp(21px,4vw,29px);font-weight:850;letter-spacing:-.035em;line-height:1.15}
.ld-hero .ld-sub{max-width:650px;margin:8px 0 0;color:#9bb2ce;font-size:clamp(11px,2.4vw,13px);line-height:1.65;overflow-wrap:anywhere}
.ld-top-actions{display:flex;justify-content:flex-end;align-items:center;gap:8px;margin-bottom:10px}
.ld-history-top-btn{display:inline-flex;min-height:40px;align-items:center;justify-content:center;gap:8px;padding:9px 13px;border:1px solid rgba(107,162,210,.2);border-radius:12px;background:linear-gradient(145deg,rgba(16,35,65,.82),rgba(8,20,38,.78));color:#d8eaff;font-size:11px;font-weight:800;text-decoration:none;transition:transform .15s ease,filter .15s ease,border-color .15s ease}
.ld-history-top-btn:hover{transform:translateY(-1px);filter:brightness(1.08);border-color:rgba(0,217,255,.32)}
.ld-info-top-btn{display:inline-flex;width:40px;height:40px;align-items:center;justify-content:center;border:1px solid rgba(0,217,255,.22);border-radius:12px;background:rgba(0,169,255,.09);color:#8eeaff;font-size:13px;text-decoration:none;transition:transform .15s ease,border-color .15s ease,background .15s ease}
.ld-info-top-btn:hover{transform:translateY(-1px);border-color:rgba(0,217,255,.42);background:rgba(0,169,255,.16)}
.ld-info-top-btn:focus-visible,.ld-history-top-btn:focus-visible{outline:2px solid #00d9ff;outline-offset:3px}
.ld-prizes{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:22px}
.ld-prize-box{min-width:0;padding:14px;border:1px solid rgba(107,162,210,.16);border-radius:15px;background:linear-gradient(145deg,rgba(5,16,31,.64),rgba(12,32,55,.52))}
.ld-prize-box .pb-lbl{color:#829bb8;font-size:9px;font-weight:750;letter-spacing:.08em;text-transform:uppercase}
.ld-prize-box .pb-val{margin-top:6px;color:#8eeaff;font-size:clamp(15px,2.8vw,20px);font-weight:850;line-height:1.25;overflow-wrap:anywhere}
.ld-prize-box .pb-val.green{color:#67e8b3}
.ld-prize-box .pb-note{margin-top:4px;color:#7189a5;font-size:9px}
.ld-actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:18px}
.ld-actions .ld-join-btn{width:100%}
.ld-join-btn,.ld-winners-btn{display:inline-flex;min-width:0;min-height:48px;align-items:center;justify-content:center;gap:8px;padding:12px 14px;border:1px solid transparent;border-radius:13px;font-size:12px;font-weight:800;line-height:1.4;text-align:center;text-decoration:none;white-space:normal;overflow-wrap:anywhere;transition:transform .15s ease,filter .15s ease,border-color .15s ease,background .15s ease}
.ld-join-btn{background:linear-gradient(135deg,#18c6ed,#00a9ff);color:#041422;box-shadow:0 8px 22px rgba(0,169,255,.2)}
.ld-join-btn:hover,.ld-winners-btn:hover{filter:brightness(1.08);transform:translateY(-1px)}
.ld-join-btn:active,.ld-winners-btn:active{transform:translateY(0)}
.ld-join-btn:disabled{opacity:.68;cursor:not-allowed}
.ld-join-btn.joined{border-color:rgba(32,230,160,.23);background:rgba(32,230,160,.1);color:#72f1c0;box-shadow:none}
.ld-winners-btn{border-color:rgba(107,162,210,.2);background:rgba(255,255,255,.035);color:#d8eaff}
.ld-my-history-btn{display:inline-flex;min-width:0;min-height:48px;align-items:center;justify-content:center;gap:8px;padding:12px 14px;border:1px solid rgba(107,162,210,.2);border-radius:13px;background:rgba(255,255,255,.035);color:#d8eaff;font-size:12px;font-weight:800;text-align:center;text-decoration:none;transition:transform .15s ease,filter .15s ease,border-color .15s ease}
.ld-my-history-btn:hover{transform:translateY(-1px);filter:brightness(1.08);border-color:rgba(0,217,255,.32)}
.ld-my-history-btn:focus-visible{outline:2px solid #00d9ff;outline-offset:3px}
.ld-meta-line{margin-top:12px;color:#819ab7;font-size:10px;line-height:1.5;text-align:center}
.ld-stats{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:14px}
.ld-stat{display:flex;min-width:0;align-items:center;gap:10px;padding:13px;border:1px solid rgba(40,145,255,.14);border-radius:15px;background:linear-gradient(145deg,rgba(16,35,65,.72),rgba(8,20,38,.68))}
.ld-stat-icon{display:grid;width:34px;height:34px;flex:0 0 auto;place-items:center;border-radius:11px;background:rgba(0,169,255,.1);color:#00d9ff;font-size:13px}
.ld-stat-copy{min-width:0}
.ld-stat .lbl{color:#819ab7;font-size:9px;font-weight:750;letter-spacing:.07em;text-transform:uppercase;overflow-wrap:anywhere}
.ld-stat .val{margin-top:3px;color:#f5f9ff;font-size:16px;font-weight:850}
.ld-stat .val.gold{color:#8eeaff}
.ld-boxes-wrap,.ld-participants{margin-top:16px;padding:16px;border:1px solid rgba(40,145,255,.14);border-radius:18px;background:linear-gradient(145deg,rgba(11,25,48,.8),rgba(7,18,34,.82))}
.ld-section-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px}
.ld-section-title{display:flex;align-items:center;gap:8px;margin:0;color:#eff8ff;font-size:13px;font-weight:800}
.ld-section-title i{color:#00d9ff}
.ld-section-count{flex:0 0 auto;padding:5px 8px;border:1px solid rgba(0,169,255,.15);border-radius:999px;background:rgba(0,169,255,.08);color:#8eeaff;font-size:9px;font-weight:750}
.ld-box-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(145px,1fr));gap:9px}
.ld-box-card{display:flex;min-width:0;min-height:112px;flex-direction:column;align-items:center;justify-content:center;padding:14px 10px;border:1px solid rgba(0,217,255,.18);border-radius:14px;background:linear-gradient(145deg,rgba(0,169,255,.09),rgba(8,20,38,.55));color:inherit;text-align:center;cursor:pointer;transition:transform .15s ease,border-color .15s ease,background .15s ease}
.ld-box-card:hover{transform:translateY(-2px);border-color:rgba(0,217,255,.38);background:linear-gradient(145deg,rgba(0,169,255,.14),rgba(8,20,38,.65))}
.ld-box-card:active{transform:scale(.98)}
.ld-box-card:focus-visible{outline:2px solid #00d9ff;outline-offset:2px}
.ld-box-card .box-emoji{font-size:27px}
.ld-box-card .box-name{margin-top:5px;color:#8eeaff;font-size:11px;font-weight:800}
.ld-box-card .box-hint{margin-top:3px;color:#819ab7;font-size:9px}
.ld-p-list{display:grid;gap:7px}
.ld-p-item{display:grid;grid-template-columns:34px minmax(0,1fr) auto;align-items:center;gap:10px;min-width:0;padding:9px 11px;border:1px solid rgba(107,162,210,.1);border-radius:12px;background:rgba(5,15,29,.48)}
.ld-p-item .ld-p-avatar{display:grid;width:32px;height:32px;place-items:center;border:1px solid rgba(0,217,255,.16);border-radius:11px;background:rgba(0,169,255,.08);color:#8eeaff;font-size:12px}
.ld-p-item .ld-p-name{min-width:0;color:#dcecff;font-size:11px;font-weight:700;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ld-p-tags{display:flex;min-width:0;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:5px}
.ld-p-item .ld-p-tag{padding:4px 7px;border:1px solid rgba(32,230,160,.12);border-radius:999px;background:rgba(32,230,160,.07);color:#72f1c0;font-size:9px;font-weight:750;white-space:nowrap}
.ld-empty{padding:26px 12px;color:#819ab7;font-size:11px;text-align:center}
.ld-empty i{display:block;margin-bottom:9px;color:#00d9ff;font-size:24px;opacity:.7}
.tfix{position:fixed;top:14px;left:50%;z-index:9999;width:min(90%,340px);padding:11px 15px;transform:translateX(-50%);border-radius:12px;font-size:12px;font-weight:650;text-align:center;animation:td .35s ease;backdrop-filter:blur(10px)}
.tfix.suc{border:1px solid rgba(32,230,160,.25);background:rgba(5,45,43,.94);color:#a5f3d0}
.tfix.err{border:1px solid rgba(244,67,54,.25);background:rgba(65,20,27,.94);color:#fecaca}
@keyframes td{from{opacity:0;transform:translateX(-50%) translateY(-12px)}to{opacity:1;transform:translateX(-50%) translateY(0)}}
@media(max-width:600px){
    .ld-prizes{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin-top:17px}
    .ld-prize-box:last-child{grid-column:1/-1}
    .ld-prize-box{padding:11px}
    .ld-actions,.ld-stats{grid-template-columns:minmax(0,1fr)}
    .ld-stats{gap:7px}
    .ld-stat{align-items:flex-start;flex-direction:column;gap:7px;padding:10px}
    .ld-boxes-wrap,.ld-participants{padding:13px}
}
@media(max-width:380px){
    .ld-hero-inner{padding:17px 13px}
    .ld-heading{gap:10px;margin-top:14px}
    .ld-heading-icon{width:40px;height:40px;border-radius:12px;font-size:17px}
    .ld-prize-box{padding:10px 8px}
    .ld-stats{gap:5px}
    .ld-stat{padding:8px 6px}
    .ld-stat-icon{width:29px;height:29px;border-radius:9px;font-size:11px}
    .ld-stat .lbl{font-size:8px}
    .ld-stat .val{font-size:14px}
    .ld-p-item{grid-template-columns:30px minmax(0,1fr);gap:7px;padding:8px}
    .ld-p-item .ld-p-avatar{width:29px;height:29px}
    .ld-p-tags{grid-column:2;justify-content:flex-start}
}
</style>

<div class="ld-page">
<div class="ld-top-actions">
    <a href="{{ route('user.lucky-draw.information') }}" class="ld-info-top-btn" aria-label="Lucky Draw information" title="Lucky Draw information">
        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
    </a>
    <a href="{{ route('user.lucky-draw.history') }}" class="ld-history-top-btn">
        <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Draw History
    </a>
</div>
<section class="ld-hero" aria-labelledby="luckyDrawTitle">
    <div class="ld-hero-bg"></div>
    <div class="ld-hero-inner">
        <div class="ld-kicker"><i class="fa-solid fa-sparkles" aria-hidden="true"></i> Monthly lucky draw</div>
        <div class="ld-heading">
            <div class="ld-heading-icon" aria-hidden="true"><i class="fa-solid fa-gift"></i></div>
            <div class="ld-heading-copy">
                <h1 class="ld-title" id="luckyDrawTitle">Lucky Draw</h1>
                <p class="ld-sub">Buy ZRK worth 10 USDT and get a Lucky draw ticket and a chance to win ZRK prize worth of 200 USDT to 500 USDT.</p>
            </div>
        </div>

        <div class="ld-prizes">
            <div class="ld-prize-box">
                <div class="pb-lbl">Buy ZRK worth</div>
                <div class="pb-val">{{ $compactDrawNumber($draw->entry_fee) }} USDT</div>
            </div>
            <div class="ld-prize-box">
                <div class="pb-lbl">Get</div>
                <div class="pb-val">5000 ZRk</div>
            </div>
            <div class="ld-prize-box">
                <div class="pb-lbl">Bonus</div>
                <div class="pb-val green">Lucky Draw Ticket</div>
            </div>
            
        </div>

        @if($hasJoined)
            @if($tokenReward > 0)
                <div class="ld-meta-line">Your entry is active. You received {{ \App\Support\ZrkFormatter::format($tokenReward) }} ZRK and will automatically enter each monthly draw until you win. Non-winners do not need to purchase again.</div>
            @else
                <div class="ld-meta-line">Your entry is active and you will automatically enter each monthly draw until you win. Non-winners do not need to purchase again.</div>
            @endif
        @elseif($hasWon && $draw->status === 'active')
            <div class="ld-meta-line">You have won before and your prize was credited. Buy ZRK worth 10 USDT to enter this draw again.</div>
        @elseif($draw->status !== 'active')
            <div class="ld-meta-line">This month's draw is complete. Your next entry will be available when the next monthly draw opens.</div>
        @endif

        <div class="ld-actions">
        @if($hasJoined)
            <button class="ld-join-btn joined" disabled><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Enrolled Until You Win</button>
        @elseif($draw->status !== 'active')
            <button class="ld-join-btn" disabled><i class="fa-solid fa-lock" aria-hidden="true"></i> Monthly Draw Complete</button>
        @elseif(!$tokenPrice || !$tokenReward)
            <button class="ld-join-btn" disabled><i class="fa-solid fa-coins" aria-hidden="true"></i> ZRK Purchase Unavailable</button>
        @else
            <a class="ld-join-btn" href="{{ route('user.crypto.deposit', ['amount' => $draw->entry_fee, 'purpose' => 'lucky_draw', 'purpose_id' => $draw->id]) }}">
                <i class="fa-solid fa-coins" aria-hidden="true"></i> Buy ZRK &amp; Get a Draw Ticket · {{ $compactDrawNumber($draw->entry_fee) }} USDT
            </a>
        @endif
            <a class="ld-my-history-btn" href="{{ route('user.lucky-draw.my-history') }}">
                <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Your History
            </a>
        </div>
        <div class="ld-stats" aria-label="Lucky draw participation">
            <div class="ld-stat">
                <div class="ld-stat-icon"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></div>
                <div class="ld-stat-copy"><div class="lbl">Your entry date</div><div class="val">{{ $entryDate?->format('d M Y') ?? '—' }}</div></div>
            </div>
            <div class="ld-stat">
                <div class="ld-stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></div>
                <div class="ld-stat-copy"><div class="lbl">Total participants</div><div class="val">{{ number_format($participantsCount) }}</div></div>
            </div>
        </div>
    </div>
</section>

@if($myBoxes->count() > 0)
<section class="ld-boxes-wrap" aria-labelledby="yourMysteryBoxes">
    <div class="ld-section-head">
        <h2 class="ld-section-title" id="yourMysteryBoxes"><i class="fa-solid fa-box-open" aria-hidden="true"></i>Your mystery boxes</h2>
        <span class="ld-section-count">{{ $myBoxes->count() }} to claim</span>
    </div>
    <div class="ld-box-grid">
        @foreach($myBoxes as $box)
        <button type="button" class="ld-box-card" onclick="openBox({{ $box->id }}, this)" aria-label="Open {{ $box->box_title }} and claim ZRK">
            <span class="box-emoji" aria-hidden="true">🎁</span>
            <div class="box-name">{{ $box->box_title }}</div>
            <div class="box-hint">Tap to claim your ZRK!</div>
        </button>
        @endforeach
    </div>
</section>
@endif

</div>

@endsection
