@php $activeNav='refer'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
*{box-sizing:border-box}
.rtabs{display:flex;gap:6px;background:rgba(255,255,255,.04);border-radius:14px;padding:4px;border:1px solid rgba(255,255,255,.06);margin-top:14px;width:100%}
.rtab{flex:1;padding:10px 6px;border-radius:10px;font-weight:700;font-size:12px;text-align:center;cursor:pointer;border:none;background:transparent;color:#8fa0b7;transition:all .25s}
.rtab.active{background:linear-gradient(135deg,#ffd54d22,#ffbe2d11);color:#ffd54d;box-shadow:0 2px 10px rgba(255,213,77,.08)}
.rtab i{margin-right:4px;font-size:12px}
.ref-topbar{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:0 0 12px}
.ref-topbar-title{margin:0;color:#f5f9ff;font-size:17px;font-weight:850}
.ref-topbar .rtabs{width:auto;min-width:220px;margin:0}
.rpanel{display:none;width:100%}.rpanel.active{display:block}

.invite-hero{position:relative;overflow:hidden;background:linear-gradient(135deg,rgba(255,213,77,.16),rgba(255,255,255,.035) 62%);border:1px solid rgba(255,213,77,.2);border-radius:16px;padding:18px;margin-top:14px}
.invite-hero:after{content:'\f0c0';font-family:'Font Awesome 6 Free';font-weight:900;position:absolute;right:16px;bottom:-10px;font-size:74px;color:rgba(255,213,77,.1);transform:rotate(-12deg)}
.invite-hero h2{font-size:20px;line-height:1.15;font-weight:800;color:#fff;max-width:220px}
.invite-hero p{font-size:11px;line-height:1.55;color:#b5c0cf;margin-top:7px;max-width:245px}
.reward-pill{display:inline-flex;align-items:center;gap:5px;margin-top:12px;padding:5px 9px;border-radius:999px;background:rgba(255,213,77,.14);color:#ffd54d;font-size:10px;font-weight:800}
.ref-card{background:linear-gradient(135deg,rgba(255,255,255,.06),rgba(255,255,255,.02));border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:16px;margin-top:14px;width:100%}
.ref-title{font-size:13px;font-weight:700;color:#fff;margin-bottom:12px}
.ref-link-box{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:10px 12px;margin-bottom:14px}
.ref-link-box input{flex:1;background:transparent;border:none;color:#ffd54d;font-size:12px;font-weight:600;outline:none;padding:0;min-width:0}
.ref-link-box button{flex-shrink:0;padding:6px 12px;border-radius:8px;border:none;font-weight:700;font-size:11px;cursor:pointer;background:linear-gradient(135deg,#ffd54d,#ffbe2d);color:#0f1419}

.stats-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px}
.level-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:7px;margin-bottom:14px}
.level-box{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06);border-radius:10px;padding:10px 5px;text-align:center}
.level-rate{font-size:13px;font-weight:800;color:#ffd54d}
.level-label{font-size:9px;color:#8fa0b7;margin-top:3px}
.stat-box{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06);border-radius:10px;padding:12px;text-align:center}
.stat-num{font-size:20px;font-weight:800;color:#fff}
.stat-label{font-size:10px;color:#8fa0b7;margin-top:2px}
.stat-num.gold{color:#ffd54d}
.stat-num.green{color:#66bb6a}

.comm-card{background:rgba(255,213,77,.04);border:1px solid rgba(255,213,77,.1);border-radius:10px;padding:12px;margin-bottom:14px}
.comm-card strong{font-size:12px;color:#fff;display:block}
.comm-card small{font-size:10px;color:#8fa0b7;display:block;margin-top:2px}

.level-income-card{background:rgba(255,255,255,.035);border:1px solid rgba(255,255,255,.08);border-radius:12px;padding:12px;margin-top:10px}
.level-income-heading{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:8px}
.level-income-title{font-size:12px;font-weight:700;color:#fff}
.level-income-total{font-size:13px;font-weight:800;color:#66bb6a;white-space:nowrap}
.level-income-card .history-item{padding:8px 0}
.level-income-tabs{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:7px;margin:9px 0 10px}
.level-income-tab{min-width:0;padding:9px 5px;border:1px solid rgba(40,145,255,.15);border-radius:10px;background:rgba(5,15,32,.5);color:#9bb2ce;font-size:10px;font-weight:800;cursor:pointer;transition:all .18s ease}
.level-income-tab.active{border-color:rgba(0,217,255,.3);background:rgba(0,169,255,.13);color:#8eeaff}
.level-income-panel[hidden]{display:none}

.history-item{display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,.05);width:100%}
.history-item:last-child{border-bottom:none}
.h-av{width:32px;height:32px;border-radius:50%;background:rgba(255,213,77,.1);display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0}
.h-info{flex:1;min-width:0}
.h-name{font-size:12px;font-weight:600;color:#fff}
.h-date{font-size:9px;color:#8fa0b7;margin-top:1px}
.h-comm{font-size:12px;font-weight:700;color:#66bb6a;flex-shrink:0}

.empty-state{text-align:center;padding:30px 10px;color:#8fa0b7;font-size:12px}
.empty-state i{font-size:32px;display:block;margin-bottom:8px;opacity:.4}
.share-actions{display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px}
.share-btn{min-height:38px;padding:8px 5px;border-radius:10px;border:none;font-size:10px;font-weight:700;cursor:pointer;color:#fff;white-space:nowrap}
.share-btn.whatsapp{background:#25D366}.share-btn.telegram{background:#0088cc}.share-btn.copy{background:rgba(255,255,255,.1)}
.rtabs{border-color:rgba(40,145,255,.16);background:rgba(8,20,38,.68)}
.rtab.active{background:linear-gradient(135deg,rgba(0,217,255,.16),rgba(0,169,255,.08));color:#8eeaff;box-shadow:0 2px 12px rgba(0,169,255,.12)}
.invite-hero{background:radial-gradient(ellipse at 92% 0%,rgba(0,169,255,.18),transparent 42%),linear-gradient(145deg,#102847,#091629 76%);border-color:rgba(0,217,255,.22)}
.invite-hero:after{color:rgba(0,217,255,.1)}
.invite-hero p{color:#9bb2ce}
.reward-pill{background:rgba(0,169,255,.12);color:#8eeaff}
.ref-link-box{border-color:rgba(0,217,255,.16);background:rgba(5,15,32,.58)}
.ref-link-box input{color:#8eeaff}
.ref-link-box button{background:linear-gradient(135deg,#087bff,#00a9ff 66%,#00d9ff);color:#041422}
.level-rate{color:#8eeaff}
.level-box,.stat-box{border-color:rgba(40,145,255,.14);background:rgba(8,20,38,.62)}
.comm-card{background:rgba(0,169,255,.05);border-color:rgba(0,217,255,.16)}
.comm-card small{color:#9bb2ce}
.comm-card strong[style]{color:#8eeaff!important}
.level-income-card{border-color:rgba(40,145,255,.14);background:rgba(8,20,38,.58)}
.level-income-total,.h-comm{color:#67e8b3}
.h-av{background:rgba(0,169,255,.1)}
.history-item{border-color:rgba(40,145,255,.12)}
.empty-state{color:#8da6c5}
.share-btn.copy{border:1px solid rgba(0,217,255,.2);color:#8eeaff}
@media(max-width:350px){.share-actions{grid-template-columns:1fr}.share-btn{min-height:34px}.invite-hero h2{font-size:18px}}
@media(max-width:420px){.ref-topbar{align-items:flex-start;flex-direction:column}.ref-topbar .rtabs{width:100%}}
.tfix{position:fixed;top:14px;left:50%;transform:translateX(-50%);z-index:9999;padding:10px 16px;border-radius:12px;font-size:12px;font-weight:600;text-align:center;max-width:280px;width:90%;animation:td .35s ease;backdrop-filter:blur(10px)}
.tfix.suc{background:rgba(27,94,32,.92);color:#a5d6a7;border:1px solid rgba(76,175,80,.3)}
.tfix.err{background:rgba(183,28,28,.92);color:#ef9a9a;border:1px solid rgba(244,67,54,.3)}
@keyframes td{from{opacity:0;transform:translateX(-50%) translateY(-12px)}to{opacity:1;transform:translateX(-50%) translateY(0)}}
</style>

<div class="ref-topbar">
    <h1 class="ref-topbar-title"></h1>
    <button class="inline-flex items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-2.5 text-xs font-bold text-cyan-200 transition hover:bg-cyan-400/15" type="button" role="tab" aria-selected="false" data-rtab="history"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> History</button>
</div>

<div class="rpanel active" id="rp-invite">
    <div class="invite-hero">
        <h2>Grow your mining circle</h2>
        <p>Invite friends and earn a share of the ZRK they mine across three referral levels.</p>
    </div>

    <div class="ref-card">
        <div class="ref-title"><i class="fa-solid fa-link"></i> Your Referral Link</div>
        <div class="ref-link-box">
            <input type="text" id="refLinkInput" value="{{ $referralLink }}" readonly>
            <button onclick="copyRefLink()"><i class="fa-solid fa-copy"></i> Copy</button>
        </div>

        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-num gold">{{ $totalReferrals }}</div>
                <div class="stat-label">Total Team </div>
            </div>
            <div class="stat-box">
                <div class="stat-num green">@zrk($totalCommission)</div>
                <div class="stat-label">ZRK Earned</div>
            </div>
        </div>

        <div class="level-grid">
            <div class="level-box">
                <div class="level-rate">10%</div>
                <div class="level-label">Level 1 · {{ $levelOneReferrals }} referrals</div>
            </div>
            <div class="level-box">
                <div class="level-rate">5%</div>
                <div class="level-label">Level 2 · {{ $levelTwoReferrals }} referrals</div>
            </div>
            <div class="level-box">
                <div class="level-rate">1%</div>
                <div class="level-label">Level 3 · {{ $levelThreeReferrals }} referrals</div>
            </div>
        </div>

        

        <div class="ref-title">Income by referral level</div>
        <div class="level-income-tabs" role="tablist" aria-label="Income by referral level">
            @foreach($referralLevels as $level => $details)
                <button type="button" class="level-income-tab {{ $level === 1 ? 'active' : '' }}" role="tab" aria-selected="{{ $level === 1 ? 'true' : 'false' }}" aria-controls="level-income-{{ $level }}" data-level-income-tab="{{ $level }}">Level {{ $level }} · {{ $details['rate'] }}%</button>
            @endforeach
        </div>
        @foreach($referralLevels as $level => $details)
            <section id="level-income-{{ $level }}" class="level-income-card level-income-panel {{ $level === 1 ? 'active' : '' }}" role="tabpanel" data-level-income-panel="{{ $level }}" @if($level !== 1) hidden @endif>
                <div class="level-income-heading">
                    <div class="level-income-title">Level {{ $level }} · {{ $details['rate'] }}%</div>
                    <div class="level-income-total">@zrk($details['commission']) ZRK</div>
                </div>
                @forelse($details['history'] as $levelHistory)
                    <div class="history-item">
                        <div class="h-av">👤</div>
                        <div class="h-info">
                            <div class="h-name">{{ $levelHistory->referredUser->name ?? 'Unknown' }}</div>
                            <div class="h-date">{{ $levelHistory->created_at->format('d M Y, h:i A') }}</div>
                        </div>
                        <div class="h-comm">+@zrk($levelHistory->commission)</div>
                    </div>
                @empty
                    <div class="empty-state">No income from this level yet.</div>
                @endforelse
            </section>
        @endforeach

        <div class="share-actions">
            <button class="share-btn whatsapp" onclick="shareRef('whatsapp')">
                <i class="fa-brands fa-whatsapp"></i> WhatsApp
            </button>
            <button class="share-btn telegram" onclick="shareRef('telegram')">
                <i class="fa-brands fa-telegram"></i> Telegram
            </button>
            <button class="share-btn copy" onclick="shareRef('copy')">
                <i class="fa-solid fa-share-nodes"></i> Share
            </button>
        </div>
    </div>
</div>

<div class="rpanel" id="rp-history">
    <div class="ref-card">
        <button type="button" role="tab" aria-selected="false" class="rtab mb-3 w-full" data-rtab="invite"><i class="fa-solid fa-arrow-left"></i> Back to Referral Overview</button>
        <div class="ref-title"><i class="fa-solid fa-clock-rotate-left"></i> Referral History</div>
        @if(count($history) > 0)
            @foreach($history as $h)
            <div class="history-item">
                <div class="h-av">👤</div>
                <div class="h-info">
                    <div class="h-name">{{ $h->referredUser->name ?? 'Unknown' }}</div>
                    <div class="h-date">Level {{ $h->level }} · {{ $h->created_at->format('d M Y, h:i A') }}</div>
                </div>
                <div class="h-comm">+@zrk($h->commission)</div>
            </div>
            @endforeach
        @else
            <div class="empty-state">
                <i class="fa-solid fa-users-slash"></i>
                No mining rewards yet. Share your link and earn when your referral network mines.
            </div>
        @endif
    </div>

<script>
document.querySelectorAll('[data-rtab]').forEach(function(b) {
    b.addEventListener('click', function() {
        document.querySelectorAll('[data-rtab]').forEach(function(x) {
            x.classList.remove('active');
            x.setAttribute('aria-selected', 'false');
        });
        this.classList.add('active');
        this.setAttribute('aria-selected', 'true');
        document.querySelectorAll('.rpanel').forEach(function(p) { p.classList.remove('active'); });
        document.getElementById('rp-' + this.dataset.rtab).classList.add('active');
    });
});

document.querySelectorAll('[data-level-income-tab]').forEach(function(button) {
    button.addEventListener('click', function() {
        var level = this.dataset.levelIncomeTab;
        document.querySelectorAll('[data-level-income-tab]').forEach(function(tab) {
            var selected = tab === button;
            tab.classList.toggle('active', selected);
            tab.setAttribute('aria-selected', selected ? 'true' : 'false');
        });
        document.querySelectorAll('[data-level-income-panel]').forEach(function(panel) {
            panel.hidden = panel.dataset.levelIncomePanel !== level;
            panel.classList.toggle('active', !panel.hidden);
        });
    });
});

function copyRefLink() {
    var inp = document.getElementById('refLinkInput');
    inp.select();
    inp.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(inp.value).then(function() {
        toast('Link copied to clipboard!', 'suc');
    }).catch(function() {
        toast('Failed to copy', 'err');
    });
}

function shareRef(platform) {
    var link = document.getElementById('refLinkInput').value;
    var text = 'Join Zerkun and start mining! Use my referral link: ' + link;
    var url = '';
    if (platform === 'whatsapp') {
        url = 'https://wa.me/?text=' + encodeURIComponent(text);
    } else if (platform === 'telegram') {
        url = 'https://t.me/share/url?url=' + encodeURIComponent(link) + '&text=' + encodeURIComponent(text);
    } else {
        copyRefLink();
        return;
    }
    window.open(url, '_blank');
}

function toast(m, tp) {
    var e = document.querySelector('.tfix');
    if (e) e.remove();
    var x = document.createElement('div');
    x.className = 'tfix ' + tp;
    x.innerHTML = m;
    document.body.appendChild(x);
    setTimeout(function() { if (x.parentNode) x.remove(); }, 3000);
}
</script>
@endsection
