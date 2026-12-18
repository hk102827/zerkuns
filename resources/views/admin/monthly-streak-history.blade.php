@extends('admin.layout')

@section('title', 'Monthly Streak History')
@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <div class="text-white/70 text-sm uppercase tracking-wider">User Progress</div>
            <h1 class="text-3xl font-extrabold mt-1">Monthly Streak History</h1>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-white/50 hover:text-white flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl hover:bg-white/10 transition-colors">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> Back to Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 mb-6">
        <article class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
            <div class="text-3xl font-extrabold text-orange-400">{{ number_format($totalMonthlyStreaks) }}</div>
            <div class="text-sm text-white/60 mt-1">Total Claimed Monthly Streaks</div>
        </article>
        <article class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
            <div class="text-3xl font-extrabold text-cyan-400">{{ number_format($totalMonthlyStreakUsers) }}</div>
            <div class="text-sm text-white/60 mt-1">Users Who Completed Monthly Streak</div>
        </article>
    </div>

    <section class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2"><i class="fas fa-calendar-check text-orange-300" aria-hidden="true"></i><h2 class="font-bold">Monthly Streak Completion History</h2></div>
            <span class="shrink-0 text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $histories->total() }} records</span>
        </div>
        <div class="p-4">
            <form method="GET" action="{{ route('admin.level-up-history') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[190px]">
                    <label for="monthly-search" class="block text-xs text-white/40 uppercase tracking-wider mb-1">Search user</label>
                    <input id="monthly-search" type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:border-[#F53003]/50">
                </div>
                <div>
                    <label for="monthly-from" class="block text-xs text-white/40 uppercase tracking-wider mb-1">Claim date from</label>
                    <input id="monthly-from" type="date" name="from" value="{{ request('from') }}" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="monthly-to" class="block text-xs text-white/40 uppercase tracking-wider mb-1">Claim date to</label>
                    <input id="monthly-to" type="date" name="to" value="{{ request('to') }}" class="bg-white/5 border border-white/10 rounded-xl px-3 py-2.5 text-sm text-white">
                </div>
                <button type="submit" class="bg-[#F53003] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#d92a02] transition-colors"><i class="fas fa-filter mr-1" aria-hidden="true"></i> Filter</button>
                @if(request('search') || request('from') || request('to'))
                    <a href="{{ route('admin.level-up-history') }}" class="text-white/50 hover:text-white text-sm px-3 py-2.5">Clear</a>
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
                        <th class="px-2 py-3 text-center">Mining progression</th>
                        <th class="px-5 py-3 text-right">Claim date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $index => $history)
                        <tr class="border-t border-white/5 hover:bg-white/5 transition-colors">
                            <td class="px-5 py-3 text-white/40">{{ $histories->firstItem() + $index }}</td>
                            <td class="px-2 py-3 font-medium">{{ $history->user->name ?? 'Deleted user' }}</td>
                            <td class="px-2 py-3 text-white/50">{{ $history->user->email ?? 'N/A' }}</td>
                            <td class="px-2 py-3 text-center"><span class="rounded-full bg-orange-400/10 px-2.5 py-1 text-xs font-semibold text-orange-300">+{{ number_format($history->old_level, 5, '.', ',') }} → +{{ number_format($history->new_level, 5, '.', ',') }} ZRK/sec</span></td>
                            <td class="px-5 py-3 text-right text-xs text-white/45">{{ $history->claimed_at?->format('d M Y') ?? 'N/A' }} · {{ $history->claimed_at?->format('H:i') ?? '' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-white/35">No monthly streak completions found for this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($histories->hasPages())
            <div class="px-5 py-4 border-t border-white/5">{{ $histories->links() }}</div>
        @endif
    </section>
@endsection
