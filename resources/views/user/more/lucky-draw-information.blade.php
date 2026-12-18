@php $activeNav = ''; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.ldi-page{width:100%;max-width:920px;margin:0 auto;padding-top:12px}
.ldi-top-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px;margin-bottom:10px}
.ldi-top-btn{display:inline-flex;min-height:40px;align-items:center;justify-content:center;gap:8px;padding:9px 13px;border:1px solid rgba(107,162,210,.2);border-radius:12px;background:linear-gradient(145deg,rgba(16,35,65,.82),rgba(8,20,38,.78));color:#d8eaff;font-size:11px;font-weight:800;text-decoration:none}
.ldi-top-btn:hover{transform:translateY(-1px);filter:brightness(1.08);border-color:rgba(0,217,255,.32)}
.ldi-top-btn:focus-visible{outline:2px solid #00d9ff;outline-offset:3px}
.ldi-card{overflow:hidden;border:1px solid rgba(0,217,255,.2);border-radius:24px;background:radial-gradient(ellipse at 92% 0%,rgba(0,169,255,.18),transparent 38%),linear-gradient(145deg,#102847,#091629 76%);box-shadow:0 18px 48px rgba(0,0,0,.28)}
.ldi-header{display:flex;align-items:flex-start;gap:14px;padding:clamp(18px,4vw,30px);border-bottom:1px solid rgba(107,162,210,.12)}
.ldi-icon{display:grid;width:48px;height:48px;flex:0 0 auto;place-items:center;border:1px solid rgba(0,217,255,.25);border-radius:15px;background:rgba(0,169,255,.1);color:#8eeaff;font-size:20px}
.ldi-header h1{margin:0;color:#f5f9ff;font-size:clamp(21px,4vw,29px);font-weight:850;letter-spacing:-.035em}
.ldi-header p{margin:7px 0 0;color:#9bb2ce;font-size:12px;line-height:1.65}
.ldi-body{display:grid;gap:12px;padding:clamp(16px,4vw,28px)}
.ldi-section{padding:16px;border:1px solid rgba(107,162,210,.16);border-radius:16px;background:rgba(5,16,31,.48)}
.ldi-section h2{display:flex;align-items:center;gap:9px;margin:0;color:#eff8ff;font-size:14px;font-weight:850}
.ldi-section h2 i{color:#00d9ff}
.ldi-section ul{display:grid;gap:10px;margin:13px 0 0;padding:0;list-style:none}
.ldi-section li{position:relative;padding-left:17px;color:#a8bad0;font-size:12px;line-height:1.7}
.ldi-section li::before{position:absolute;left:0;top:.75em;width:7px;height:7px;transform:translateY(-50%);border-radius:50%;background:#00d9ff;box-shadow:0 0 9px rgba(0,217,255,.55);content:''}
.ldi-section strong{color:#72f1c0}
.ldi-highlight{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px;margin-top:13px}
.ldi-stat{min-width:0;padding:12px;border:1px solid rgba(107,162,210,.14);border-radius:14px;background:rgba(16,35,65,.55);text-align:center}
.ldi-stat .lbl{color:#829bb8;font-size:9px;font-weight:800;text-transform:uppercase}
.ldi-stat .val{margin-top:5px;color:#8eeaff;font-size:15px;font-weight:850;overflow-wrap:anywhere}
@media(max-width:600px){.ldi-highlight{grid-template-columns:1fr}.ldi-header{padding:16px}.ldi-body{padding:14px}.ldi-section{padding:14px}}
</style>

<div class="ldi-page">
    <div class="ldi-top-actions">
        <a href="{{ route('user.lucky-draw') }}" class="ldi-top-btn">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Lucky Draw
        </a>
    </div>

    <article class="ldi-card">
        <header class="ldi-header">
            <div class="ldi-icon" aria-hidden="true"><i class="fa-solid fa-gift"></i></div>
            <div>
                <h1>ZRK Monthly Lucky Draw</h1>
                <p>Win up to $500 in ZRK by participating in the exclusive monthly lucky draw.</p>
            </div>
        </header>

        <div class="ldi-body">
            <section class="ldi-section">
                <h2><i class="fa-solid fa-circle-info" aria-hidden="true"></i> How It Works</h2>
                <ul>
                    <li><strong>How to Enter:</strong> Buy $10.00000 USDT worth of ZRK to receive 1 Lucky Draw Ticket.</li>
                    <li><strong>Monthly Draw:</strong> Winners are selected once every month.</li>
                    <li><strong>Total Winners:</strong> 5 lucky participants (or approximately 5% of eligible entries, rounded up) will win each month.</li>
                    <li><strong>Prize Pool:</strong> Each winner receives between $200.00000 and $500.00000 USDT worth of ZRK.</li>
                </ul>
                <div class="ldi-highlight">
                    <div class="ldi-stat"><div class="lbl">Entry</div><div class="val">$10.00000</div></div>
                    <div class="ldi-stat"><div class="lbl">Draw</div><div class="val">Monthly</div></div>
                    <div class="ldi-stat"><div class="lbl">Prize</div><div class="val">$200–$500</div></div>
                </div>
            </section>

            <section class="ldi-section">
                <h2><i class="fa-solid fa-repeat" aria-hidden="true"></i> Rollover &amp; Re-Entry Rules</h2>
                <ul>
                    <li><strong>Non-Winners:</strong> Your ticket automatically stays active for future monthly draws. No new purchase is needed.</li>
                    <li><strong>Previous Winners:</strong> Want to win again? Make a new $10.00000 USDT ZRK purchase to re-enter the next draw.</li>
                    <li>Start stacking your ZRK today and secure your spot in the next draw.</li>
                </ul>
            </section>
        </div>
    </article>
</div>
@endsection
