@php $activeNav='more'; @endphp
@extends('layouts.user-shell')

@section('content')
    <div class="pt-3 space-y-4">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-bold text-white"></h1>
                <p class="mt-1 text-[10px] text-white/50"></p>
            </div>
            <a href="{{ route('user.exchange.history') }}" class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-3 py-2 text-[10px] font-bold text-cyan-200 transition hover:bg-cyan-400/15">
                <i class="fa-solid fa-clock-rotate-left"></i> History
            </a>
        </div>
        <section class="rounded-2xl border border-cyan-400/20 bg-gradient-to-br from-cyan-400/10 to-white/5 p-5">
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-cyan-400/15 text-cyan-300">
                    <i class="fa-solid fa-right-left"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-white">ZRK Exchange</h1>
                    <p class="mt-1 text-xs leading-5 text-white/55">Browse verified exchanger bids for buying and selling ZRK.</p>
                </div>
            </div>
            <div class="mt-5 rounded-xl border border-white/10 bg-black/20 p-4">
                <div class="text-[10px] font-semibold uppercase tracking-wide text-white/40">Your ZRK Address</div>
                <div class="mt-1 flex items-center justify-between gap-3">
                    <span class="break-all font-mono text-sm font-extrabold tracking-wider text-cyan-300">{{ $user->zrk_address }}</span>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $user->zrk_address }}')" class="shrink-0 rounded-lg bg-white/10 px-3 py-2 text-xs font-semibold text-white hover:bg-white/15">
                        <i class="fa-solid fa-copy mr-1"></i> Copy Address
                    </button>
                </div>
                <div class="mt-2 text-xs text-white/45">Balance: <strong class="text-yellow-300">@zrk($user->points) ZRK</strong></div>
            </div>
        </section>

        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('user.token-exchange', ['mode' => 'send']) }}" class="rounded-xl border border-yellow-500/30 bg-yellow-500/15 p-4 text-center text-sm font-semibold text-yellow-300 hover:bg-yellow-500/25">
                <i class="fa-solid fa-paper-plane mb-2 block text-lg"></i>
                Send ZRK
            </a>
            <a href="{{ route('user.token-exchange', ['mode' => 'receive']) }}" class="rounded-xl border border-cyan-400/25 bg-cyan-400/10 p-4 text-center text-sm font-semibold text-cyan-300 hover:bg-cyan-400/20">
                <i class="fa-solid fa-inbox mb-2 block text-lg"></i>
                Receive ZRK
            </a>
        </div>

    </div>
@endsection
