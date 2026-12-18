@extends('admin.layout')

@section('title', 'Lucky Draw Participants')
@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="text-white/60 text-xs font-bold uppercase tracking-wider">{{ $draw->draw_month }} · Participant History</div>
            <h1 class="mt-1 text-3xl font-extrabold">{{ $draw->title }}</h1>
            <p class="mt-2 text-sm text-white/50">All participants in this monthly draw.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.lucky-draw-winners-detail', $draw) }}" class="rounded-xl bg-yellow-500/15 px-4 py-2.5 text-sm font-bold text-yellow-200">View Winners</a>
            <a href="{{ route('admin.lucky-draws') }}" class="rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white/70">All Draws</a>
        </div>
    </div>

    <section class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
        <div class="flex items-center justify-between border-b border-white/5 px-5 py-4">
            <h2 class="font-bold">Participants</h2>
            <span class="rounded-full bg-white/5 px-2 py-1 text-xs text-white/45">{{ $participants->total() }} total</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr class="border-t border-white/5 text-xs uppercase text-white/40"><th class="px-5 py-3">#</th><th class="px-3 py-3">Name</th><th class="px-3 py-3">ZRK Address</th><th class="px-3 py-3">Email</th><th class="px-3 py-3 text-right">Entry ZRK</th><th class="px-3 py-3 text-center">Entry Status</th><th class="px-5 py-3 text-right">Joined</th></tr></thead>
                <tbody>
                    @forelse($participants as $index => $participant)
                        @php $winner = $draw->winners->firstWhere('user_id', $participant->user_id); @endphp
                        <tr class="border-t border-white/5 hover:bg-white/5">
                            <td class="px-5 py-3 text-white/40">{{ $participants->firstItem() + $index }}</td>
                            <td class="px-3 py-3 font-semibold text-white/85">{{ $participant->user->name ?? 'Deleted user' }}</td>
                            <td class="break-all px-3 py-3 font-mono text-xs text-cyan-200">{{ $participant->user->zrk_address ?? 'N/A' }}</td>
                            <td class="px-3 py-3 text-white/50">{{ $participant->user->email ?? 'N/A' }}</td>
                            <td class="px-3 py-3 text-right text-cyan-200">@zrk($participant->token_reward)</td>
                            <td class="px-3 py-3 text-center"><span class="rounded-full px-2 py-1 text-[10px] font-bold {{ $winner ? 'bg-green-400/10 text-green-300' : 'bg-cyan-400/10 text-cyan-300' }}">{{ $winner ? 'Winner' : 'Participant' }}</span></td>
                            <td class="px-5 py-3 text-right text-xs text-white/45">{{ $participant->created_at?->format('d M Y, H:i') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-white/40">No participants for this draw.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($participants->hasPages())<div class="border-t border-white/5 px-5 py-4">{{ $participants->links() }}</div>@endif
    </section>
@endsection
