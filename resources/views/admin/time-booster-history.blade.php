@extends('admin.layout')

@section('title', 'Time Booster History')
@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <div class="text-white/70 text-sm uppercase tracking-wider">Time Booster History</div>
            <div class="text-3xl font-extrabold mt-1">Auto Mining Plans</div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-white/50 hover:text-white flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl hover:bg-white/10 transition-colors">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <div class="text-3xl font-extrabold text-blue-400">{{ number_format($totalTimeBoosters) }}</div>
                    <div class="text-sm text-white/60 mt-1">Total Time Boosters Bought</div>
                </div>
                <i class="fas fa-clock text-blue-400/70 text-2xl" aria-hidden="true"></i>
            </div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <div class="text-3xl font-extrabold text-green-400 break-words">${{ number_format($totalRevenue, 5) }}</div>
                    <div class="text-sm text-white/60 mt-1">Total Spent on Time Boosters</div>
                </div>
                <i class="fas fa-dollar-sign text-green-400/70 text-2xl" aria-hidden="true"></i>
            </div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <div class="text-3xl font-extrabold text-cyan-400">@zrk($totalTimeBoosterTokens)</div>
                    <div class="text-sm text-white/60 mt-1">Time Boosters Bought ZRK</div>
                </div>
                <i class="fas fa-users text-cyan-400/70 text-2xl" aria-hidden="true"></i>
            </div>
        </div>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
            <div class="flex items-center gap-2"><i class="fas fa-clock text-blue-400"></i><span class="font-bold">Time Booster Records</span></div>
            <span class="text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $timeBoosters->total() }} total</span>
        </div>
        <div class="p-4">
            <form method="GET" action="{{ route('admin.time-booster-history') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs text-white/40 uppercase tracking-wider mb-1">Search User</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:border-[#F53003]/50">
                </div>
                <div class="min-w-[190px]">
                    <label class="block text-xs text-white/40 uppercase tracking-wider mb-1">Plan</label>
                    <select name="plan" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#F53003]/50">
                        <option value="">All plans</option>
                        @foreach($plans as $plan)<option value="{{ $plan }}" @selected(request('plan') === $plan)>{{ $plan }}</option>@endforeach
                    </select>
                </div>
                <button type="submit" class="bg-[#F53003] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#d92a02] transition-colors"><i class="fas fa-filter mr-1"></i> Filter</button>
                @if(request('search') || request('plan'))<a href="{{ route('admin.time-booster-history') }}" class="text-white/50 hover:text-white text-sm px-4 py-2.5">Clear</a>@endif
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead><tr class="text-white/40 text-xs uppercase border-t border-white/5"><th class="px-5 py-3">#</th><th class="px-2 py-3">User</th><th class="px-2 py-3">Email</th><th class="px-2 py-3">Plan</th><th class="px-2 py-3">Benefit</th><th class="px-2 py-3 text-right">Price</th><th class="px-5 py-3 text-right">Date</th></tr></thead>
                <tbody>
                    @forelse($timeBoosters as $i => $booster)
                        <tr class="border-t border-white/5 hover:bg-white/5 transition-colors">
                            <td class="px-5 py-3 text-white/40">{{ $timeBoosters->firstItem() + $i }}</td>
                            <td class="px-2 py-3 font-medium">{{ $booster->user->name ?? 'N/A' }}</td>
                            <td class="px-2 py-3 text-white/50">{{ $booster->user->email ?? 'N/A' }}</td>
                            <td class="px-2 py-3 text-blue-300">{{ $booster->name }}</td>
                            <td class="px-2 py-3 text-white/50 max-w-xs">{{ \App\Http\Controllers\User\BoostController::TIME_BOOSTERS[(int) $booster->boost_id]['desc'] ?? $booster->description }}</td>
                            <td class="px-2 py-3 text-green-400 text-right font-semibold">${{ number_format($booster->purchased_price, 5) }}</td>
                            <td class="px-5 py-3 text-white/40 text-right text-xs">{{ $booster->created_at->format('d M, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-white/30">No time booster purchases found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($timeBoosters->hasPages())<div class="px-5 py-4 border-t border-white/5">{{ $timeBoosters->links() }}</div>@endif
    </div>

    <div class="mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6">Admin Panel &mdash; Time Booster History</div>
@endsection
