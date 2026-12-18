@php $activeNav='more'; @endphp
@extends('layouts.user-shell')

@section('content')
    <div class="pt-6 space-y-4">
        <div class="grid grid-cols-2 gap-2 rounded-xl bg-white/5 p-1">
            <a href="{{ route('user.token-exchange', ['mode' => 'receive']) }}"
               class="rounded-lg px-3 py-2.5 text-center text-xs font-semibold {{ $mode === 'receive' ? 'bg-yellow-500 text-black' : 'text-white/60 hover:text-white' }}">
                <i class="fa-solid fa-inbox mr-1"></i> Receive
            </a>
            <a href="{{ route('user.token-exchange', ['mode' => 'send']) }}"
               class="rounded-lg px-3 py-2.5 text-center text-xs font-semibold {{ $mode === 'send' ? 'bg-yellow-500 text-black' : 'text-white/60 hover:text-white' }}">
                <i class="fa-solid fa-paper-plane mr-1"></i> Send
            </a>
        </div>

        @if(session('success'))
            <div class="rounded-xl border border-green-400/20 bg-green-400/10 p-3 text-xs text-green-300">
                <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-xl border border-red-400/20 bg-red-400/10 p-3 text-xs text-red-300">
                <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $errors->first() }}
            </div>
        @endif

        @if($mode === 'receive')
            <section class="rounded-2xl border border-cyan-400/20 bg-gradient-to-br from-cyan-400/10 to-white/5 p-5 text-center">
                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-cyan-400/15 text-cyan-300">
                    <i class="fa-solid fa-qrcode text-xl"></i>
                </div>
                <h1 class="text-xl font-bold text-white">Receive ZRK</h1>
                <p class="mt-1 text-xs leading-5 text-white/55">Share your unique ZRK address with another user to receive ZRK.</p>
                <div class="mt-5 rounded-xl border border-white/10 bg-black/20 p-4">
                    <div class="text-[10px] font-semibold uppercase tracking-wide text-white/40">Your ZRK Transfer Address</div>
                    <div class="mt-2 break-all font-mono text-xl font-extrabold tracking-wider text-cyan-300">{{ $user->zrk_address }}</div>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $user->zrk_address }}')" class="mt-3 rounded-lg bg-white/10 px-3 py-2 text-xs font-semibold text-white hover:bg-white/15">
                        <i class="fa-solid fa-copy mr-1"></i> Copy Address
                    </button>
                </div>
                <p class="mt-3 text-[10px] leading-4 text-white/40">Use this address for transfers between ZRK accounts on this platform. It is not an on-chain wallet address.</p>
                <div class="mt-4 text-xs text-white/45">Current balance: <strong class="text-yellow-300" data-user-token-balance>@zrk($user->points)</strong> ZRK</div>
            </section>
        @else
            <section class="rounded-2xl border border-yellow-500/25 bg-gradient-to-br from-yellow-500/15 to-white/5 p-5">
                <div class="mb-4 text-center">
                    <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-yellow-400/15 text-yellow-300">
                        <i class="fa-solid fa-paper-plane text-xl"></i>
                    </div>
                    <h1 class="text-xl font-bold text-white">Send ZRK</h1>
                    <p class="mt-1 text-xs leading-5 text-white/55">Enter the recipient's ZRK address and the amount to send.</p>
                </div>
                <form method="POST" action="{{ route('user.token-exchange.send') }}" class="space-y-3">
                    @csrf
                    <label class="block text-xs font-semibold text-white/60">Recipient ZRK Address
                        <input type="text" name="recipient_address" maxlength="42" autocapitalize="off" autocomplete="off" required value="{{ old('recipient_address') }}" class="mt-1 w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 font-mono text-sm text-white outline-none focus:border-yellow-400/50" placeholder="0x...">
                    </label>
                    <label class="block text-xs font-semibold text-white/60">ZRK Amount
                        <input type="number" name="amount" min="1" required value="{{ old('amount') }}" class="mt-1 w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white outline-none focus:border-yellow-400/50" placeholder="Enter amount">
                    </label>
                    <div class="text-right text-[11px] text-white/45">Available: <span class="text-yellow-300" data-user-token-balance>@zrk($user->points)</span> ZRK</div>
                    <button type="submit" class="w-full rounded-xl bg-yellow-500 px-4 py-3 text-sm font-bold text-black hover:bg-yellow-400">
                        <i class="fa-solid fa-paper-plane mr-1"></i> Send ZRK
                    </button>
                </form>
            </section>
        @endif
    </div>
@endsection
