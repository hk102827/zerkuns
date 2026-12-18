@extends('admin.layout')

@section('title', 'Lucky Draw Participants History')
@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div><div class="text-white/70 text-sm uppercase tracking-wider">Lucky Draw Participants History</div><div class="text-3xl font-extrabold mt-1">Participant History</div></div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-white/50 hover:text-white flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl hover:bg-white/10 transition-colors"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center"><div class="text-3xl font-extrabold text-yellow-400">{{ number_format($totalParticipants) }}</div><div class="text-sm text-white/60 mt-1">Total Participants</div></div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center"><div class="text-3xl font-extrabold text-green-400">${{ number_format($totalInvested, 5) }}</div><div class="text-sm text-white/60 mt-1">Total Invested Amount</div></div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center"><div class="text-3xl font-extrabold text-orange-400">{{ number_format($totalActiveParticipants) }}</div><div class="text-sm text-white/60 mt-1">Active Participants</div></div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center"><div class="text-3xl font-extrabold text-violet-300">{{ number_format($totalWinners) }}</div><div class="text-sm text-white/60 mt-1">Total Winners</div></div>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between"><div class="flex items-center gap-2"><i class="fas fa-ticket text-yellow-400"></i><span class="font-bold">Lucky Draw Investment Records</span></div><span class="text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $investments->total() }} total</span></div>
        <div class="p-4"><form method="GET" action="{{ route('admin.lucky-draw-participants-history') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[220px]"><label class="block text-xs text-white/40 uppercase tracking-wider mb-1">Search Investor</label><input type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:border-[#F53003]/50"></div>
            <div class="min-w-[160px]"><label class="block text-xs text-white/40 uppercase tracking-wider mb-1">Participant Status</label><select name="status" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#F53003]/50"><option value="">All statuses</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="win" @selected(request('status') === 'win')>Win</option></select></div>
            <button type="submit" class="bg-[#F53003] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#d92a02] transition-colors"><i class="fas fa-filter mr-1"></i> Filter</button>
            @if(request('search') || request('status'))<a href="{{ route('admin.lucky-draw-participants-history') }}" class="text-white/50 hover:text-white text-sm px-4 py-2.5">Clear</a>@endif
        </form></div>
        <div class="overflow-x-auto"><table class="w-full text-sm text-left"><thead><tr class="text-white/40 text-xs uppercase border-t border-white/5"><th class="px-5 py-3">#</th><th class="px-2 py-3">Investor</th><th class="px-2 py-3">ZRK Address</th><th class="px-2 py-3">Email</th><th class="px-2 py-3">Lucky Draw</th><th class="px-2 py-3 text-right">Entry Fee</th><th class="px-2 py-3 text-right">Win Amount</th><th class="px-2 py-3 text-center">Status</th><th class="px-5 py-3 text-right">Joined</th></tr></thead><tbody>
            @forelse($investments as $i => $investment)
                @php
                    $win = $investment->luckyDraw->winners->firstWhere('user_id', $investment->user_id);
                    $isWinner = $win !== null;
                @endphp
                <tr class="border-t border-white/5 hover:bg-white/5 transition-colors"><td class="px-5 py-3 text-white/40">{{ $investments->firstItem() + $i }}</td><td class="px-2 py-3 font-medium text-white">{{ $investment->user->name ?? 'Deleted user' }}</td><td class="break-all px-2 py-3 font-mono text-xs text-cyan-200">{{ $investment->user->zrk_address ?? 'N/A' }}</td><td class="px-2 py-3 text-white/50">{{ $investment->user->email ?? 'N/A' }}</td><td class="px-2 py-3 text-cyan-300">{{ $investment->luckyDraw->title ?? 'N/A' }}</td><td class="px-2 py-3 text-green-400 text-right font-semibold">${{ number_format((float) ($investment->luckyDraw->entry_fee ?? 0), 5) }}</td><td class="px-2 py-3 text-right font-semibold {{ $isWinner ? 'text-yellow-300' : 'text-white/30' }}">@if($isWinner)@zrk($win->token_reward) ZRK @else — @endif</td><td class="px-2 py-3 text-center"><span class="rounded-full px-2 py-1 text-[10px] font-bold {{ $isWinner ? 'bg-green-400/15 text-green-300' : 'bg-cyan-400/10 text-cyan-300' }}">{{ $isWinner ? 'Win' : 'Active' }}</span></td><td class="px-5 py-3 text-white/40 text-right text-xs">{{ $investment->created_at->format('d M, Y H:i') }}</td></tr>
            @empty
                <tr><td colspan="9" class="px-5 py-8 text-center text-white/30">No lucky draw investments found.</td></tr>
            @endforelse
        </tbody></table></div>
        @if($investments->hasPages())<div class="px-5 py-4 border-t border-white/5">{{ $investments->links() }}</div>@endif
    </div>
    <div class="mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6">Admin Panel &mdash; Lucky Draw Participants History</div>
@endsection
