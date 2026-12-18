@extends('admin.layout')

@section('title', 'Paid Promotion History')
@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="text-white/70 text-sm uppercase tracking-wider">Completed Marketing Tasks</div>
            <h1 class="mt-1 text-3xl font-extrabold">Paid Promotion History</h1>
        </div>
        <a href="{{ route('admin.paid-promotion-requests') }}" class="flex items-center gap-2 rounded-xl bg-white/5 px-4 py-2 text-sm text-white/60 hover:bg-white/10 hover:text-white"><i class="fas fa-arrow-left" aria-hidden="true"></i> Promotion Requests</a>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <article class="rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
            <div class="text-3xl font-extrabold text-cyan-300">{{ number_format($totalCompletedTasks) }}</div>
            <div class="mt-1 text-sm text-white/60">Total Completed Tasks</div>
        </article>
        <article class="rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
            <div class="text-3xl font-extrabold text-green-300">${{ number_format((float) $totalCompletedRevenue, 5) }}</div>
            <div class="mt-1 text-sm text-white/60">Total Revenue</div>
        </article>
    </div>

    <section class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
        <div class="flex items-center justify-between gap-3 border-b border-white/5 px-5 py-4">
            <div class="flex items-center gap-2"><i class="fas fa-clock-rotate-left text-cyan-300" aria-hidden="true"></i><h2 class="font-bold">Completed Promotion Requests</h2></div>
            <span class="rounded-full bg-white/5 px-2 py-1 text-xs text-white/45">{{ $promotions->total() }} total</span>
        </div>
        <form method="GET" action="{{ route('admin.paid-promotion-history') }}" class="flex flex-wrap items-end gap-3 p-4">
            <div class="min-w-[220px] flex-1">
                <label for="promotion-history-search" class="mb-1 block text-xs uppercase tracking-wider text-white/40">Search user or promotion</label>
                <input id="promotion-history-search" type="text" name="search" value="{{ request('search') }}" placeholder="Name, email or title..." class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-white/30 focus:border-[#F53003]/50 focus:outline-none">
            </div>
            <button type="submit" class="rounded-xl bg-[#F53003] px-5 py-2.5 text-sm font-semibold text-white"><i class="fas fa-search mr-1" aria-hidden="true"></i> Search</button>
            @if(request('search'))<a href="{{ route('admin.paid-promotion-history') }}" class="px-3 py-2.5 text-sm text-white/50 hover:text-white">Clear</a>@endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr class="border-t border-white/5 text-xs uppercase text-white/40"><th class="px-5 py-3">#</th><th class="px-3 py-3">User</th><th class="px-3 py-3">Promotion</th><th class="px-3 py-3">Website</th><th class="px-3 py-3 text-center">Duration</th><th class="px-3 py-3 text-right">Revenue</th><th class="px-5 py-3 text-right">Completed At</th></tr></thead>
                <tbody>
                    @forelse($promotions as $index => $promotion)
                        <tr class="border-t border-white/5 hover:bg-white/5">
                            <td class="px-5 py-3 text-white/40">{{ $promotions->firstItem() + $index }}</td>
                            <td class="px-3 py-3"><div class="font-semibold text-white/85">{{ $promotion->user->name ?? 'Deleted user' }}</div><div class="text-[10px] text-white/45">{{ $promotion->user->email ?? 'N/A' }}</div><div class="break-all font-mono text-[10px] text-white/35">ZRK Address: {{ $promotion->user->zrk_address ?? 'N/A' }}</div></td>
                            <td class="px-3 py-3"><div class="font-medium text-white/80">{{ $promotion->title ?: 'Untitled promotion' }}</div><div class="mt-1 max-w-xs whitespace-pre-line break-words text-[10px] text-white/45">{{ $promotion->message }}</div></td>
                            <td class="px-3 py-3 text-white/55">@if($promotion->website_link)<a href="{{ $promotion->website_link }}" target="_blank" rel="noopener noreferrer" class="text-cyan-300 underline">{{ \Illuminate\Support\Str::limit($promotion->website_link, 36) }}</a>@else — @endif</td>
                            <td class="px-3 py-3 text-center text-white/65">{{ $promotion->duration_days ?? 1 }} days</td>
                            <td class="px-3 py-3 text-right font-bold text-green-300">${{ number_format((float) $promotion->price_paid, 5) }}</td>
                            <td class="px-5 py-3 text-right text-xs text-white/45">{{ $promotion->completed_at?->format('d M Y, H:i') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-white/40">No completed promotion tasks yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($promotions->hasPages())<div class="border-t border-white/5 px-5 py-4">{{ $promotions->links() }}</div>@endif
    </section>
@endsection
