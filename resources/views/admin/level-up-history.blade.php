@extends('admin.layout')

@section('title', 'Monthly Streak History')
@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <div class="text-white/70 text-sm uppercase tracking-wider">User Progress</div>
            <div class="text-3xl font-extrabold mt-1">Monthly Streak History</div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-white/50 hover:text-white flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl hover:bg-white/10 transition-colors">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
            <div class="text-3xl font-extrabold text-orange-400">{{ number_format($totalMonthlyStreakUsers) }}</div>
            <div class="text-sm text-white/60 mt-1">Users Who Completed Monthly Streak</div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
            <div class="text-3xl font-extrabold text-cyan-400">{{ number_format($histories->total()) }}</div>
            <div class="text-sm text-white/60 mt-1">Total Monthly Streak Completions</div>
        </div>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span>📈</span>
                <span class="font-bold">Monthly Streak Completion History</span>
            </div>
            <span class="text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $histories->total() }} total</span>
        </div>

        <div class="p-4">
            <form method="GET" action="{{ route('admin.level-up-history') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs text-white/40 uppercase tracking-wider mb-1">Search User</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..."
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:border-[#F53003]/50">
                </div>
                <button type="submit" class="bg-[#F53003] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#d92a02] transition-colors">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.level-up-history') }}" class="text-white/50 hover:text-white text-sm px-4 py-2.5">Clear</a>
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
                        <th class="px-2 py-3 text-center">Type</th>
                        <th class="px-2 py-3 text-center">Progress</th>
                        <th class="px-5 py-3 text-right">Claimed At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $i => $history)
                    <tr class="border-t border-white/5 hover:bg-white/5 transition-colors">
                        <td class="px-5 py-3 text-white/40">{{ $histories->firstItem() + $i }}</td>
                        <td class="px-2 py-3 font-medium">{{ $history->user->name ?? 'N/A' }}</td>
                        <td class="px-2 py-3 text-white/50">{{ $history->user->email ?? 'N/A' }}</td>
                        <td class="px-2 py-3 text-center text-white/60">
                            {{ $history->claim_type === 'monthly_streak' ? 'Monthly Streak' : 'Historical Level Up' }}
                        </td>
                        <td class="px-2 py-3 text-center">
                            <span class="inline-block bg-green-500/10 text-green-400 px-2.5 py-1 rounded-full text-xs font-semibold">
                                @if($history->claim_type === 'monthly_streak')
                                    +{{ number_format($history->old_level, 5, '.', ',') }} -> +{{ number_format($history->new_level, 5, '.', ',') }} ZRK/sec
                                @else
                                    Level {{ $history->old_level }} -> {{ $history->new_level }}
                                @endif
                            </span>
                        </td>
                        <td class="px-5 py-3 text-white/40 text-right text-xs">{{ $history->claimed_at?->format('d M, Y h:i A') ?? 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-white/30">No monthly streak completions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($histories->hasPages())
        <div class="px-5 py-4 border-t border-white/5">
            {{ $histories->links() }}
        </div>
        @endif
    </div>

    <div class="mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6">
        Admin Panel &mdash; Monthly Streak History
    </div>
@endsection
