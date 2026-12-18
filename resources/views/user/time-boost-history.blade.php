@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
    <div class="mx-auto max-w-3xl space-y-3 pt-4">
        <header class="rounded-2xl border border-cyan-400/20 bg-gradient-to-br from-cyan-400/10 to-white/5 p-5">
            <div class="flex items-start justify-between gap-3">
                <div><div class="text-[9px] font-extrabold uppercase tracking-[.15em] text-cyan-200">Purchase archive</div><h1 class="mt-2 text-xl font-extrabold text-white">Time Plan History</h1><p class="mt-1 text-xs text-white/55">Your purchased time expansion plans, bonuses, and rewards.</p></div>
                <a href="{{ route('user.boost.time') }}" class="shrink-0 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-3 py-2 text-[10px] font-bold text-cyan-200">Back</a>
            </div>
        </header>
        @forelse($boostHistory as $boost)
            @php
                $plan = \App\Http\Controllers\User\BoostController::TIME_BOOSTERS[$boost->boost_id] ?? null;
            @endphp
            <article class="rounded-2xl border border-cyan-400/15 bg-gradient-to-br from-white/[.05] to-white/[.02] p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="text-sm font-bold text-white">{{ $boost->name }}</h2>
                        <div class="mt-1 text-[10px] text-white/45">Purchased {{ $boost->created_at->format('d M Y, H:i') }} · {{ $boost->expires_at && $boost->expires_at->lte(now()) ? 'Expired' : 'Active' }}</div>
                    </div>
                    <span class="shrink-0 rounded-full bg-green-400/15 px-2.5 py-1 text-[9px] font-bold text-green-300">PURCHASED</span>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <div class="rounded-xl bg-black/20 p-3">
                        <div class="text-[9px] uppercase text-white/40">Plan</div>
                        <div class="mt-1 text-xs font-semibold text-cyan-300">{{ $plan['months'] ?? $boost->boost_id }} {{ ($plan['months'] ?? $boost->boost_id) === 1 ? 'month' : 'months' }} auto-mining</div>
                    </div>
                    <div class="rounded-xl bg-black/20 p-3">
                        <div class="text-[9px] uppercase text-white/40">Rate bonus</div>
                        <div class="mt-1 text-xs font-semibold text-cyan-300">2x mining rate for {{ $plan['months'] ?? $boost->boost_id }} {{ ($plan['months'] ?? $boost->boost_id) === 1 ? 'month' : 'months' }}</div>
                    </div>
                    <div class="rounded-xl bg-black/20 p-3">
                        <div class="text-[9px] uppercase text-white/40">Price paid</div>
                        <div class="mt-1 text-xs font-semibold text-cyan-300">${{ number_format((float) $boost->purchased_price, 5) }} USDT</div>
                    </div>
                    <div class="rounded-xl bg-black/20 p-3">
                        <div class="text-[9px] uppercase text-white/40">Bought ZRK</div>
                        <div class="mt-1 text-xs font-semibold text-violet-200">@zrk($boost->token_reward) ZRK</div>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-white/10 bg-white/[.04] px-4 py-10 text-center">
                <i class="fa-solid fa-clock text-2xl text-cyan-300/50"></i>
                <p class="mt-3 text-xs text-white/55">You have no time plan purchase history yet.</p>
            </div>
        @endforelse

        @if($boostHistory->hasPages())
            <div>{{ $boostHistory->links() }}</div>
        @endif
    </div>
@endsection
