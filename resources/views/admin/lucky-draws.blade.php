@extends('admin.layout')

@section('title', 'Lucky Draws')
@section('content')
<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <div class="text-white/70 text-sm uppercase tracking-wider">Monthly Lottery</div>
        <div class="text-3xl font-extrabold mt-1">Lucky Draws</div>
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-400 text-sm">
    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="mb-4 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm">
    <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
</div>
@endif

<!-- All Draws -->
<div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span>🎰</span>
            <span class="font-bold">Monthly Draws</span>
        </div>
        <span class="text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $draws->total() }} total</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="text-white/40 text-xs uppercase border-t border-white/5">
                    <th class="px-5 py-3">#</th>
                    <th class="px-2 py-3">Title</th>
                    <th class="px-2 py-3 text-center">Entry Fee</th>
                    <th class="px-2 py-3 text-center">Participants</th>
                    <th class="px-2 py-3 text-center">Winners</th>
                    <th class="px-2 py-3 text-center">Status</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($draws as $d)
                <tr class="border-t border-white/5 hover:bg-white/5 transition-colors">
                    <td class="px-5 py-3 text-white/40">{{ $d->id }}</td>
                    <td class="px-2 py-3 font-medium">{{ $d->title }}<div class="mt-1 text-[10px] text-white/40">{{ $d->draw_month }}</div></td>
                    <td class="px-2 py-3 text-center text-yellow-400">${{ number_format($d->entry_fee, 5) }}</td>
                    <td class="px-2 py-3 text-center">{{ number_format($d->participants_count) }}</td>
                    <td class="px-2 py-3 text-center text-green-400">{{ number_format($d->winners_count) }}</td>
                    <td class="px-2 py-3 text-center">
                        <span class="px-2 py-0.5 rounded text-xs {{ $d->status === 'active' ? 'bg-green-500/10 text-green-400' : 'bg-white/5 text-white/40' }}">
                            {{ $d->status }}
                        </span>
                        @if($d->completed_at)<div class="mt-1 text-[10px] text-white/40">{{ $d->completed_at->format('d M Y, H:i') }}</div>@endif
                    </td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex flex-wrap items-center gap-2 justify-end">
                            <a href="{{ route('admin.lucky-draw-participants', $d) }}" class="rounded-lg bg-cyan-400/10 px-3 py-1.5 text-xs font-semibold text-cyan-200 hover:bg-cyan-400/20">
                                <i class="fas fa-users mr-1"></i>All Participants
                            </a>
                            <a href="{{ route('admin.lucky-draw-winners-detail', $d) }}" class="rounded-lg bg-yellow-400/10 px-3 py-1.5 text-xs font-semibold text-yellow-200 hover:bg-yellow-400/20">
                                <i class="fas fa-trophy mr-1"></i>Winners
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-8 text-center text-white/30">No lucky draws yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($draws->hasPages())
    <div class="px-5 py-4 border-t border-white/5">
        {{ $draws->links() }}
    </div>
    @endif
</div>

<div class="mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6">
    Admin Panel &mdash; Lucky Draws
</div>
@endsection
