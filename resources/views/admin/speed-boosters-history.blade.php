@extends('admin.layout')

@section('title', 'Speed Boosters History')
@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <div class="text-white/70 text-sm uppercase tracking-wider">Booster History</div>
            <h1 class="text-3xl font-extrabold mt-1">Speed Boosters</h1>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-white/50 hover:text-white flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl hover:bg-white/10 transition-colors">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> Back to Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <article class="min-w-0 bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
            <div class="text-3xl font-extrabold text-orange-400">{{ number_format($totalSpeedBoosters) }}</div>
            <div class="text-sm text-white/60 mt-1">Speed Boosters Bought</div>
        </article>
        <article class="min-w-0 bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
            <div class="text-3xl font-extrabold text-green-400 break-words">${{ number_format($totalSpeedBoosterRevenue, 5) }}</div>
            <div class="text-sm text-white/60 mt-1">Total Speed Booster Revenue</div>
        </article>
        <article class="min-w-0 bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
            <div class="text-3xl font-extrabold text-cyan-400">@zrk($totalSpeedBoosterTokens)</div>
            <div class="text-sm text-white/60 mt-1">Speed Boosters Bought ZRK</div>
        </article>
    </div>

    <section class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 min-w-0">
                <i class="fas fa-gauge-high text-cyan-400" aria-hidden="true"></i>
                <h2 class="font-bold">Speed Booster Purchase Records</h2>
            </div>
            <span class="shrink-0 text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $speedBoosters->total() }} total</span>
        </div>
        <div class="p-4">
            <form method="GET" action="{{ route('admin.speed-booster-history') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[180px]">
                    <label for="speed-booster-search" class="block text-xs text-white/40 uppercase tracking-wider mb-1">Search User</label>
                    <input id="speed-booster-search" type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..."
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:border-[#F53003]/50">
                </div>
                <button type="submit" class="bg-[#F53003] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#d92a02] transition-colors">
                    <i class="fas fa-filter mr-1" aria-hidden="true"></i> Filter
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.speed-booster-history') }}" class="text-white/50 hover:text-white text-sm px-4 py-2.5">Clear</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="text-white/40 text-xs uppercase border-t border-white/5">
                        <th class="px-5 py-3">#</th>
                        <th class="px-2 py-3">User</th>
                        <th class="px-2 py-3">Email</th>
                        <th class="px-2 py-3">Speed Booster</th>
                        <th class="px-2 py-3 text-center">Mining Bonus</th>
                        <th class="px-2 py-3 text-right">Price</th>
                        <th class="px-5 py-3 text-right">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($speedBoosters as $index => $booster)
                        <tr class="border-t border-white/5 hover:bg-white/5 transition-colors">
                            <td class="px-5 py-3 text-white/40">{{ $speedBoosters->firstItem() + $index }}</td>
                            <td class="px-2 py-3 font-medium">{{ $booster->user->name ?? 'N/A' }}</td>
                            <td class="px-2 py-3 text-white/50">{{ $booster->user->email ?? 'N/A' }}</td>
                            <td class="px-2 py-3 text-white/50">{{ $booster->name }}</td>
                            <td class="px-2 py-3 text-center">
                                        <span class="text-cyan-400 bg-cyan-400/10 px-2 py-0.5 rounded text-xs">{{ \App\Http\Controllers\User\BoostController::BOOSTERS[(int) $booster->boost_id]['multiplier'] ?? 1 }}x · 1 month</span>
                            </td>
                            <td class="px-2 py-3 text-green-400 text-right font-semibold">${{ number_format($booster->purchased_price, 5) }}</td>
                            <td class="px-5 py-3 text-white/40 text-right text-xs">{{ $booster->created_at->format('d M, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-white/30">No speed booster purchases found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($speedBoosters->hasPages())
            <div class="px-5 py-4 border-t border-white/5">{{ $speedBoosters->links() }}</div>
        @endif
    </section>

    <div class="mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6">
        Admin Panel &mdash; Speed Boosters History
    </div>
@endsection
