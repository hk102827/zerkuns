@extends('admin.layout')

@section('title', 'Exchange History')
@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div><div class="text-white/70 text-sm uppercase tracking-wider">Exchange History</div><div class="text-3xl font-extrabold mt-1">ZRK Transfers</div></div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-white/50 hover:text-white flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl hover:bg-white/10 transition-colors"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center"><div class="text-3xl font-extrabold text-cyan-400">{{ number_format($totalTransfers) }}</div><div class="text-sm text-white/60 mt-1">Total Transfers</div></div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center"><div class="text-3xl font-extrabold text-yellow-400">@zrk($totalTokens)</div><div class="text-sm text-white/60 mt-1">ZRK Exchanged</div></div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center"><div class="text-3xl font-extrabold text-orange-400">{{ number_format($uniqueSenders) }}</div><div class="text-sm text-white/60 mt-1">Unique Senders</div></div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center"><div class="text-3xl font-extrabold text-green-400">{{ number_format($uniqueRecipients) }}</div><div class="text-sm text-white/60 mt-1">Unique Recipients</div></div>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between"><div class="flex items-center gap-2"><i class="fas fa-right-left text-cyan-400"></i><span class="font-bold">ZRK Exchange Records</span></div><span class="text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $transfers->total() }} total</span></div>
        <div class="p-4"><form method="GET" action="{{ route('admin.exchange-history') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[220px]"><label class="block text-xs text-white/40 uppercase tracking-wider mb-1">Search Sender or Recipient</label><input type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:border-[#F53003]/50"></div>
            <button type="submit" class="bg-[#F53003] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#d92a02] transition-colors"><i class="fas fa-filter mr-1"></i> Filter</button>
            @if(request('search'))<a href="{{ route('admin.exchange-history') }}" class="text-white/50 hover:text-white text-sm px-4 py-2.5">Clear</a>@endif
        </form></div>
        <div class="overflow-x-auto"><table class="w-full text-sm text-left"><thead><tr class="text-white/40 text-xs uppercase border-t border-white/5"><th class="px-5 py-3">#</th><th class="px-2 py-3">Sender</th><th class="px-2 py-3">Sender Email</th><th class="px-2 py-3 text-center">Transfer</th><th class="px-2 py-3">Recipient</th><th class="px-2 py-3">Recipient Email</th><th class="px-5 py-3 text-right">Date</th></tr></thead><tbody>
            @forelse($transfers as $i => $transfer)
                <tr class="border-t border-white/5 hover:bg-white/5 transition-colors"><td class="px-5 py-3 text-white/40">{{ $transfers->firstItem() + $i }}</td><td class="px-2 py-3 font-medium text-orange-300"><div>{{ $transfer->sender->name ?? 'Deleted user' }} @if(isset($approvedExchangerUserIds[$transfer->sender_id]))<span class="ml-1 inline-flex rounded-full bg-cyan-400/10 px-2 py-0.5 align-middle text-[10px] font-bold text-cyan-300">Exchanger</span>@endif</div><div class="break-all font-mono text-[10px] text-white/40">Address: {{ $transfer->sender->zrk_address ?? 'N/A' }}</div></td><td class="px-2 py-3 text-white/50">{{ $transfer->sender->email ?? 'N/A' }}</td><td class="px-2 py-3 text-center"><span class="inline-flex items-center gap-2 rounded-full bg-cyan-400/10 px-3 py-1 font-bold text-cyan-300"><i class="fas fa-arrow-right text-xs"></i>@zrk($transfer->amount) ZRK</span></td><td class="px-2 py-3 font-medium text-green-300"><div>{{ $transfer->recipient->name ?? 'Deleted user' }} @if(isset($approvedExchangerUserIds[$transfer->recipient_id]))<span class="ml-1 inline-flex rounded-full bg-cyan-400/10 px-2 py-0.5 align-middle text-[10px] font-bold text-cyan-300">Exchanger</span>@endif</div><div class="break-all font-mono text-[10px] text-white/40">Address: {{ $transfer->recipient->zrk_address ?? 'N/A' }}</div></td><td class="px-2 py-3 text-white/50">{{ $transfer->recipient->email ?? 'N/A' }}</td><td class="px-5 py-3 text-white/40 text-right text-xs">{{ $transfer->created_at->format('d M, Y H:i') }}</td></tr>
            @empty
                <tr><td colspan="7" class="px-5 py-8 text-center text-white/30">No ZRK exchanges found.</td></tr>
            @endforelse
        </tbody></table></div>
        @if($transfers->hasPages())<div class="px-5 py-4 border-t border-white/5">{{ $transfers->links() }}</div>@endif
    </div>
    <div class="mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6">Admin Panel &mdash; Exchange History</div>
@endsection
