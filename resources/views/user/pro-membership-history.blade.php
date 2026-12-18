@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
    <div class="mx-auto max-w-3xl space-y-3 pt-4">
        <header class="rounded-2xl border border-cyan-400/20 bg-gradient-to-br from-cyan-400/10 to-white/5 p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-[9px] font-extrabold uppercase tracking-[.15em] text-cyan-200">Premium archive</div>
                    <h1 class="mt-2 text-xl font-extrabold text-white">Pro Membership History</h1>
                    <p class="mt-1 text-xs text-white/55">Review plan prices, ZRK purchased, mining bonuses, and expiry details.</p>
                </div>
                <a href="{{ route('user.pro-membership') }}" class="shrink-0 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-3 py-2 text-[10px] font-bold text-cyan-200">Back</a>
            </div>
        </header>
        @forelse($memberships as $membership)
            @php
                $plan = \App\Models\ProMembership::plans()[$membership->plan_id] ?? null;
                $status = $membership->starts_at->isFuture()
                    ? 'Upcoming'
                    : ((!$membership->expires_at || $membership->expires_at->isFuture()) ? 'Active' : 'Expired');
                $statusClass = match ($status) {
                    'Active' => 'bg-green-400/15 text-green-300',
                    'Upcoming' => 'bg-cyan-400/15 text-cyan-300',
                    default => 'bg-white/10 text-white/55',
                };
            @endphp
            <article class="rounded-2xl border border-white/10 bg-white/[.04] p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-white">{{ $plan['name'] ?? 'Pro Plan ' . $membership->plan_id }}</h2>
                        <div class="mt-1 text-[10px] text-white/45">Purchased {{ $membership->created_at->format('d M Y, H:i') }}</div>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-[9px] font-bold {{ $statusClass }}">{{ $status }}</span>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <div class="rounded-xl bg-black/20 p-3">
                        <div class="text-[9px] uppercase text-white/40">Plan price</div>
                        <div class="mt-1 text-xs font-semibold text-cyan-300">${{ number_format($membership->price_paid, 5) }} USDT</div>
                    </div>
                    <div class="rounded-xl bg-black/20 p-3">
                        <div class="text-[9px] uppercase text-white/40">Bought ZRK</div>
                        <div class="mt-1 text-xs font-semibold text-violet-200">@zrk($membership->token_reward) ZRK</div>
                    </div>
                    <div class="rounded-xl bg-black/20 p-3">
                        <div class="text-[9px] uppercase text-white/40">Bonus</div>
                        <div class="mt-1 text-xs font-semibold text-cyan-300">+@zrk($plan['daily_bonus'] ?? 0) ZRK / 24 hours</div>
                        <div class="mt-1 text-[10px] text-white/50">One month auto-mining and rate bonus</div>
                    </div>
                    <div class="rounded-xl bg-black/20 p-3">
                        <div class="text-[9px] uppercase text-white/40">Expires</div>
                        <div class="mt-1 text-[10px] font-semibold text-white/75">{{ $membership->expires_at?->format('d M Y, H:i') ?? 'Lifetime' }}</div>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-white/10 bg-white/[.04] px-4 py-10 text-center">
                <i class="fa-solid fa-crown text-2xl text-cyan-300/50"></i>
                <p class="mt-3 text-xs text-white/55">You have no Pro plan history yet.</p>
            </div>
        @endforelse

        @if($memberships->hasPages())
            <div>{{ $memberships->links() }}</div>
        @endif
    </div>
@endsection
