@php $activeNav='more'; @endphp
@extends('layouts.user-shell')

@section('content')
    <style>
        [data-middle-man-page] > div:first-child > a,
        [data-middle-man-page] form button[type="submit"] {
            display:inline-flex; min-height:44px; align-items:center; justify-content:center; gap:8px;
            border:1px solid rgba(0,217,255,.25); border-radius:12px;
            background:linear-gradient(110deg,#087bff,#00a9ff 66%,#00d9ff);
            color:#041422; font-weight:800; text-decoration:none;
            box-shadow:0 7px 20px rgba(0,132,255,.16); transition:filter .15s ease,transform .15s ease;
        }
        [data-middle-man-page] > div:first-child > a { padding:9px 14px; }
        [data-middle-man-page] form button[type="submit"] { padding:11px 16px; }
        [data-middle-man-page] > div:first-child > a:hover,
        [data-middle-man-page] form button[type="submit"]:hover { filter:brightness(1.08); transform:translateY(-1px); }
        [data-middle-man-page] > div:first-child > a:focus-visible,
        [data-middle-man-page] form button[type="submit"]:focus-visible { outline:2px solid #00d9ff; outline-offset:3px; }
    </style>
    <div class="pt-6 space-y-4" data-middle-man-page>
        <div class="flex items-center justify-between gap-3">
            <h1 class="text-lg font-extrabold text-white"></h1>
            <a href="{{ route('user.traders', ['section' => $section === 'join' ? 'verified' : 'join']) }}" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-3 py-2 text-xs font-bold text-cyan-200 transition hover:border-cyan-300/40 hover:bg-cyan-400/15">
                <i class="fa-solid {{ $section === 'join' ? 'fa-circle-check' : ($application && $application->status === 'approved' ? 'fa-list-check' : 'fa-user-plus') }}" aria-hidden="true"></i>
                {{ $section === 'join' ? 'Verified Traders' : ($application && $application->status === 'approved' ? 'Manage Bids' : 'Become a Trader') }}
            </a>
        </div>

        <section class="rounded-2xl border border-cyan-400/20 bg-gradient-to-br from-cyan-400/10 to-white/5 p-5 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-cyan-400/15 text-cyan-300">
                <i class="fa-solid fa-handshake text-xl"></i>
            </div>
            <h2 class="text-xl font-bold text-white">Traders</h2>
            <p class="mt-2 text-xs leading-5 text-white/55">Browse verified traders, manage your bids, or apply to become a trader.</p>
        </section>

        @if(session('success'))
            <div class="rounded-xl border border-green-400/20 bg-green-400/10 p-3 text-xs text-green-300"><i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="rounded-xl border border-red-400/20 bg-red-400/10 p-3 text-xs text-red-300"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $errors->first() }}</div>
        @endif

        <section data-middle-man-panel="verified" role="tabpanel" @if($section !== 'verified') hidden @endif class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <h2 class="text-sm font-semibold text-white">Verified Traders</h2>
            <p class="mt-1 text-xs leading-5 text-white/50">Choose a verified trader to help coordinate your ZRK transfer.</p>
            <div class="mt-4 space-y-3">
                @forelse($verifiedExchangers as $exchanger)
                    <article class="rounded-xl border border-cyan-400/20 bg-cyan-400/10 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                @if($exchanger->profile_image)
                                    <img src="{{ asset('storage/' . $exchanger->profile_image) }}" alt="{{ $exchanger->full_name }}" class="h-10 w-10 rounded-full border border-cyan-400/30 object-cover">
                                @else
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-cyan-400/20 text-cyan-300"><i class="fa-solid fa-user-shield"></i></div>
                                @endif
                                <div>
                                    <h3 class="text-sm font-bold text-white">{{ $exchanger->full_name }}</h3>
                                    <p class="text-[10px] text-cyan-200/70">{{ $exchanger->user?->name ?? 'Verified member' }}</p>
                                </div>
                            </div>
                            <span class="rounded-full bg-green-400/15 px-2 py-1 text-[9px] font-bold text-green-300"><i class="fa-solid fa-check mr-1"></i>Verified</span>
                        </div>
                        <p class="mt-3 text-xs leading-5 text-white/60">{{ $exchanger->experience }}</p>
                        @if($exchanger->contact_method || $exchanger->availability)
                            <div class="mt-3 flex flex-wrap gap-2 text-[10px] text-white/65">
                                @if($exchanger->contact_method)<span class="rounded-lg bg-black/20 px-2 py-1"><i class="fa-solid fa-comments mr-1 text-cyan-300"></i>{{ $exchanger->contact_method }}</span>@endif
                                @if($exchanger->availability)<span class="rounded-lg bg-black/20 px-2 py-1"><i class="fa-solid fa-clock mr-1 text-cyan-300"></i>{{ $exchanger->availability }}</span>@endif
                            </div>
                        @endif
                        @if($exchanger->activeBids->isNotEmpty())
                            <div class="mt-4 space-y-2 border-t border-white/10 pt-3">
                                <h4 class="text-[10px] font-bold uppercase tracking-wide text-white/45">ZRK exchange offers</h4>
                                @foreach($exchanger->activeBids as $bid)
                                    <div class="flex items-center justify-between gap-3 rounded-lg bg-black/20 px-3 py-2">
                                        <span class="text-[10px] font-bold uppercase {{ $bid->type === 'buy' ? 'text-cyan-300' : 'text-yellow-300' }}">{{ $bid->type }} ZRK</span>
                                        <span class="text-right text-[10px] text-white/70">{{ number_format($bid->min_tokens, 5, '.', ',') }} ZRK · {{ number_format((float) $bid->min_price, 5, '.', ',') }} / ZRK</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="rounded-xl border border-cyan-400/20 bg-cyan-400/10 p-4 text-center">
                        <i class="fa-solid fa-users text-lg text-cyan-300"></i>
                        <p class="mt-2 text-xs text-white/60">No verified exchangers are available yet.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section data-middle-man-panel="join" role="tabpanel" @if($section !== 'join') hidden @endif class="rounded-2xl border border-yellow-500/25 bg-yellow-500/10 p-5">
            @php($pendingApplicationPayment = $application && $application->status === 'awaiting_payment' ? $application->payment : null)
            <div id="middleManCheckout" class="hidden mt-4 space-y-3 rounded-xl border border-yellow-400/20 bg-black/20 p-4">
                <div class="flex items-center justify-between text-xs text-white/65"><span>Network</span><strong id="middleManNetwork" class="text-white"></strong></div>
                <div class="flex items-center justify-between text-xs text-white/65"><span>Send exactly</span><strong id="middleManAmount" class="text-yellow-300"></strong></div>
                <div class="flex items-center justify-between text-xs text-white/65"><span>USD</span><strong id="middleManUsd" class="text-white"></strong></div>
                <div>
                    <div class="mb-2 text-[10px] font-bold uppercase text-white/45">PayGate.to address</div>
                    <div id="middleManWallet" class="break-all rounded-lg border border-white/10 bg-black/30 p-3 text-xs text-white"></div>
                    <button type="button" onclick="copyMiddleManAddress()" class="mt-2 rounded-lg border border-yellow-400/30 bg-yellow-400/10 px-3 py-2 text-xs font-bold text-yellow-300"><i class="fa-regular fa-copy mr-1"></i>Copy address</button>
                </div>
                <div class="rounded-lg border border-white/10 bg-black/20 p-3 text-xs text-white/65" aria-live="polite">
                    Status: <strong id="middleManPaymentStatus" class="text-amber-300">Waiting for payment</strong>
                    <p id="middleManStatusMessage" class="mt-1 text-[10px] text-white/45">Payment is verified automatically. Keep this page open for updates.</p>
                </div>
            </div>
            <div id="middleManPaymentError" class="hidden mt-3 rounded-lg border border-red-400/20 bg-red-400/10 p-3 text-xs text-red-300" aria-live="polite"></div>
            <div id="middleManRetry" class="hidden mt-3">
                <button type="button" onclick="retryMiddleManPayment(this)" class="w-full rounded-xl bg-yellow-500 px-4 py-3 text-sm font-bold text-slate-950 hover:bg-yellow-400"><i class="fa-solid fa-rotate-right mr-1"></i>Retry payment setup</button>
            </div>
            @if($application && $application->status === 'approved')
                <h2 class="text-sm font-semibold text-white">Manage Your Bids</h2>
                <p class="mt-1 text-xs leading-5 text-white/50">Add buying or selling bids with the ZRK and price limits you support.</p>
                <div class="mt-3 rounded-xl border border-cyan-400/20 bg-cyan-400/10 p-3 text-xs text-white/65">
                    <i class="fa-solid fa-circle-info mr-1 text-cyan-300"></i>
                    Registration status: <strong class="text-cyan-200">{{ str_replace('_', ' ', ucfirst($application->status)) }}</strong>
                </div>
                <form method="POST" action="{{ route('user.exchanger.bids.store') }}" class="mt-4 space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-2">
                        <label class="rounded-xl border border-white/10 bg-black/20 p-3 text-xs text-white/70"><input type="radio" name="type" value="buy" checked class="mr-2 accent-cyan-400"> Buying bid</label>
                        <label class="rounded-xl border border-white/10 bg-black/20 p-3 text-xs text-white/70"><input type="radio" name="type" value="sell" class="mr-2 accent-yellow-400"> Selling bid</label>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input name="min_tokens" type="number" min="1" required placeholder="Minimum ZRK" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white placeholder:text-white/35 outline-none focus:border-cyan-400/50">
                        <input name="max_tokens" type="number" min="1" required placeholder="Maximum ZRK" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white placeholder:text-white/35 outline-none focus:border-cyan-400/50">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input name="min_price" type="number" min="0.00000001" step="0.00000001" required placeholder="Minimum price / ZRK" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white placeholder:text-white/35 outline-none focus:border-cyan-400/50">
                        <input name="max_price" type="number" min="0.00000001" step="0.00000001" required placeholder="Maximum price / ZRK" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white placeholder:text-white/35 outline-none focus:border-cyan-400/50">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-cyan-400 px-4 py-3 text-sm font-bold text-slate-950 hover:bg-cyan-300"><i class="fa-solid fa-plus mr-1"></i> Add Bid</button>
                </form>
                <div class="mt-5 space-y-2">
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-white/55">Your active bids</h3>
                    @forelse($bids as $bid)
                        <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                            <div class="flex items-center justify-between gap-2">
                                <strong class="text-xs uppercase {{ $bid->type === 'buy' ? 'text-cyan-300' : 'text-yellow-300' }}">{{ $bid->type }}</strong>
                                <span class="text-[10px] text-green-300">{{ ucfirst($bid->status) }}</span>
                            </div>
                            <div class="mt-2 text-[11px] text-white/65">{{ number_format($bid->min_tokens, 5, '.', ',') }} - {{ number_format($bid->max_tokens, 5, '.', ',') }} ZRK</div>
                            <div class="mt-1 text-[11px] text-white/65">Price: {{ number_format((float) $bid->min_price, 5, '.', ',') }} - {{ number_format((float) $bid->max_price, 5, '.', ',') }} per ZRK</div>
                        </div>
                    @empty
                        <p class="rounded-xl border border-white/10 bg-black/20 p-3 text-xs text-white/50">You have not added any bids yet.</p>
                    @endforelse
                </div>
            @elseif($application && $application->status === 'pending_admin_review')
                <h2 class="text-sm font-semibold text-white">Application Under Review</h2>
                <p class="mt-2 text-xs leading-5 text-white/60">Your exchanger request has been submitted and is waiting for admin approval. Exchanger offers will be available after approval.</p>
                <div class="mt-4 inline-flex items-center gap-2 rounded-full bg-yellow-400/10 px-3 py-2 text-xs font-bold text-yellow-200"><i class="fa-solid fa-clock" aria-hidden="true"></i>{{ str_replace('_', ' ', ucfirst($application->status)) }}</div>
            @elseif($application && $application->status === 'awaiting_payment')
                <h2 class="text-sm font-semibold text-white">Complete Registration Payment</h2>
                <p class="mt-2 text-xs leading-5 text-white/60">Your application is saved. Pay the $5.00000 fee to submit it for admin review.</p>
            @else
            <h2 class="text-sm font-semibold text-white">Be an Exchanger</h2>
            <p class="mt-1 text-xs leading-5 text-white/50">Fill in your details and submit the one-time $5.00000 registration fee.</p>
            <form id="middleManApplicationForm" method="POST" action="{{ route('user.exchanger.apply') }}" enctype="multipart/form-data" onsubmit="submitMiddleManApplication(event)" class="mt-4 space-y-3">
                @csrf
                <input name="full_name" value="{{ old('full_name') }}" required maxlength="100" placeholder="Full name" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white placeholder:text-white/35 outline-none focus:border-yellow-400/50">
                <input name="phone" value="{{ old('phone') }}" required maxlength="30" placeholder="Phone / WhatsApp number" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white placeholder:text-white/35 outline-none focus:border-yellow-400/50">
                <input name="cnic_number" value="{{ old('cnic_number') }}" required maxlength="30" placeholder="CNIC number" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white placeholder:text-white/35 outline-none focus:border-yellow-400/50">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <label class="block rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white/60">User photo
                        <input name="profile_image" type="file" accept="image/jpeg,image/png,image/webp" required class="mt-2 block w-full text-xs text-white/55 file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-3 file:py-2 file:text-xs file:font-bold file:text-slate-950">
                        <span class="mt-1 block text-[10px] text-white/40">Clear photo of you · JPG, PNG or WEBP · maximum 5 MB</span>
                    </label>
                    <label class="block rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white/60">CNIC front
                        <input name="cnic_front_image" type="file" accept="image/jpeg,image/png,image/webp" required class="mt-2 block w-full text-xs text-white/55 file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-3 file:py-2 file:text-xs file:font-bold file:text-slate-950">
                        <span class="mt-1 block text-[10px] text-white/40">Full front side, readable · JPG, PNG or WEBP · maximum 5 MB</span>
                    </label>
                    <label class="block rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white/60">CNIC back
                        <input name="cnic_back_image" type="file" accept="image/jpeg,image/png,image/webp" required class="mt-2 block w-full text-xs text-white/55 file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-3 file:py-2 file:text-xs file:font-bold file:text-slate-950">
                        <span class="mt-1 block text-[10px] text-white/40">Full back side, readable · JPG, PNG or WEBP · maximum 5 MB</span>
                    </label>
                    <label class="block rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white/60">Selfie holding your CNIC
                        <input name="selfie_with_cnic_image" type="file" accept="image/jpeg,image/png,image/webp" required class="mt-2 block w-full text-xs text-white/55 file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-3 file:py-2 file:text-xs file:font-bold file:text-slate-950">
                        <span class="mt-1 block text-[10px] text-white/40">Your face and CNIC must both be visible · JPG, PNG or WEBP · maximum 5 MB</span>
                    </label>
                </div>
                <p class="rounded-lg border border-cyan-400/10 bg-cyan-400/5 px-3 py-2 text-[10px] leading-4 text-white/45">CNIC photos and selfie are stored privately and are only available to authorized administrators for application review.</p>
                {{-- Legacy single-image field is kept in storage for existing applications. --}}
                <span class="sr-only">Legacy CNIC image uploads are no longer used for new applications.</span>
                <div class="rounded-xl border border-yellow-500/20 bg-black/20 p-3 text-xs text-white/60">
                    <div class="flex items-center justify-between"><span>Registration fee</span><strong class="text-yellow-300">$5.00000 USD</strong></div>
                    <select name="coin" id="middleManCoin" required class="mt-3 w-full rounded-lg border border-white/10 bg-slate-900 px-3 py-2.5 text-sm text-white outline-none">
                        @foreach($coins as $coin => $details)<option value="{{ $coin }}" @selected(old('coin', 'USDT') === $coin)>{{ $details['name'] }} ({{ $details['network'] }})</option>@endforeach
                    </select>
                </div>
                <label class="flex items-start gap-2 text-xs text-white/55"><input type="checkbox" name="terms" value="1" required class="mt-0.5 accent-yellow-400"> I confirm my details are correct and understand the $5.00000 fee must be paid before review.</label>
                <button type="submit" class="w-full rounded-xl bg-yellow-500 px-4 py-3 text-sm font-bold text-slate-950 hover:bg-yellow-400"><i class="fa-solid fa-lock mr-1"></i> Continue to secure payment</button>
            </form>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        let middleManApplicationId = @json($application?->id);
        let middleManPaymentId = null;
        let middleManStatusTimer = null;
        let middleManStatusCheckInProgress = false;
        const canRetryMiddleManPayment = @json($canRetryPayment);
        const existingMiddleManPayment = @json($existingPayment);

        function showMiddleManPayment(payment) {
            middleManPaymentId = payment.id;
            document.getElementById('middleManNetwork').textContent = payment.coin + ' / ' + payment.network;
            document.getElementById('middleManAmount').textContent = payment.amount + ' ' + payment.coin;
            document.getElementById('middleManUsd').textContent = payment.usd_amount;
            document.getElementById('middleManWallet').textContent = payment.wallet_address;
            document.getElementById('middleManCheckout').classList.remove('hidden');
            document.getElementById('middleManRetry').classList.add('hidden');
            document.getElementById('middleManPaymentError').classList.add('hidden');
            document.getElementById('middleManApplicationForm')?.classList.add('hidden');
            checkMiddleManPaymentStatus();
            middleManStatusTimer = setInterval(checkMiddleManPaymentStatus, 12000);
        }

        async function submitMiddleManApplication(event) {
            event.preventDefault();
            const form = event.currentTarget;
            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            button.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Creating payment...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: new FormData(form),
                });
                const result = await response.json();
                if (!result.success) {
                    if (result.application_id) {
                        middleManApplicationId = result.application_id;
                        document.getElementById('middleManApplicationForm').classList.add('hidden');
                        document.getElementById('middleManRetry').classList.remove('hidden');
                    }
                    throw new Error(result.message || 'Could not create payment.');
                }

                middleManApplicationId = result.application_id;
                showMiddleManPayment(result.payment);
            } catch (error) {
                const errorBox = document.getElementById('middleManPaymentError');
                errorBox.textContent = error.message || 'Could not create payment.';
                errorBox.classList.remove('hidden');
            } finally {
                button.disabled = false;
                button.innerHTML = '<i class="fa-solid fa-lock mr-1"></i> Continue to secure payment';
            }
        }

        async function retryMiddleManPayment(button) {
            if (!middleManApplicationId) return;
            button.disabled = true;
            button.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Retrying...';
            try {
                const url = @json(route('user.exchanger.payment.retry', ['application' => '__application__']))
                    .replace('__application__', encodeURIComponent(middleManApplicationId));
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                });
                const result = await response.json();
                if (!result.success) throw new Error(result.message || 'Could not retry payment.');
                showMiddleManPayment(result.payment);
            } catch (error) {
                const errorBox = document.getElementById('middleManPaymentError');
                errorBox.textContent = error.message || 'Could not retry payment.';
                errorBox.classList.remove('hidden');
            } finally {
                button.disabled = false;
                button.innerHTML = '<i class="fa-solid fa-rotate-right mr-1"></i>Retry payment setup';
            }
        }

        async function checkMiddleManPaymentStatus() {
            if (!middleManPaymentId || middleManStatusCheckInProgress) return;
            middleManStatusCheckInProgress = true;
            try {
                const response = await fetch(@json(route('user.crypto.confirm')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ payment_id: middleManPaymentId }),
                });
                const result = await response.json();
                if (result.paid) {
                    clearInterval(middleManStatusTimer);
                    document.getElementById('middleManPaymentStatus').textContent = 'Paid';
                    document.getElementById('middleManPaymentStatus').className = 'text-green-400';
                    document.getElementById('middleManStatusMessage').textContent = result.message;
                    setTimeout(() => window.location.href = result.redirect_url || @json(route('user.traders', ['section' => 'join'])), 1800);
                } else if (result.success) {
                    const status = result.status || 'waiting';
                    document.getElementById('middleManPaymentStatus').textContent = status.replace(/_/g, ' ');
                    document.getElementById('middleManStatusMessage').textContent = result.message;
                    if (['failed', 'expired', 'refunded'].includes(status)) {
                        clearInterval(middleManStatusTimer);
                        document.getElementById('middleManPaymentStatus').className = 'text-red-300';
                        document.getElementById('middleManRetry').classList.remove('hidden');
                    }
                } else if (response.status >= 400 && response.status < 500) {
                    clearInterval(middleManStatusTimer);
                    document.getElementById('middleManPaymentStatus').textContent = 'Unable to verify';
                    document.getElementById('middleManStatusMessage').textContent = result.message || 'Please contact support.';
                } else if (response.status >= 500) {
                    document.getElementById('middleManStatusMessage').textContent = 'Status service unavailable. We will retry automatically.';
                }
            } catch (error) {
                document.getElementById('middleManStatusMessage').textContent = 'Unable to refresh right now. We will retry automatically.';
            } finally {
                middleManStatusCheckInProgress = false;
            }
        }

        async function copyMiddleManAddress() {
            try {
                await navigator.clipboard.writeText(document.getElementById('middleManWallet').textContent);
            } catch (error) {
                document.getElementById('middleManPaymentError').textContent = 'Could not copy address. Please select and copy it manually.';
                document.getElementById('middleManPaymentError').classList.remove('hidden');
            }
        }

        if (existingMiddleManPayment) showMiddleManPayment(existingMiddleManPayment);
        else if (canRetryMiddleManPayment) {
            document.getElementById('middleManRetry').classList.remove('hidden');
        }

        document.querySelectorAll('[data-middle-man-tab]').forEach((tab) => {
            tab.addEventListener('click', () => {
                const selected = tab.dataset.middleManTab;

                document.querySelectorAll('[data-middle-man-tab]').forEach((item) => {
                    const active = item === tab;
                    item.setAttribute('aria-selected', active ? 'true' : 'false');
                    item.classList.toggle('bg-cyan-400', active);
                    item.classList.toggle('text-slate-950', active);
                    item.classList.toggle('font-bold', active);
                    item.classList.toggle('text-white/60', !active);
                    item.classList.toggle('font-semibold', !active);
                });

                document.querySelectorAll('[data-middle-man-panel]').forEach((panel) => {
                    panel.hidden = panel.dataset.middleManPanel !== selected;
                });
            });
        });
    </script>
@endpush
