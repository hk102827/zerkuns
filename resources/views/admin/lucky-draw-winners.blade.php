@extends('admin.layout')

@section('title', 'Lucky Draw Winners')
@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="text-white/60 text-xs font-bold uppercase tracking-wider">{{ $draw->draw_month }} · Winner History</div>
            <h1 class="mt-1 text-3xl font-extrabold">{{ $draw->title }} Winners</h1>
            <p class="mt-2 text-sm text-white/50">Winner list and ZRK prize amounts for this draw.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.lucky-draw-participants', $draw) }}" class="rounded-xl bg-cyan-400/10 px-4 py-2.5 text-sm font-bold text-cyan-200">All Participants</a>
            <a href="{{ route('admin.lucky-draws') }}" class="rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white/70">All Draws</a>
        </div>
    </div>

    <section class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
        <div class="flex items-center justify-between border-b border-white/5 px-5 py-4">
            <h2 class="font-bold">Winners</h2>
            <span class="rounded-full bg-white/5 px-2 py-1 text-xs text-white/45">{{ $winners->total() }} total</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr class="border-t border-white/5 text-xs uppercase text-white/40"><th class="px-5 py-3">#</th><th class="px-3 py-3">Winner</th><th class="px-3 py-3">ZRK Address</th><th class="px-3 py-3">Email</th><th class="px-3 py-3">Prize</th><th class="px-3 py-3 text-right">Winning Amount</th><th class="px-3 py-3 text-center">Status</th><th class="px-5 py-3 text-right">Won At</th></tr></thead>
                <tbody>
                    @forelse($winners as $index => $winner)
                        <tr class="border-t border-white/5 hover:bg-white/5">
                            <td class="px-5 py-3 text-white/40">{{ $winners->firstItem() + $index }}</td>
                            <td class="px-3 py-3 font-semibold text-white/85">{{ $winner->user->name ?? 'Deleted user' }}</td>
                            <td class="break-all px-3 py-3 font-mono text-xs text-cyan-200">{{ $winner->user->zrk_address ?? 'N/A' }}</td>
                            <td class="px-3 py-3 text-white/50">{{ $winner->user->email ?? 'N/A' }}</td>
                            <td class="px-3 py-3 text-yellow-200">{{ $winner->box_title ?: 'Lucky Draw Prize' }}</td>
                            <td class="px-3 py-3 text-right font-bold text-green-300">@zrk($winner->token_reward ?? 0) ZRK<div class="text-[10px] font-normal text-white/40">${{ number_format((float) ($winner->prize_amount ?? 0), 5) }} value</div></td>
                            <td class="px-3 py-3 text-center"><span class="rounded-full bg-green-400/10 px-2 py-1 text-[10px] font-bold text-green-300">{{ ucfirst($winner->status) }}</span></td>
                            <td class="px-5 py-3 text-right text-xs text-white/45">{{ $winner->created_at?->format('d M Y, H:i') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-10 text-center text-white/40">No winners have been selected for this draw.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($winners->hasPages())<div class="border-t border-white/5 px-5 py-4">{{ $winners->links() }}</div>@endif
    </section>
@endsection
