@php $activeNav='more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.dp-wrap{width:100%;max-width:940px;margin:6px auto 0;color:#f5f9ff}
.dp-alert{display:flex;align-items:center;gap:10px;margin-bottom:14px;padding:12px 15px;border:1px solid rgba(32,230,160,.24);border-radius:14px;background:rgba(32,230,160,.08);color:#b8ffe5;font-size:12px;line-height:1.5}
.dp-alert p{margin:0}
.dp-alert i{color:#20e6a0}
.dp-hero{position:relative;display:flex;align-items:center;justify-content:space-between;gap:20px;overflow:hidden;padding:clamp(20px,4vw,30px);border:1px solid rgba(0,169,255,.25);border-radius:22px;background:radial-gradient(circle at 85% 0,rgba(0,217,255,.15),transparent 38%),linear-gradient(135deg,#0c2040,#09162b 72%);box-shadow:0 20px 55px rgba(0,0,0,.22)}
.dp-hero:after{position:absolute;right:-46px;bottom:-105px;width:240px;height:240px;border:1px solid rgba(0,217,255,.1);border-radius:50%;content:"";pointer-events:none}
.dp-hero-copy,.dp-provider{position:relative;z-index:1}
.dp-eyebrow{display:flex;align-items:center;gap:8px;color:#71dfff;font-size:9px;font-weight:800;letter-spacing:.16em}
.dp-live-dot{width:7px;height:7px;border-radius:50%;background:#20e6a0;box-shadow:0 0 12px rgba(32,230,160,.7)}
.dp-hero h1{margin:9px 0 5px;color:#f5f9ff;font-size:clamp(22px,4vw,30px);font-weight:800;letter-spacing:-.035em;line-height:1.15}
.dp-hero p{max-width:540px;margin:0;color:#9eb3ce;font-size:12px;line-height:1.65}
.dp-provider{display:flex;flex:0 0 auto;align-items:center;gap:10px;padding:10px 13px;border:1px solid rgba(255,255,255,.1);border-radius:14px;background:rgba(4,12,25,.48)}
.dp-provider-icon{display:grid;width:36px;height:36px;place-items:center;border:1px solid rgba(0,217,255,.22);border-radius:11px;background:rgba(0,169,255,.12);color:#5cddff}
.dp-provider-copy{display:grid;gap:2px}
.dp-provider-copy span:first-child{color:#7992b1;font-size:9px}
.dp-provider-copy strong{color:#edf8ff;font-size:12px}
.dp-layout{display:grid;grid-template-columns:minmax(0,1.08fr) minmax(290px,.92fr);align-items:start;gap:14px;margin-top:14px}
.dp-card{min-width:0;padding:clamp(16px,3vw,22px);border:1px solid rgba(40,145,255,.16);border-radius:20px;background:linear-gradient(145deg,rgba(12,29,53,.96),rgba(7,18,34,.97));box-shadow:0 16px 40px rgba(0,0,0,.16)}
.dp-section-head{display:flex;align-items:center;gap:11px;margin-bottom:17px}
.dp-step{display:grid;width:34px;height:34px;flex:0 0 auto;place-items:center;border:1px solid rgba(0,217,255,.24);border-radius:11px;background:rgba(0,169,255,.1);color:#53d9ff;font-size:11px;font-weight:800}
.dp-section-head h2,.dp-summary-head h2{margin:0;color:#f2f7ff;font-size:14px;font-weight:750}
.dp-section-head p{margin:4px 0 0;color:#8098b7;font-size:10px}
.dp-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
.dp-coin{position:relative;display:flex;min-width:0;min-height:72px;align-items:center;gap:10px;padding:11px;border:1px solid rgba(133,164,203,.14);border-radius:14px;background:rgba(255,255,255,.025);color:inherit;font:inherit;text-align:left;cursor:pointer;transition:background .18s ease,border-color .18s ease,transform .18s ease}
.dp-coin:hover{transform:translateY(-1px);border-color:rgba(0,217,255,.34);background:rgba(0,169,255,.06)}
.dp-coin:focus-visible,.dp-pay-btn:focus-visible,.dp-copy:focus-visible{outline:2px solid #00d9ff;outline-offset:3px}
.dp-coin.active{border-color:rgba(0,217,255,.66);background:linear-gradient(135deg,rgba(0,169,255,.15),rgba(0,217,255,.045));box-shadow:inset 0 0 0 1px rgba(0,217,255,.08)}
.dp-coin-ico{display:grid;width:36px;height:36px;flex:0 0 auto;place-items:center;border:1px solid rgba(255,255,255,.07);border-radius:11px;background:rgba(255,255,255,.055);color:#9eeaff;font-size:15px}
.dp-coin-copy{display:grid;min-width:0;gap:3px}
.dp-coin-code{color:#f5f9ff;font-size:12px;font-weight:800}
.dp-coin-name{overflow:hidden;color:#8198b5;font-size:9px;text-overflow:ellipsis;white-space:nowrap}
.dp-coin-network{margin-left:auto;padding:4px 6px;border:1px solid rgba(255,255,255,.07);border-radius:7px;color:#99aec7;font-size:8px;font-weight:700;white-space:nowrap}
.dp-coin-check{position:absolute;top:6px;right:7px;color:#34d9ff;font-size:9px;opacity:0;transform:scale(.7);transition:opacity .15s ease,transform .15s ease}
.dp-coin.active .dp-coin-check{opacity:1;transform:scale(1)}
.dp-amount{margin-top:21px}
.dp-amount-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:8px}
.dp-amount-head label{color:#c4d2e4;font-size:11px;font-weight:700}
.dp-fixed-tag{padding:4px 8px;border:1px solid rgba(0,217,255,.16);border-radius:999px;background:rgba(0,169,255,.07);color:#76dfff;font-size:8px;font-weight:800;letter-spacing:.06em;text-transform:uppercase}
.dp-input-wrap{display:flex;min-height:54px;align-items:center;gap:10px;padding:0 14px;border:1px solid rgba(133,164,203,.17);border-radius:13px;background:rgba(2,10,22,.55);transition:border-color .18s ease,box-shadow .18s ease}
.dp-input-wrap:focus-within{border-color:rgba(0,217,255,.52);box-shadow:0 0 0 3px rgba(0,169,255,.08)}
.dp-input-wrap .dp-currency{color:#63dcff;font-size:17px;font-weight:800}
.dp-input-wrap input{width:100%;min-width:0;padding:14px 0;border:0;outline:0;background:transparent;color:#fff;font-size:18px;font-weight:800}
.dp-input-wrap input::placeholder{color:#5e738f}
.dp-input-wrap input:read-only{cursor:default}
.dp-usd-tag{padding:5px 8px;border-radius:8px;background:rgba(255,255,255,.06);color:#a4b7ce;font-size:9px;font-weight:800}
.dp-amount-hint{margin:8px 0 0;color:#8298b4;font-size:9px;line-height:1.55}
.dp-pay-btn{display:flex;width:100%;min-height:50px;align-items:center;justify-content:center;gap:9px;margin-top:17px;padding:13px 16px;border:1px solid rgba(88,230,255,.36);border-radius:13px;background:linear-gradient(110deg,#087bff,#00a9ff 55%,#00c8e8);box-shadow:0 10px 28px rgba(0,137,255,.2);color:#031324;font-family:inherit;font-size:12px;font-weight:850;cursor:pointer;transition:filter .18s ease,transform .18s ease,box-shadow .18s ease}
.dp-pay-btn:hover{transform:translateY(-1px);filter:brightness(1.08);box-shadow:0 14px 32px rgba(0,137,255,.28)}
.dp-pay-btn:active{transform:translateY(0)}
.dp-pay-btn:disabled{opacity:.65;cursor:wait;transform:none}
.dp-secure-caption{display:flex;align-items:center;justify-content:center;gap:6px;margin:10px 0 0;color:#7188a5;font-size:9px}
.dp-secure-caption i{color:#20e6a0}
.dp-summary-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
.dp-summary-overline{display:block;margin-bottom:6px;color:#7189a7;font-size:8px;font-weight:800;letter-spacing:.14em}
.dp-summary-head h2{max-width:220px;line-height:1.4}
.dp-status-badge{display:inline-flex;flex:0 0 auto;align-items:center;gap:6px;padding:6px 9px;border:1px solid rgba(0,217,255,.2);border-radius:999px;background:rgba(0,169,255,.07);color:#86e5ff;font-size:8px;font-weight:800}
.dp-status-badge:before{width:6px;height:6px;border-radius:50%;background:currentColor;content:""}
.dp-status-badge.is-paid{border-color:rgba(32,230,160,.3);background:rgba(32,230,160,.12);color:#57ebba}
.dp-status-badge.is-failed{border-color:rgba(255,132,132,.3);background:rgba(255,102,121,.09);color:#ffaaaa}
.dp-total{margin-top:19px;padding:15px;border:1px solid rgba(0,169,255,.16);border-radius:14px;background:radial-gradient(circle at 100% 0,rgba(0,217,255,.08),transparent 40%),rgba(2,10,22,.38)}
.dp-total-label{display:block;color:#8098b5;font-size:9px;font-weight:700}
.dp-total strong{display:block;margin-top:5px;color:#f6fbff;font-size:27px;font-weight:850;letter-spacing:-.04em}
.dp-total small{display:block;margin-top:3px;color:#7189a7;font-size:9px}
.dp-idle{display:flex;min-height:176px;flex-direction:column;align-items:center;justify-content:center;margin-top:13px;padding:20px 14px;border:1px dashed rgba(133,164,203,.18);border-radius:14px;text-align:center}
.dp-idle-icon{display:grid;width:42px;height:42px;place-items:center;border:1px solid rgba(0,217,255,.17);border-radius:14px;background:rgba(0,169,255,.08);color:#5cdbff;font-size:16px}
.dp-idle strong{margin-top:11px;color:#dce9f8;font-size:11px}
.dp-idle p{max-width:225px;margin:5px 0 0;color:#7f95b1;font-size:9px;line-height:1.6}
.dp-idle.is-hidden{display:none}
.dp-payment-instructions.is-hidden{display:none}
.dp-wallet{margin-top:13px;padding:13px;border:1px solid rgba(0,217,255,.2);border-radius:14px;background:linear-gradient(145deg,rgba(0,169,255,.08),rgba(2,10,22,.35))}
.dp-wallet-label{display:flex;align-items:center;gap:7px;margin-bottom:9px;color:#91dcf1;font-size:9px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.dp-wallet-label i{color:#55d9ff}
.dp-wallet-add{min-height:42px;padding:11px;border:1px dashed rgba(93,201,235,.28);border-radius:9px;background:rgba(2,10,22,.42);color:#edf8ff;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:10px;line-height:1.6;overflow-wrap:anywhere;user-select:all}
.dp-copy{display:inline-flex;align-items:center;gap:7px;margin-top:9px;padding:8px 10px;border:1px solid rgba(0,217,255,.2);border-radius:9px;background:rgba(0,169,255,.09);color:#8de7ff;font-size:9px;font-weight:800;cursor:pointer;transition:background .18s ease}
.dp-copy:hover{background:rgba(0,169,255,.16)}
.dp-copy:disabled{display:none}
.dp-retry-btn{display:flex;width:100%;align-items:center;justify-content:center;gap:8px;margin-top:10px;padding:10px;border:1px solid rgba(255,255,255,.11);border-radius:10px;background:rgba(255,255,255,.045);color:#d8e8f8;font-family:inherit;font-size:9px;font-weight:800;cursor:pointer;transition:background .18s ease,border-color .18s ease}
.dp-retry-btn:hover{border-color:rgba(0,217,255,.25);background:rgba(0,169,255,.08)}
.dp-retry-btn.is-hidden{display:none}
.dp-wallet-warn{display:flex;align-items:flex-start;gap:7px;margin-top:10px;color:#d9b891;font-size:8px;line-height:1.5}
.dp-wallet-warn i{margin-top:1px;color:#f7b76b}
.dp-confirm{display:none;margin-top:13px;padding:13px;border:1px solid rgba(133,164,203,.14);border-radius:14px;background:rgba(2,10,22,.4)}
.dp-confirm.show{display:block}
.dp-confirm-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:8px}
.dp-confirm .dc-lbl{color:#91a8c3;font-size:8px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}
.dp-confirm .dc-row{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:7px 0;border-top:1px solid rgba(255,255,255,.055);color:#8198b5;font-size:9px}
.dp-confirm .dc-row b{max-width:65%;color:#e6f0fc;font-size:9px;text-align:right;overflow-wrap:anywhere}
.dp-confirm .dc-status{color:#f5c563;text-transform:capitalize}
.dp-confirm .dc-status.paid{color:#48e2aa}
.dp-confirm .dc-status.failed{color:#ff8585}
.dp-status-note{margin:9px 0 0;color:#8096b1;font-size:9px;line-height:1.55}
.dp-trust{display:flex;align-items:center;justify-content:center;gap:16px;flex-wrap:wrap;margin:13px 0 3px;color:#7086a1;font-size:8px}
.dp-trust span{display:inline-flex;align-items:center;gap:6px}
.dp-trust i{color:#59d6bd}
.tfix{position:fixed;top:14px;left:50%;z-index:9999;width:90%;max-width:340px;padding:11px 15px;border:1px solid rgba(255,255,255,.12);border-radius:12px;font-size:11px;font-weight:650;line-height:1.5;text-align:center;backdrop-filter:blur(12px);transform:translateX(-50%);animation:td .3s ease}
.tfix.suc{background:rgba(9,65,56,.96);color:#a5f5dc;border-color:rgba(32,230,160,.25)}
.tfix.err{background:rgba(91,29,39,.96);color:#ffc0c4;border-color:rgba(255,104,121,.25)}
@keyframes td{from{opacity:0;transform:translateX(-50%) translateY(-8px)}to{opacity:1;transform:translateX(-50%) translateY(0)}}
@media(max-width:760px){.dp-layout{grid-template-columns:1fr}.dp-hero{align-items:flex-start}.dp-provider{align-self:flex-start}.dp-idle{min-height:140px}}
@media(max-width:520px){.dp-wrap{margin-top:2px}.dp-hero{flex-direction:column;gap:15px;padding:19px;border-radius:18px}.dp-provider{padding:8px 10px}.dp-layout{gap:10px;margin-top:10px}.dp-card{padding:15px;border-radius:17px}.dp-grid{gap:7px}.dp-coin{min-height:68px;gap:8px;padding:9px}.dp-coin-ico{width:31px;height:31px;border-radius:9px;font-size:13px}.dp-coin-code{font-size:11px}.dp-coin-name{max-width:80px;font-size:8px}.dp-coin-network{padding:4px 5px;font-size:7px}.dp-total strong{font-size:25px}.dp-trust{gap:9px;font-size:7px}}
@media(max-width:360px){.dp-grid{grid-template-columns:1fr}.dp-coin{min-height:60px}.dp-coin-name{max-width:none}}
@media(prefers-reduced-motion:reduce){.dp-coin,.dp-pay-btn,.dp-copy,.tfix{animation:none;transition:none}}
</style>

<div class="dp-wrap">
    @if(session('success'))
        <div class="dp-alert" role="status">
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <header class="dp-hero">
        <div class="dp-hero-copy">
            <div class="dp-eyebrow"><span class="dp-live-dot" aria-hidden="true"></span> SECURE CHECKOUT</div>
            <h1>Complete your payment</h1>
            <p>Choose a cryptocurrency and network. PayGate.to will generate a unique address and verify your payment automatically.</p>
        </div>
        <div class="dp-provider" aria-label="Payment provider: PayGate.to">
            <span class="dp-provider-icon"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
            <span class="dp-provider-copy"><span>Securely processed by</span><strong>PayGate.to</strong></span>
        </div>
    </header>

    <div class="dp-layout">
        <section class="dp-card" aria-labelledby="paymentMethodTitle">
            <div class="dp-section-head">
                <span class="dp-step" aria-hidden="true">01</span>
                <div>
                    <h2 id="paymentMethodTitle">Choose payment method</h2>
                    <p>Select the asset and network you want to use.</p>
                </div>
            </div>

            <div class="dp-grid" role="group" aria-label="Choose a cryptocurrency">
                @foreach($coins as $code => $coin)
                    <button
                        type="button"
                        class="dp-coin {{ $loop->first ? 'active' : '' }}"
                        data-coin="{{ $code }}"
                        aria-label="Select {{ $coin['name'] }} on {{ $coin['network'] }}"
                        aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                        onclick="selectCoin('{{ $code }}', this)"
                    >
                        <span class="dp-coin-ico"><i class="{{ $coin['icon'] }}" aria-hidden="true"></i></span>
                        <span class="dp-coin-copy">
                            <span class="dp-coin-code">{{ $code }}</span>
                            <span class="dp-coin-name">{{ $coin['name'] }}</span>
                        </span>
                        <span class="dp-coin-network">{{ $coin['network'] }}</span>
                        <span class="dp-coin-check" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                    </button>
                @endforeach
            </div>

            <div class="dp-amount">
                <div class="dp-amount-head">
                    <label for="usdAmount">Payment amount</label>
                    @if(in_array($paymentPurpose, ['collaboration_request', 'boost', 'time_boost', 'pro_membership', 'lucky_draw']))
                        <span class="dp-fixed-tag">Fixed price</span>
                    @else
                        <span class="dp-fixed-tag">USD</span>
                    @endif
                </div>
                <div class="dp-input-wrap">
                    <span class="dp-currency" aria-hidden="true">$</span>
                    <input
                        type="number"
                        id="usdAmount"
                        min="1"
                        step="0.01"
                        placeholder="Enter amount in USD"
                        value="{{ $paymentAmount }}"
                        {{ in_array($paymentPurpose, ['collaboration_request', 'boost', 'time_boost', 'pro_membership', 'lucky_draw']) ? 'readonly' : '' }}
                        aria-describedby="paymentAmountHint"
                    >
                    <span class="dp-usd-tag">USD</span>
                </div>
                <p class="dp-amount-hint" id="paymentAmountHint">
                    @if($paymentPurpose === 'collaboration_request')
                        Your $5.00000 submission fee is fixed. After payment, your request will be sent for review.
                    @elseif(in_array($paymentPurpose, ['boost', 'time_boost', 'pro_membership', 'lucky_draw']))
                        This purchase has a fixed price. The final crypto amount is calculated by PayGate.to.
                    @else
                        The selected amount is charged in the cryptocurrency and network shown in your invoice.
                    @endif
                </p>
            </div>

            <button class="dp-pay-btn" id="payBtn" onclick="createPayment()">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
                <span>Create secure payment</span>
            </button>
            <p class="dp-secure-caption"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Your purchase is activated only after payment verification.</p>
        </section>

        <aside class="dp-card" aria-labelledby="orderSummaryTitle">
            <div class="dp-summary-head">
                <div>
                    <span class="dp-summary-overline">ORDER SUMMARY</span>
                    <h2 id="orderSummaryTitle">{{ $paymentTitle }}</h2>
                </div>
                <span class="dp-status-badge" id="paymentStateBadge">Ready</span>
            </div>
            <div class="dp-total">
                <span class="dp-total-label">Total due</span>
                <strong id="summaryAmount">${{ number_format((float) $paymentAmount, 5) }}</strong>
                <small>USD · converted to your selected crypto</small>
            </div>
            <div class="dp-idle" id="paymentIdle">
                <span class="dp-idle-icon"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
                <strong>Your payment address is not created yet</strong>
                <p>Select a coin, then create an invoice to see the exact amount and address.</p>
            </div>
            <div class="dp-payment-instructions is-hidden" id="paymentInstructions">
                <div class="dp-wallet" id="walletPanel">
                    <div class="dp-wallet-label"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Unique payment address</div>
                    <div class="dp-wallet-add" id="walletAddress" aria-label="PayGate.to address"></div>
                    <button type="button" class="dp-copy" id="copyAddressBtn" onclick="copyPaymentAddress()" disabled>
                        <i class="fa-regular fa-copy" aria-hidden="true"></i> Copy address
                    </button>
                    <div class="dp-wallet-warn">
                        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                        <span>Send only the exact amount of <b id="coinName">{{ array_key_first($coins) ?? 'USDT' }}</b> on <b id="networkName">{{ $coins[array_key_first($coins)]['network'] ?? 'TRC20' }}</b>. Using another coin or network may result in permanent loss.</span>
                    </div>
                </div>
                <div class="dp-confirm" id="confirmBox">
                    <div class="dp-confirm-head">
                        <span class="dc-lbl">Payment status</span>
                        <b class="dc-status" id="cStatus" aria-live="polite">Waiting for payment</b>
                    </div>
                    <div class="dc-row"><span>Network</span><b id="cNetwork">TRC20</b></div>
                    <div class="dc-row"><span>Coin</span><b id="cCoin">TRX</b></div>
                    <div class="dc-row"><span>Send exactly</span><b id="cAmount">0</b></div>
                    <div class="dc-row"><span>USD amount</span><b id="cUsd">$0.00000</b></div>
                    <p class="dp-status-note" id="statusNote" role="status" aria-live="polite">This page checks your payment automatically. Keep it open until the provider confirms the transaction.</p>
                </div>
                <button type="button" class="dp-retry-btn is-hidden" id="retryPaymentBtn" onclick="resetPaymentCheckout()">
                    <i class="fa-solid fa-rotate-right" aria-hidden="true"></i> Create a new payment
                </button>
            </div>
        </aside>
    </div>

    <div class="dp-trust" aria-label="Payment security information">
        <span><i class="fa-solid fa-lock" aria-hidden="true"></i> Encrypted checkout</span>
        <span><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Provider-verified payments</span>
        <span><i class="fa-solid fa-headset" aria-hidden="true"></i> Never share your recovery phrase</span>
    </div>
</div>

<script>
var selectedCoin = @json(array_key_first($coins) ?? 'USDT');
var coins = @json($coins);
var pendingPaymentId = null;
var statusTimer = null;
var statusCheckInProgress = false;
var amountField = document.getElementById('usdAmount');
var amountSummary = document.getElementById('summaryAmount');

amountField.addEventListener('input', function() {
    var amount = parseFloat(amountField.value);
    amountSummary.textContent = Number.isFinite(amount) && amount > 0
        ? '$' + amount.toFixed(5)
        : '$0.00000';
});

function toast(m, tp) {
    var e = document.querySelector('.tfix');
    if (e) e.remove();
    var x = document.createElement('div');
    x.className = 'tfix ' + tp;
    x.textContent = m;
    document.body.appendChild(x);
    setTimeout(function() { if (x.parentNode) x.remove(); }, 4000);
}

function selectCoin(code, el) {
    selectedCoin = code;
    document.querySelectorAll('.dp-coin').forEach(function(c) {
        var isSelected = c === el;
        c.classList.toggle('active', isSelected);
        c.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
    });
    document.getElementById('walletAddress').textContent = 'Create a payment to generate your unique address.';
    document.getElementById('copyAddressBtn').disabled = true;
    document.getElementById('networkName').textContent = coins[code].network;
    document.getElementById('coinName').textContent = code;
}

function resetPaymentCheckout() {
    clearInterval(statusTimer);
    pendingPaymentId = null;
    statusTimer = null;
    document.getElementById('paymentInstructions').classList.add('is-hidden');
    document.getElementById('paymentIdle').classList.remove('is-hidden');
    document.getElementById('paymentStateBadge').textContent = 'Ready';
    document.getElementById('paymentStateBadge').className = 'dp-status-badge';
    document.getElementById('walletAddress').textContent = 'Create a payment to generate your unique address.';
    document.getElementById('copyAddressBtn').disabled = true;
    document.getElementById('confirmBox').classList.remove('show');
    document.getElementById('retryPaymentBtn').classList.add('is-hidden');
    document.getElementById('payBtn').style.display = '';
    document.getElementById('payBtn').disabled = false;
    document.getElementById('payBtn').innerHTML = '<i class="fa-solid fa-lock" aria-hidden="true"></i><span>Create secure payment</span>';
    document.querySelectorAll('.dp-coin').forEach(function(coin) { coin.style.pointerEvents = ''; });
    amountField.disabled = false;
}

async function createPayment() {
    var usd = parseFloat(document.getElementById('usdAmount').value);
    if (!usd || usd < 1) {
        toast('Please enter a valid amount (min $1.00000).', 'err');
        return;
    }
    var btn = document.getElementById('payBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Generating...';
    try {
        var res = await fetch('{{ route("user.crypto.pay") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({
                coin: selectedCoin,
                usd_amount: usd,
                purpose: @json($paymentPurpose),
                purpose_id: @json($paymentPurposeId)
            })
        });
        var data = await res.json();
        if (data.success) {
            pendingPaymentId = data.payment.id;
            document.getElementById('cNetwork').textContent = data.payment.network;
            document.getElementById('cCoin').textContent = data.payment.coin;
            document.getElementById('cAmount').textContent = data.payment.amount + ' ' + data.payment.coin;
            document.getElementById('cUsd').textContent = data.payment.usd_amount;
            amountSummary.textContent = data.payment.usd_amount;
            document.getElementById('walletAddress').textContent = data.payment.wallet_address;
            document.getElementById('copyAddressBtn').disabled = false;
            document.getElementById('paymentIdle').classList.add('is-hidden');
            document.getElementById('paymentInstructions').classList.remove('is-hidden');
            document.getElementById('paymentStateBadge').textContent = 'Awaiting payment';
            document.getElementById('paymentStateBadge').className = 'dp-status-badge';
            document.getElementById('confirmBox').classList.add('show');
            document.getElementById('retryPaymentBtn').classList.add('is-hidden');
            document.getElementById('payBtn').style.display = 'none';
            document.querySelectorAll('.dp-coin').forEach(function(coin) { coin.style.pointerEvents = 'none'; });
            document.getElementById('usdAmount').disabled = true;
            toast('Payment created. Send the exact amount to the address shown.', 'suc');
            checkPaymentStatus();
            statusTimer = setInterval(checkPaymentStatus, 12000);
        } else {
            toast(data.message, 'err');
        }
    } catch (e) {
        toast('Failed to generate payment. Try again.', 'err');
    }
    btn.disabled = false;
    if (!pendingPaymentId) {
        btn.innerHTML = '<i class="fa-solid fa-shield-halved"></i> Create secure payment';
    }
}

async function checkPaymentStatus() {
    if (!pendingPaymentId || statusCheckInProgress) {
        return;
    }
    statusCheckInProgress = true;
    try {
        var res = await fetch('{{ route("user.crypto.confirm") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ payment_id: pendingPaymentId })
        });
        var data = await res.json();
        if (data.paid) {
            clearInterval(statusTimer);
            document.getElementById('cStatus').textContent = 'Paid';
            document.getElementById('cStatus').className = 'dc-status paid';
            document.getElementById('paymentStateBadge').textContent = 'Paid';
            document.getElementById('paymentStateBadge').className = 'dp-status-badge is-paid';
            toast(data.message, 'suc');
            setTimeout(function() { window.location.href = data.redirect_url || '{{ route("user.crypto.history") }}'; }, 1800);
        } else if (data.success) {
            var status = data.status || 'waiting';
            document.getElementById('cStatus').textContent = status.replace(/_/g, ' ');
            document.getElementById('statusNote').textContent = data.message;
            document.getElementById('paymentStateBadge').textContent = status.replace(/_/g, ' ');
            if (['failed', 'expired', 'refunded'].indexOf(status) !== -1) {
                clearInterval(statusTimer);
                document.getElementById('cStatus').className = 'dc-status failed';
                document.getElementById('paymentStateBadge').className = 'dp-status-badge is-failed';
                document.getElementById('retryPaymentBtn').classList.remove('is-hidden');
            }
        } else if (res.status >= 400 && res.status < 500) {
            clearInterval(statusTimer);
            document.getElementById('cStatus').textContent = 'Unable to verify';
            document.getElementById('cStatus').className = 'dc-status failed';
            document.getElementById('paymentStateBadge').textContent = 'Needs attention';
            document.getElementById('paymentStateBadge').className = 'dp-status-badge is-failed';
            document.getElementById('statusNote').textContent = data.message || 'Please contact support with your payment reference.';
            toast(data.message, 'err');
        } else if (res.status >= 500) {
            document.getElementById('statusNote').textContent = 'Payment status service is temporarily unavailable. We will retry automatically.';
        }
    } catch (e) {
        document.getElementById('statusNote').textContent = 'Unable to refresh right now. We will retry automatically.';
    } finally {
        statusCheckInProgress = false;
    }
}

async function copyPaymentAddress() {
    var address = document.getElementById('walletAddress').textContent;
    try {
        await navigator.clipboard.writeText(address);
        toast('Payment address copied.', 'suc');
    } catch (e) {
        toast('Could not copy address. Please select and copy it manually.', 'err');
    }
}
</script>
@endsection
