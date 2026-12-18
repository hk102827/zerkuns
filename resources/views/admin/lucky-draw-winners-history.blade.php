@extends('admin.layout')

@section('title', 'Lucky Draw Winners History')
@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <div class="text-white/70 text-sm uppercase tracking-wider">Lottery Results</div>
            <div class="text-3xl font-extrabold mt-1">Lucky Draw Winners History</div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-white/50 hover:text-white flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl hover:bg-white/10 transition-colors">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
            <div class="text-3xl font-extrabold text-orange-400">{{ number_format($totalWinners) }}</div>
            <div class="text-sm text-white/60 mt-1">Total Winners</div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
            <div class="text-3xl font-extrabold text-green-400">@zrk($totalWinningTokens)</div>
            <div class="text-sm text-white/60 mt-1">Total Winning ZRK Awarded</div>
        </div>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span>🏆</span>
                <span class="font-bold">Winner Records</span>
            </div>
            <span class="text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $draws->total() }} draws</span>
        </div>

        <div class="p-4">
            <form method="GET" action="{{ route('admin.lucky-draw-winners') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs text-white/40 uppercase tracking-wider mb-1">Search User or Draw</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email or draw title..."
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:border-[#F53003]/50">
                </div>
                <div class="min-w-[160px]">
                    <label class="block text-xs text-white/40 uppercase tracking-wider mb-1">Status</label>
                    <select name="status" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#F53003]/50">
                        <option value="" {{ request('status') === '' ? 'selected' : '' }}>All</option>
                        <option value="unopened" {{ request('status') === 'unopened' ? 'selected' : '' }}>Unopened</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    </select>
                </div>
                <button type="submit" class="bg-[#F53003] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#d92a02] transition-colors">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.lucky-draw-winners') }}" class="text-white/50 hover:text-white text-sm px-4 py-2.5">Clear</a>
                @endif
            </form>
        </div>

        <div class="space-y-4 p-4">
            @forelse($draws as $draw)
                <section class="overflow-hidden rounded-2xl border border-white/10 bg-black/10">
                    <header class="flex flex-wrap items-center justify-between gap-3 border-b border-white/5 px-5 py-4">
                        <div>
                            <h3 class="font-bold text-white">{{ $draw->title }}</h3>
                            <div class="mt-1 text-[10px] text-white/45">Draw month: {{ $draw->draw_month }} · {{ $draw->winners->count() }} winner(s)</div>
                        </div>
                        <span class="rounded-full bg-green-400/10 px-2.5 py-1 text-[10px] font-bold text-green-300">{{ ucfirst($draw->status) }}</span>
                    </header>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead><tr class="border-b border-white/5 text-[10px] uppercase text-white/40"><th class="px-5 py-3">#</th><th class="px-2 py-3">Winner</th><th class="px-2 py-3">Email</th><th class="px-2 py-3">Prize</th><th class="px-2 py-3 text-right">Winning ZRK</th><th class="px-2 py-3 text-right">USD Value</th><th class="px-5 py-3 text-right">Won At</th></tr></thead>
                            <tbody>
                                @foreach($draw->winners as $index => $winner)
                                    <tr class="border-t border-white/5 hover:bg-white/5">
                                        <td class="px-5 py-3 text-white/40">{{ $index + 1 }}</td>
                                        <td class="px-2 py-3 font-medium text-white/85">{{ $winner->user->name ?? 'N/A' }} <span class="break-all font-mono text-[10px] text-cyan-200">{{ $winner->user->zrk_address ?? 'N/A' }}</span></td>
                                        <td class="px-2 py-3 text-white/50">{{ $winner->user->email ?? 'N/A' }}</td>
                                        <td class="px-2 py-3 text-yellow-200">{{ $winner->box_title ?: 'Lucky Draw Prize' }}</td>
                                        <td class="px-2 py-3 text-right font-bold text-green-300">@zrk($winner->token_reward ?? 0)</td>
                                        <td class="px-2 py-3 text-right text-white/65">${{ number_format((float) ($winner->prize_amount ?? 0), 5) }}</td>
                                        <td class="px-5 py-3 text-right text-xs text-white/45">{{ $winner->created_at?->format('d M Y, H:i') ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @empty
                <div class="px-5 py-10 text-center text-white/40">No lucky draw winners found.</div>
            @endforelse
        </div>

        @if($draws->hasPages())
        <div class="px-5 py-4 border-t border-white/5">
            {{ $draws->links() }}
        </div>
        @endif
    </div>

    <div class="mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6">
        Admin Panel &mdash; Lucky Draw Winners History
    </div>
@endsection
