@php
    $activeNav = '';
    $category = $category ?? 'all';
@endphp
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
*{box-sizing:border-box}
.btabs{display:flex;gap:6px;background:rgba(255,255,255,.04);border-radius:14px;padding:4px;border:1px solid rgba(255,255,255,.06);margin-top:14px;width:100%}
.btab{flex:1;padding:10px 6px;border-radius:10px;font-weight:700;font-size:12px;text-align:center;cursor:pointer;border:none;background:transparent;color:#8fa0b7;transition:all .25s}
.btab.active{background:linear-gradient(135deg,rgba(0,169,255,.22),rgba(0,217,255,.1));color:#74e4ff;box-shadow:0 2px 10px rgba(0,169,255,.1)}
.btab i{margin-right:4px;font-size:12px}
.tpanel{display:none;width:100%}.tpanel.active{display:block}
.shd{display:flex;justify-content:space-between;align-items:center;margin:14px 0 8px;width:100%}
.shd h3{font-size:14px;font-weight:700;color:#fff}
.shd span{font-size:10px;color:#8fa0b7}
.card{position:relative;isolation:isolate;overflow:hidden;display:flex;flex-direction:column;gap:14px;width:100%;margin-bottom:12px;padding:16px;border:1px solid rgba(64,156,255,.2);border-radius:20px;background:linear-gradient(145deg,rgba(16,35,65,.88),rgba(7,17,33,.96));box-shadow:inset 0 1px rgba(255,255,255,.035),0 12px 30px rgba(0,0,0,.16);transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease}
.card:before{position:absolute;z-index:-1;top:-70px;right:-50px;width:150px;height:150px;border-radius:50%;background:rgba(0,169,255,.1);content:"";filter:blur(35px);pointer-events:none}
.card:hover{transform:translateY(-2px);border-color:rgba(0,217,255,.38);box-shadow:inset 0 1px rgba(255,255,255,.05),0 16px 36px rgba(0,0,0,.22)}
.card.owned{border-color:rgba(32,230,160,.28);background:linear-gradient(145deg,rgba(13,43,47,.88),rgba(7,20,32,.96))}
.card-head{display:flex;align-items:center;justify-content:space-between;gap:12px}
.card-identity{display:flex;min-width:0;align-items:center;gap:11px}
.cico{display:flex;width:40px;height:40px;flex-shrink:0;align-items:center;justify-content:center;border:1px solid rgba(0,217,255,.17);border-radius:12px;background:rgba(0,169,255,.12);color:#52dbff;font-size:16px}
.cbd{min-width:0;flex:1}
.ctit{color:#f5f9ff;font-size:14px;font-weight:800;letter-spacing:-.02em}
.cdesc{margin-top:3px;color:#8da6c5;font-size:10px;line-height:1.45}
.cbadge{display:inline-flex;align-items:center;gap:4px;margin-top:5px;padding:3px 8px;border:1px solid rgba(0,217,255,.15);border-radius:99px;background:rgba(0,169,255,.1);color:#8deaff;font-size:8px;font-weight:750}
.crgt{flex-shrink:0;margin-left:auto;text-align:right}
.cprc{color:#52dbff;font-size:19px;font-weight:850;letter-spacing:-.03em;white-space:nowrap}
.cprc i{font-size:9px}
.owned .cprc{color:#53e6b3;font-size:11px}
.obadge{display:inline-flex;align-items:center;gap:4px;margin-top:3px;padding:3px 8px;border:1px solid rgba(32,230,160,.18);border-radius:99px;background:rgba(32,230,160,.1);color:#78edc0;font-size:9px;font-weight:750;white-space:nowrap}
.obadge i{font-size:8px}
.card-stats{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;margin-top:0}
.card-stat{min-width:0;padding:11px 12px;border:1px solid rgba(64,156,255,.14);border-radius:13px;background:rgba(3,12,25,.38)}
.card-stat-label{color:#8da6c5;font-size:9px;font-weight:750;letter-spacing:.08em;text-transform:uppercase}
.card-stat-value{margin-top:4px;color:#c8f5ff;font-size:12px;font-weight:800;overflow-wrap:anywhere}
.card-stat-note{margin-top:3px;color:#91a9c7;font-size:9px}
.bbtn{display:flex;width:100%;min-height:48px;align-items:center;justify-content:center;gap:8px;margin-top:0;padding:0 18px;border:1px solid rgba(0,169,255,.42);border-radius:999px;background:linear-gradient(100deg,#087bff,#00a9ff 66%,#00d9ff);box-shadow:0 9px 28px rgba(0,132,255,.23),inset 0 1px rgba(255,255,255,.22);color:#fff;font-size:13px;font-weight:800;text-decoration:none;transition:transform .2s ease,filter .2s ease,box-shadow .2s ease}
.bbtn:hover{transform:translateY(-1px);filter:brightness(1.07);box-shadow:0 11px 26px rgba(0,169,255,.28)}
.bbtn:focus-visible{outline:2px solid #00d9ff;outline-offset:3px}
.bbtn.loading{opacity:.6;pointer-events:none}
.auto{display:flex;align-items:center;gap:10px;padding:11px 13px;border:1px solid rgba(64,156,255,.18);border-radius:16px;background:linear-gradient(135deg,rgba(16,35,65,.78),rgba(8,20,38,.88));box-shadow:inset 0 1px rgba(255,255,255,.025);margin-bottom:10px;width:100%}
.autoico{width:38px;height:38px;border:1px solid rgba(0,217,255,.16);border-radius:12px;background:rgba(0,169,255,.12);color:#52dbff;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.autoinfo{flex:1;min-width:0}
.autoinfo strong{font-size:12px;color:#fff;display:block}
.autoinfo small{color:#8fa0b7;font-size:9px;display:block;margin-top:1px}
.astat{font-size:9px;font-weight:700;color:#8da6c5;margin-top:2px;display:block}
.astat.active{color:#52dbff}
.tgl{width:42px;height:22px;border-radius:99px;background:rgba(255,255,255,.1);position:relative;cursor:pointer;flex-shrink:0;border:1px solid rgba(255,255,255,.05);transition:background .25s}
.tgl.active{background:linear-gradient(135deg,#ffd54d,#ffbe2d)}
.tgl .knob{width:16px;height:16px;border-radius:50%;background:#fff;position:absolute;top:2px;left:2px;transition:transform .25s;box-shadow:0 2px 5px rgba(0,0,0,.3)}
.tgl.active .knob{transform:translateX(20px)}
.tfix{position:fixed;top:14px;left:50%;transform:translateX(-50%);z-index:9999;padding:10px 16px;border-radius:12px;font-size:12px;font-weight:600;text-align:center;max-width:280px;width:90%;animation:td .35s ease;backdrop-filter:blur(10px)}
.tfix.suc{background:rgba(27,94,32,.92);color:#a5d6a7;border:1px solid rgba(76,175,80,.3)}
.tfix.err{background:rgba(183,28,28,.92);color:#ef9a9a;border:1px solid rgba(244,67,54,.3)}
@keyframes td{from{opacity:0;transform:translateX(-50%) translateY(-12px)}to{opacity:1;transform:translateX(-50%) translateY(0)}}
@media(max-width:360px){.card{padding:12px}.card-stats{gap:7px}.card-stat{padding:9px}}
@media(prefers-reduced-motion:reduce){.card:hover,.bbtn:hover{transform:none}}
</style>

<div class="pt-5 space-y-4">
@if($category === 'click')
    <div class="flex justify-end">
        <a href="{{ route('user.boost.speed.history') }}" class="inline-flex items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-2.5 text-xs font-bold text-cyan-200 transition hover:bg-cyan-400/15">
            <i class="fa-solid fa-clock-rotate-left"></i>History
        </a>
    </div>
    <section class="rounded-2xl border border-cyan-400/25 bg-gradient-to-br from-cyan-400/15 to-white/5 p-4">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-400/15 text-cyan-300"><i class="fa-solid fa-bolt"></i></span>
            <div>
                <h1 class="text-sm font-bold text-white">Mining Booster</h1>
                <p class="mt-1 text-[11px] leading-5 text-white/55">Choose a rate multiplier. Each speed plan lasts one month and includes one month of auto-mining as a bonus.</p>
            </div>
        </div>
    </section>
@elseif($category === 'time')
    <div class="flex justify-end">
        <a href="{{ route('user.boost.time.history') }}" class="inline-flex items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-2.5 text-xs font-bold text-cyan-200 transition hover:bg-cyan-400/15">
            <i class="fa-solid fa-clock-rotate-left"></i>History
        </a>
    </div>
    <section class="rounded-2xl border border-cyan-400/25 bg-gradient-to-br from-cyan-400/15 to-white/5 p-4">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-400/15 text-cyan-300"><i class="fa-solid fa-clock"></i></span>
            <div>
                <h1 class="text-sm font-bold text-white">Auto Miners</h1>
                <p class="mt-1 text-[11px] leading-5 text-white/55">Choose how many months of auto-mining and 2x mining rate you want as a bonus.</p>
            </div>
        </div>
    </section>
@endif

@if($category === 'all')
    <div class="btabs" role="tablist" aria-label="Booster categories">
        <button class="btab active" type="button" data-tab="click" role="tab"><i class="fa-solid fa-bolt"></i> Click Booster</button>
        <button class="btab" type="button" data-tab="time" role="tab"><i class="fa-solid fa-clock"></i> Time Booster</button>
    </div>
@endif

@if($category !== 'time')
<div class="tpanel {{ $category === 'click' || $category === 'all' ? 'active' : '' }}" id="tp-click">
    
    
    @foreach($boosters as $id => $booster)
    @php $owned = in_array($id, $purchasedBoosters); @endphp
    <div class="card {{ $owned ? 'owned' : '' }}">
        <div class="card-head">
            <div class="card-identity">
                <div class="cbd">
                    <div class="ctit">{{ $booster['name'] }}</div>
                </div>
            </div>
            <div class="crgt">
                @if($owned)
                    <div class="cprc">Owned</div>
                    <div class="obadge"><i class="fa-solid fa-check-circle"></i> Purchased</div>
                @else
                    <div class="cprc">{{ $formatPlanPrice($booster['usdt_price']) }} USDT</div>
                @endif
            </div>
        </div>
        <div class="card-stats">
            <div class="card-stat">
                <div class="card-stat-label">ZRK purchase</div>
                <div class="card-stat-value">
                    Buy ZRK worth {{ $formatPlanPrice($booster['usdt_price']) }} USDT
                </div>
            </div>
            <div class="card-stat">
                <div class="card-stat-label">Bonus</div>
                <div class="card-stat-value">{{ $booster['multiplier'] }}x mining rate for one month</div>
                <div class="card-stat-value">1 month auto-mining</div>
            </div>
        </div>
        @unless($owned)
            <a class="bbtn" href="{{ route('user.crypto.deposit', ['amount' => $booster['usdt_price'], 'purpose' => 'boost', 'purpose_id' => $id]) }}">
                <i class="fa-solid fa-bolt" aria-hidden="true"></i>
                Buy Now
            </a>
        @endunless
    </div>
    @endforeach
</div>
@endif

@if($category !== 'click')
<div class="tpanel {{ $category === 'time' ? 'active' : '' }}" id="tp-time">
    
    @foreach($timeBoosters as $id => $booster)
    @php $owned = in_array($id, $purchasedTimeBoosters); @endphp
    <div class="card {{ $owned ? 'owned' : '' }}">
        <div class="card-head">
            <div class="card-identity">
                <div class="cbd">
                    <div class="ctit">{{ $booster['name'] }}</div>
                </div>
            </div>
            <div class="crgt">
                @if($owned)
                    <div class="cprc">Owned</div>
                    <div class="obadge"><i class="fa-solid fa-check-circle"></i> Active</div>
                @else
                    <div class="cprc">{{ $formatPlanPrice($booster['usdt_price']) }} USDT</div>
                @endif
            </div>
        </div>
        <div class="card-stats">
            <div class="card-stat">
                <div class="card-stat-label">ZRK purchase</div>
                <div class="card-stat-value">
                    Buy ZRK worth {{ $formatPlanPrice($booster['usdt_price']) }} USDT
                </div>
            </div>
            <div class="card-stat">
                <div class="card-stat-label">Bonus</div>
                <div class="card-stat-value">{{ $booster['months'] }} {{ $booster['months'] === 1 ? 'month' : 'months' }} auto-mining</div>
                <div class="card-stat-value">2x mining rate for {{ $booster['months'] }} {{ $booster['months'] === 1 ? 'month' : 'months' }}</div>
            </div>
        </div>
        @unless($owned)
            <a class="bbtn" href="{{ route('user.crypto.deposit', ['amount' => $booster['usdt_price'], 'purpose' => 'time_boost', 'purpose_id' => $id]) }}">
                <i class="fa-solid fa-clock" aria-hidden="true"></i>
                Buy Now
            </a>
        @endunless
    </div>
    @endforeach
</div>
@endif
</div>

<script>
document.querySelectorAll('.btab').forEach(function(b) {
    b.addEventListener('click', function() {
        document.querySelectorAll('.btab').forEach(function(x) { x.classList.remove('active'); });
        this.classList.add('active');
        document.querySelectorAll('.tpanel').forEach(function(p) { p.classList.remove('active'); });
        document.getElementById('tp-' + this.dataset.tab).classList.add('active');
    });
});
var tg = document.getElementById('atgl');
var sa = document.getElementById('astat');
if (tg) {
    tg.addEventListener('click', function() {
        this.classList.toggle('active');
        sa.textContent = this.classList.contains('active') ? '● Active' : '● Inactive';
        sa.classList.toggle('active');
    });
}
async function purchase(t, i, b) {
    if (!b || b.classList.contains('loading')) return;
    b.classList.add('loading');
    b.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>...';
    try {
        var r = await fetch('{{ route("user.boost.purchase") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ type: t, id: i })
        });
var d = await r.json();
        if (d.success) {
            toast(d.message, 'suc');
            var c = b.closest('.card') || b.closest('.auto');
            if (c) {
                if (t === 'auto_mining') {
                    c.querySelector('.bbtn').remove();
                    c.insertAdjacentHTML('beforeend', '<div class="tgl active" id="atgl"><div class="knob"></div>');
                    document.getElementById('astat').textContent = '● Active';
                    document.getElementById('astat').classList.add('active');
                } else {
                    c.classList.add('owned');
                    var rgt = c.querySelector('.crgt');
                    if (rgt) rgt.innerHTML = '<div class="cprc" style="color:#66bb6a">✓ Owned</div><div class="obadge"><i class="fa-solid fa-check-circle"></i> Purchased</div>';
                }
            }
            if (t === 'booster') {
                // Update the total multiplier display live after a booster purchase
                if (d.total_multiplier !== undefined) {
                    document.getElementById('totalMultiplierText').textContent = Number(d.total_multiplier).toFixed(5) + ' ZRK per second';
                } else {
                    location.reload();
                }
            }
        } else {
            if (d.redirect_url) {
                window.location.assign(d.redirect_url);
                return;
            }
            toast(d.message, 'err');
            b.classList.remove('loading');
            b.innerHTML = '<i class="fa-solid fa-bag-shopping"></i> Buy';
        }
    } catch (e) {
        toast('Purchase failed. Try again.', 'err');
        b.classList.remove('loading');
        b.innerHTML = '<i class="fa-solid fa-bag-shopping"></i> Buy';
    }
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
