@extends('admin.layout')

@section('title', 'Paid Promotion Requests')
@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <div class="text-white/70 text-sm uppercase tracking-wider">Marketing Requests</div>
            <div class="text-3xl font-extrabold mt-1">Paid Promotion Requests</div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-white/50 hover:text-white flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl hover:bg-white/10 transition-colors">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
            <div class="text-3xl font-extrabold text-orange-400">{{ number_format($totalRequests) }}</div>
            <div class="text-sm text-white/60 mt-1">Total Requests</div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center">
            <div class="text-3xl font-extrabold text-green-400">${{ number_format($totalRevenue, 5) }}</div>
            <div class="text-sm text-white/60 mt-1">Revenue</div>
        </div>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span>📢</span>
                <span class="font-bold">Paid Promotion Requests</span>
            </div>
            <span class="text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $promotions->total() }} total</span>
        </div>

        <div class="p-4">
            <form method="GET" action="{{ route('admin.paid-promotion-requests') }}" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs text-white/40 uppercase tracking-wider mb-1">Search User or Title</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email or title..."
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:border-[#F53003]/50">
                </div>
                <div class="min-w-[170px]">
                    <label class="block text-xs text-white/40 uppercase tracking-wider mb-1">Status</label>
                    <select name="status" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#F53003]/50">
                        <option value="" {{ request('status') === '' ? 'selected' : '' }}>All</option>
                        <option value="pending_admin_review" {{ request('status') === 'pending_admin_review' ? 'selected' : '' }}>Pending Review</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <button type="submit" class="bg-[#F53003] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#d92a02] transition-colors">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.paid-promotions') }}" class="text-white/50 hover:text-white text-sm px-4 py-2.5">Clear</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="text-white/40 text-xs uppercase border-t border-white/5">
                        <th class="px-5 py-3">#</th>
                        <th class="px-2 py-3">User</th>
                        <th class="px-2 py-3">Title</th>
                        <th class="px-2 py-3">Website</th>
                        <th class="px-2 py-3 text-center">Duration</th>
                        <th class="px-2 py-3 text-right">Price</th>
                        <th class="px-2 py-3 text-center">Status</th>
                        <th class="px-2 py-3 text-center">Action</th>
                        <th class="px-5 py-3 text-right">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promotions as $i => $promo)
                    <tr class="border-t border-white/5 hover:bg-white/5 transition-colors">
                        <td class="px-5 py-3 text-white/40">{{ $promotions->firstItem() + $i }}</td>
                        <td class="px-2 py-3 font-medium">{{ $promo->user->name ?? 'N/A' }}</td>
                        <td class="px-2 py-3 text-white/80">{{ $promo->title ?? 'Untitled' }}</td>
                        <td class="px-2 py-3 text-white/50">
                            @if($promo->website_link)
                                <a href="{{ $promo->website_link }}" target="_blank" rel="noopener" class="text-[#F53003] hover:text-white underline">
                                    {{ Str::limit($promo->website_link, 30) }}
                                </a>
                            @else
                                N/A
                            @endif
                        </td>
                        <td class="px-2 py-3 text-center">{{ $promo->duration_days ?? 1 }} days</td>
                        <td class="px-2 py-3 text-right font-semibold text-green-400">${{ number_format($promo->price_paid, 5) }}</td>
                        <td class="px-2 py-3 text-center">
                            <span class="px-2 py-0.5 rounded text-xs {{ $promo->status === 'active' ? 'bg-green-500/10 text-green-400' : ($promo->status === 'expired' ? 'bg-red-500/10 text-red-400' : 'bg-yellow-500/10 text-yellow-400') }}">
                                {{ str_replace('_', ' ', $promo->status) }}
                            </span>
                        </td>
                        <td class="px-2 py-3 text-center">
                            <a href="{{ route('admin.paid-promotion-requests.show', $promo) }}" class="mr-2 inline-flex rounded-lg bg-cyan-400/10 px-3 py-1.5 text-[10px] font-bold text-cyan-200 hover:bg-cyan-400/20">Details</a>
                            @if(in_array($promo->status, ['pending_admin_review', 'active'], true))
                                <form method="POST" action="{{ route('admin.paid-promotion-requests.complete', $promo) }}" onsubmit="return confirm('Mark this promotion task as complete?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-lg bg-green-400/10 px-3 py-1.5 text-[10px] font-bold text-green-300 hover:bg-green-400/20">Complete</button>
                                </form>
                            @else
                                <span class="text-[10px] text-white/35">{{ $promo->completed_at ? 'Completed ' . $promo->completed_at->format('d M Y, H:i') : '—' }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-right text-white/40 text-xs">{{ $promo->created_at?->format('d M, Y') ?? 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-5 py-8 text-center text-white/30">No promotion requests found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($promotions->hasPages())
        <div class="px-5 py-4 border-t border-white/5">
            {{ $promotions->links() }}
        </div>
        @endif
    </div>

    <div class="mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6">
        Admin Panel &mdash; Paid Promotion Requests
    </div>
@endsection
