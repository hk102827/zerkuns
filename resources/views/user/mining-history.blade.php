@php $activeNav = 'home'; @endphp
@extends('layouts.user-shell')

@section('content')
<div class="mx-auto max-w-3xl space-y-3 pt-4">
    <header class="rounded-2xl border border-cyan-400/20 bg-gradient-to-br from-cyan-400/10 to-white/5 p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <div class="text-[9px] font-extrabold uppercase tracking-[.15em] text-cyan-200">Mining records</div>
                <h1 class="mt-2 text-xl font-extrabold text-white">Mining Earnings History</h1>
                <p class="mt-1 text-xs text-white/55">Mining earnings are calculated from the exact active rate and elapsed seconds.</p>
            </div>
            <a href="{{ route('user.dashboard') }}" class="shrink-0 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-3 py-2 text-[10px] font-bold text-cyan-200">Dashboard</a>
        </div>
        <div class="mt-4 rounded-xl border border-emerald-300/15 bg-emerald-300/5 p-3">
            <div class="text-[9px] font-bold uppercase tracking-wider text-white/45">Recorded mining earnings</div>
            <div class="mt-1 text-lg font-extrabold text-emerald-200">{{ number_format($totalMined, 5, '.', ',') }} ZRK</div>
        </div>
    </header>

    <section class="space-y-2" aria-label="Mining earnings records">
        @forelse($history as $record)
            <article class="rounded-2xl border border-cyan-400/15 bg-gradient-to-br from-white/[.05] to-white/[.02] p-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-xs font-bold text-white">{{ $record->started_at->format('d M Y, H:i:s') }} — {{ $record->ended_at->format('d M Y, H:i:s') }}</h2>
                        <div class="mt-1 text-[10px] text-white/45">{{ number_format($record->duration_seconds) }} seconds · {{ number_format((float) $record->mining_rate, 5, '.', ',') }} ZRK/sec</div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-extrabold text-emerald-200">+{{ number_format((float) $record->earned_amount, 5, '.', ',') }} ZRK</div>
                        <div class="mt-1 text-[9px] text-white/40">@zrk($record->credited_points) whole ZRK credited</div>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-white/10 bg-white/[.04] px-4 py-10 text-center">
                <i class="fa-solid fa-pickaxe text-2xl text-cyan-300/50"></i>
                <p class="mt-3 text-xs text-white/55">Your mining earnings will appear here after mining starts.</p>
            </div>
        @endforelse
    </section>

    @if($history->hasPages())
        <div>{{ $history->links() }}</div>
    @endif
</div>
@endsection
