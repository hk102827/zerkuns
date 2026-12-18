@php $activeNav='more'; @endphp
@extends('layouts.user-shell')

@section('content')
@php
    $defaultDuration = array_key_first($durationPlans);
    $defaultDurationPlan = $durationPlans[$defaultDuration];
@endphp
<div class="mb-3 flex justify-end">
    <a href="{{ route('user.more.promotion.history') }}" class="inline-flex items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-2.5 text-xs font-bold text-cyan-200 transition hover:bg-cyan-400/15">
        <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> History
    </a>
</div>
<style>
.hidden { display: none; }
.coin-selector { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.coin-btn {
    padding: 12px;
    border-radius: 12px;
    background: linear-gradient(135deg,rgba(255,255,255,.06),rgba(255,255,255,.02));
    border: 1px solid rgba(255,255,255,.08);
    cursor: pointer;
    transition: border-color .2s;
    text-align: center;
}
.coin-btn:hover { border-color: rgba(255,213,77,.3); }
.coin-btn.active {
    border-color: #ffd54d;
    background: linear-gradient(135deg,rgba(255,213,77,.12),rgba(255,213,77,.03));
}
.coin-btn-label { font-size: 12px; font-weight: 700; color: #fff; margin-top: 6px; }
.coin-btn-network { font-size: 9px; color: #8fa0b7; }
.promotion-duration { padding:15px; border:1px solid rgba(40,145,255,.2); border-radius:16px; background:linear-gradient(145deg,rgba(16,35,65,.72),rgba(8,20,38,.78)); }
.duration-plans { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:9px; }
.duration-plan { position:relative; min-width:0; min-height:104px; padding:13px 8px 11px; border:1px solid rgba(104,151,202,.2); border-radius:14px; background:rgba(5,11,24,.52); color:#f5f9ff; text-align:center; cursor:pointer; transition:border-color .18s ease,background .18s ease,transform .18s ease,box-shadow .18s ease; }
.duration-plan:hover { transform:translateY(-2px); border-color:rgba(0,169,255,.42); }
.duration-plan:focus-visible { outline:2px solid #00d9ff; outline-offset:3px; }
.duration-plan.active { border-color:rgba(0,217,255,.72); background:linear-gradient(155deg,rgba(0,169,255,.2),rgba(0,217,255,.07)); box-shadow:0 0 0 1px rgba(0,217,255,.12),0 8px 22px rgba(0,132,255,.12); }
.duration-plan-check { display:grid; width:17px; height:17px; position:absolute; top:8px; right:8px; place-items:center; border:1px solid rgba(141,166,197,.35); border-radius:50%; color:transparent; font-size:8px; }
.duration-plan.active .duration-plan-check { border-color:#00d9ff; background:#00a9ff; color:#04111f; }
.duration-plan-days { margin-top:6px; color:#eff8ff; font-size:13px; font-weight:800; }
.duration-plan-price { margin-top:8px; color:#63eaff; font-size:20px; font-weight:850; line-height:1; }
.duration-plan-period { margin-top:4px; color:#819bb9; font-size:9px; }
.duration-plan-badge { display:inline-block; margin-top:5px; padding:2px 6px; border-radius:999px; background:rgba(0,169,255,.13); color:#8eeeff; font-size:8px; font-weight:800; }
.duration-summary { display:flex; align-items:center; justify-content:space-between; gap:10px; margin-top:11px; padding:10px 12px; border:1px solid rgba(0,169,255,.16); border-radius:11px; background:rgba(5,11,24,.34); color:#8da6c5; font-size:11px; }
.duration-summary strong { color:#e7f8ff; font-size:12px; }
.duration-summary-price { color:#00d9ff !important; font-size:15px !important; font-weight:850; white-space:nowrap; }
.promotion-field-label { display:block; margin-bottom:9px; color:#c2d4e8; font-size:11px; font-weight:750; }
@media(max-width:360px) {
    .promotion-duration { padding:11px; }
    .duration-plans { gap:6px; }
    .duration-plan { min-height:98px; padding:11px 5px 9px; }
    .duration-plan-price { font-size:17px; }
}
.wallet-box {
    background: linear-gradient(135deg,rgba(255,213,77,.08),rgba(255,213,77,.02));
    border: 1px solid rgba(255,213,77,.25);
    border-radius: 14px;
    padding: 14px;
}
.wallet-address {
    font-size: 11px;
    color: #fff;
    word-break: break-all;
    background: rgba(255,213,77,.08);
    border: 1px dashed rgba(255,213,77,.3);
    border-radius: 8px;
    padding: 10px;
    line-height: 1.5;
}
.step { display: none; }
.step.active { display: block; }
.step-header { font-size: 12px; font-weight: 700; color: #ffd54d; text-transform: uppercase; margin-bottom: 12px; }
</style>

<div class="space-y-4 pb-6">
    <div class="rounded-2xl border border-cyan-400/20 bg-gradient-to-r from-blue-500/15 to-cyan-500/10 p-4">
        <div class="flex items-center gap-2 text-cyan-200 font-bold text-sm">
            <i class="fa-solid fa-bullhorn"></i>
            Promote your project
        </div>
        <p class="text-sm text-slate-300 mt-2">
            Select how many days you want your promotion to run. Choose a plan to see its fee before payment.
        </p>
    </div>

    <!-- STEP 1: PROMOTION DETAILS -->
    <div id="step1" class="step active rounded-2xl border border-white/10 bg-white/5 p-4 space-y-3">
        <div class="step-header"><i class="fa-solid fa-pencil mr-2"></i>Step 1: Promotion Details</div>

        <div>
            <label class="block text-xs uppercase tracking-wide text-slate-400 mb-2">Promotion title</label>
            <input type="text" id="promoTitle" class="w-full rounded-xl border border-white/10 bg-slate-950/50 px-3 py-2.5 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-yellow-400" placeholder="My giveaway / referral / profile" required />
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wide text-slate-400 mb-2">Website or link</label>
            <input type="url" id="promoLink" class="w-full rounded-xl border border-white/10 bg-slate-950/50 px-3 py-2.5 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-yellow-400" placeholder="https://example.com" required />
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wide text-slate-400 mb-2">Promotion message</label>
            <textarea id="promoMessage" rows="4" class="w-full rounded-xl border border-white/10 bg-slate-950/50 px-3 py-2.5 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-yellow-400" placeholder="Tell users what they will get." required></textarea>
        </div>

        <div class="promotion-duration">
            <label class="promotion-field-label" id="durationLabel">Choose promotion duration</label>
            <div class="duration-plans" id="durationPlans">
                @foreach($durationPlans as $days => $plan)
                    <button type="button" class="duration-plan {{ $loop->first ? 'active' : '' }}" data-days="{{ $days }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-labelledby="durationLabel" onclick="selectDuration({{ $days }}, this)">
                        <span class="duration-plan-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                        <div class="duration-plan-days">{{ $days }} {{ $days === 1 ? 'Day' : 'Days' }}</div>
                        <div class="duration-plan-price">${{ number_format($plan['price'], 5) }}</div>
                        <div class="duration-plan-period">one-time fee</div>
                        @if($days === 7)<span class="duration-plan-badge">POPULAR</span>@endif
                    </button>
                @endforeach
            </div>
            <div class="duration-summary" aria-live="polite">
                <span>Selected plan <strong id="selectedPlanDays">{{ $defaultDurationPlan['days'] }} {{ $defaultDurationPlan['days'] === 1 ? 'day' : 'days' }}</strong></span>
                <strong class="duration-summary-price" id="selectedPlanPrice">${{ number_format($defaultDurationPlan['price'], 5) }}</strong>
            </div>
        </div>

        <button type="button" onclick="goToStep2()" class="w-full rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 px-4 py-3 text-sm font-bold text-white shadow-lg">
            <i class="fa-solid fa-arrow-right mr-2"></i> Next: Choose Payment
        </button>
    </div>

    <!-- STEP 2: PAYMENT METHOD -->
    <div id="step2" class="step rounded-2xl border border-white/10 bg-white/5 p-4 space-y-3">
        <div class="step-header"><i class="fa-solid fa-coins mr-2"></i>Step 2: Select Coin (<span id="step2Price">$10.00000</span> USD)</div>

        <div class="coin-selector" id="coinGrid">
            @foreach($coins as $code => $coin)
            <button type="button" class="coin-btn {{ $loop->first ? 'active' : '' }}" data-coin="{{ $code }}" onclick="selectCoin('{{ $code }}', this)">
                <div style="font-size: 18px; color: #ffd54d;"><i class="{{ $coin['icon'] }}"></i></div>
                <div class="coin-btn-label">{{ $code }}</div>
                <div class="coin-btn-network">{{ $coin['network'] }}</div>
            </button>
            @endforeach
        </div>

        <!-- Wallet Address -->
        <div class="wallet-box">
            <div style="font-size: 10px; color: #b89e62; font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">
                <i class="fa-solid fa-wallet mr-2"></i>Send To This Address
            </div>
            <div class="wallet-address" id="walletAddr">A unique payment address will appear after you create your invoice.</div>
            <div style="font-size: 11px; color: #ffd54d; margin-top: 8px;">
                <i class="fa-solid fa-circle-info mr-1"></i>PayGate.to will provide the exact amount and network for this invoice.
            </div>
        </div>

        <div id="step2Error" class="hidden rounded-lg bg-red-500/10 border border-red-500/30 p-3 text-sm text-red-300">
            <i class="fa-solid fa-exclamation-circle mr-2"></i>
            <span id="step2ErrorText"></span>
        </div>

        <div class="flex gap-2">
            <button type="button" onclick="goToStep1()" class="flex-1 rounded-xl bg-white/10 border border-white/10 px-4 py-3 text-sm font-bold text-white">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back
            </button>
            <button type="button" onclick="createPromotionPayment(this)" class="flex-1 rounded-xl bg-gradient-to-r from-green-500 to-green-600 px-4 py-3 text-sm font-bold text-white shadow-lg">
                <i class="fa-solid fa-lock mr-2"></i> Create secure payment
            </button>
        </div>
    </div>

    <!-- STEP 3: CONFIRMATION -->
    <div id="step3" class="step rounded-2xl border border-white/10 bg-white/5 p-4 space-y-3">
        <div class="step-header"><i class="fa-solid fa-square-check mr-2"></i>Step 3: Payment status</div>

        <div style="background: rgba(76,175,80,.08); border: 1px solid rgba(76,175,80,.25); border-radius: 12px; padding: 12px;">
            <div style="font-size: 11px; color: #66bb6a; font-weight: 700; margin-bottom: 8px;">Payment Instructions:</div>
            <div style="font-size: 11px; color: #8fa0b7; line-height: 1.6;">
                <div><span style="color: #fff;">Coin:</span> <span id="confCoin">TRX</span> (<span id="confNetwork">TRC20</span>)</div>
                <div><span style="color: #fff;">Send exactly:</span> <span id="confAmount">--</span></div>
                <div><span style="color: #fff;">USD Value:</span> <span id="confUsdValue">$10.00000</span></div>
                <div style="margin-top: 8px; font-size: 10px; color: #ffd54d;"><i class="fa-solid fa-circle-info mr-1"></i>Send only the exact asset and network specified for this payment.</div>
            </div>
        </div>

        <div class="wallet-box">
            <div style="font-size: 10px; color: #b89e62; font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">
                <i class="fa-solid fa-wallet mr-2"></i>Payment address
            </div>
            <div class="wallet-address" id="paymentAddress"></div>
            <button type="button" onclick="copyPromotionAddress()" class="mt-2 rounded-lg border border-yellow-400/30 bg-yellow-400/10 px-3 py-2 text-xs font-bold text-yellow-300">
                <i class="fa-regular fa-copy mr-1"></i>Copy address
            </button>
        </div>

        <div class="rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-slate-300" aria-live="polite">
            Status: <strong id="promotionPaymentStatus" class="text-amber-300">Waiting for payment</strong>
            <p id="promotionStatusNote" class="mt-1 text-xs text-slate-400">Payment is verified automatically. Keep this page open for live updates.</p>
        </div>

        <div id="step3Error" class="hidden rounded-lg bg-red-500/10 border border-red-500/30 p-3 text-sm text-red-300">
            <i class="fa-solid fa-exclamation-circle mr-2"></i>
            <span id="step3ErrorText"></span>
        </div>

        <div class="flex gap-2">
            <button type="button" onclick="window.location.href='{{ route("user.more.promotion") }}'" class="w-full rounded-xl bg-white/10 border border-white/10 px-4 py-3 text-sm font-bold text-white">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back to promotions
            </button>
        </div>
    </div>
</div>

<script>
var durationPlans = @json($durationPlans);
var selectedDuration = {{ $defaultDuration }};
var selectedCoin = @json(array_key_first($coins) ?? 'USDT');
var createdPaymentId = null;
var promotionStatusTimer = null;
var promotionStatusCheckInProgress = false;

function selectDuration(days, el) {
    selectedDuration = days;
    document.querySelectorAll('.duration-plan').forEach(b => {
        b.classList.remove('active');
        b.setAttribute('aria-pressed', 'false');
    });
    el.classList.add('active');
    el.setAttribute('aria-pressed', 'true');
    const plan = durationPlans[selectedDuration];
    document.getElementById('selectedPlanDays').textContent = plan.days + (plan.days === 1 ? ' day' : ' days');
    document.getElementById('selectedPlanPrice').textContent = '$' + Number(plan.price).toFixed(5);
    document.getElementById('step2Price').textContent = Number(plan.price).toFixed(5);
}

function selectCoin(code, el) {
    selectedCoin = code;
    document.querySelectorAll('.coin-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('step2Price').textContent = Number(durationPlans[selectedDuration].price).toFixed(5);
}

function goToStep1() {
    showStep('step1');
}

function goToStep2() {
    if (!document.getElementById('promoTitle').value || !document.getElementById('promoLink').value || !document.getElementById('promoMessage').value) {
        alert('Please fill in all promotion details.');
        return;
    }
    showStep('step2');
}

function showStep(stepId) {
    document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
    document.getElementById(stepId).classList.add('active');
    window.scrollTo(0, 0);
}

async function createPromotionPayment(submitBtn) {
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner animate-spin mr-2"></i> Creating payment...';

    try {
        const createRes = await fetch('{{ route("user.promotion.create-payment") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                title: document.getElementById('promoTitle').value,
                website_link: document.getElementById('promoLink').value,
                message: document.getElementById('promoMessage').value,
                duration_days: selectedDuration,
                coin: selectedCoin,
            })
        });

        const createData = await createRes.json();
        if (!createData.success) {
            throw new Error(createData.message || 'Failed to create promotion');
        }

        const payment = createData.payment;
        createdPaymentId = payment.id;
        document.getElementById('confCoin').textContent = payment.coin;
        document.getElementById('confNetwork').textContent = payment.network;
        document.getElementById('confAmount').textContent = payment.amount + ' ' + payment.coin;
        document.getElementById('confUsdValue').textContent = payment.usd_amount;
        document.getElementById('paymentAddress').textContent = payment.wallet_address;
        document.getElementById('step2Error').classList.add('hidden');
        document.getElementById('step3Error').classList.add('hidden');
        showStep('step3');
        checkPromotionPaymentStatus();
        promotionStatusTimer = setInterval(checkPromotionPaymentStatus, 12000);
    } catch (error) {
        document.getElementById('step2Error').classList.remove('hidden');
        document.getElementById('step2ErrorText').textContent = error.message;
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa-solid fa-lock mr-2"></i> Create secure payment';
    }
}

async function checkPromotionPaymentStatus() {
    if (!createdPaymentId || promotionStatusCheckInProgress) return;
    promotionStatusCheckInProgress = true;

    try {
        const response = await fetch('{{ route("user.crypto.confirm") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ payment_id: createdPaymentId }),
        });
        const result = await response.json();

        if (result.paid) {
            clearInterval(promotionStatusTimer);
            document.getElementById('promotionPaymentStatus').textContent = 'Paid';
            document.getElementById('promotionPaymentStatus').className = 'text-green-400';
            document.getElementById('promotionStatusNote').textContent = result.message;
            setTimeout(() => window.location.href = result.redirect_url || '{{ route("user.more.promotion") }}', 1800);
        } else if (result.success) {
            const status = result.status || 'waiting';
            document.getElementById('promotionPaymentStatus').textContent = status.replace(/_/g, ' ');
            document.getElementById('promotionStatusNote').textContent = result.message;
            if (['failed', 'expired', 'refunded'].indexOf(status) !== -1) {
                clearInterval(promotionStatusTimer);
                document.getElementById('promotionPaymentStatus').className = 'text-red-300';
            }
        } else if (response.status >= 400 && response.status < 500) {
            clearInterval(promotionStatusTimer);
            document.getElementById('promotionPaymentStatus').textContent = 'Unable to verify';
            document.getElementById('promotionPaymentStatus').className = 'text-red-300';
            document.getElementById('promotionStatusNote').textContent = result.message || 'Please contact support with your payment reference.';
        } else if (response.status >= 500) {
            document.getElementById('promotionStatusNote').textContent = 'Payment status service is temporarily unavailable. We will retry automatically.';
        }
    } catch (error) {
        document.getElementById('promotionStatusNote').textContent = 'Unable to refresh right now. We will retry automatically.';
    } finally {
        promotionStatusCheckInProgress = false;
    }
}

async function copyPromotionAddress() {
    try {
        await navigator.clipboard.writeText(document.getElementById('paymentAddress').textContent);
    } catch (error) {
        document.getElementById('promotionStatusNote').textContent = 'Could not copy the address. Please select and copy it manually.';
    }
}

</script>

@endsection
