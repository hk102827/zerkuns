@extends('admin.layout')

@section('title', 'Lucky Draw: ' . $draw->title)
@section('content')
<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <div class="text-white/70 text-sm uppercase tracking-wider">Lucky Draw Management</div>
        <div class="text-3xl font-extrabold mt-1">{{ $draw->title }}</div>
    </div>
    <a href="{{ route('admin.lucky-draws') }}" class="text-white/60 hover:text-white text-sm">
        <i class="fas fa-arrow-left mr-1"></i> Back to Draws
    </a>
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

<!-- Draw Stats -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
    <div class="bg-white/5 border border-white/10 rounded-xl p-4">
        <div class="text-white/40 text-xs uppercase mb-1">Status</div>
                <div class="text-2xl font-bold {{ $draw->status === 'active' ? 'text-green-400' : 'text-white/60' }}">{{ ucfirst($draw->status) }}</div>
                @if($draw->completed_at)<div class="text-[10px] text-white/40">Completed {{ $draw->completed_at->format('d M Y, H:i') }}</div>@endif
    </div>
    <div class="bg-white/5 border border-white/10 rounded-xl p-4">
        <div class="text-white/40 text-xs uppercase mb-1">Entry Fee</div>
        <div class="text-2xl font-bold text-yellow-400">${{ number_format($draw->entry_fee, 5) }}</div>
    </div>
    <div class="bg-white/5 border border-white/10 rounded-xl p-4">
        <div class="text-white/40 text-xs uppercase mb-1">Participants</div>
        <div class="text-2xl font-bold text-blue-400">{{ $participants->count() }}</div>
    </div>
    <div class="bg-white/5 border border-white/10 rounded-xl p-4">
        <div class="text-white/40 text-xs uppercase mb-1">Winners</div>
        <div class="text-2xl font-bold text-green-400">{{ $winners->count() }}</div>
    </div>
</div>

<!-- Participants List -->
<div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden mb-6">
    <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span>👥</span>
            <span class="font-bold">Participants</span>
        </div>
        <span class="text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $participants->count() }} members</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="text-white/40 text-xs uppercase border-t border-white/5">
                    <th class="px-2 py-3">User</th>
                    <th class="px-2 py-3">Email</th>
                    <th class="px-2 py-3 text-center">Boxes Joined</th>
                    <th class="px-2 py-3 text-center">Status</th>
                    <th class="px-2 py-3 text-right">Joined At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($participants as $p)
                <tr class="border-t border-white/5 hover:bg-white/5 transition-colors">
                    <td class="px-2 py-3 font-medium">{{ $p->user->name ?? 'N/A' }}</td>
                    <td class="px-2 py-3 text-white/60">{{ $p->user->email ?? 'N/A' }}</td>
                    <td class="px-2 py-3 text-center">{{ $p->boxes_joined ?? 1 }}</td>
                    <td class="px-2 py-3 text-center">
                        <span class="px-2 py-0.5 rounded text-xs {{ $p->status === 'selected' ? 'bg-green-500/10 text-green-400' : 'bg-white/5 text-white/40' }}">
                            {{ $p->status }}
                        </span>
                    </td>
                    <td class="px-2 py-3 text-right text-white/60">{{ $p->created_at->format('M d, H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-white/30">No participants yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

    @if($draw->status === 'active')
    <div class="mb-6 rounded-2xl border border-cyan-400/20 bg-cyan-400/5 p-5 text-sm text-cyan-100/80">
            This monthly draw runs automatically on the last day of the month. One eligible participant receives a random $200.00000-$500.00000 prize converted to ZRK at the fixed {{ number_format((float) config('zrk.premium_token_price'), 5) }} USDT per ZRK rate.
        <form method="POST" action="{{ route('admin.lucky-draw-run-now', $draw) }}" class="mt-3" onsubmit="return confirm('Run this draw now? The winner will be chosen randomly and the ZRK prize credited immediately.')">
            @csrf
            <button type="submit" class="rounded-xl bg-cyan-400 px-4 py-2 text-xs font-bold text-slate-950 hover:bg-cyan-300">Run automatically now (fallback)</button>
        </form>
    </div>
@endif

<!-- Winners List -->
@if($winners->count() > 0)
<div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span>🏆</span>
            <span class="font-bold">Winners</span>
        </div>
        <span class="text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $winners->count() }} total</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="text-white/40 text-xs uppercase border-t border-white/5">
                    <th class="px-5 py-3">#</th>
                    <th class="px-2 py-3">Winner</th>
                    <th class="px-2 py-3">Box Title</th>
                    <th class="px-2 py-3 text-center">ZRK Prize</th>
                    <th class="px-2 py-3 text-center">Status</th>
                    <th class="px-2 py-3 text-right">Opened</th>
                </tr>
            </thead>
            <tbody>
                @foreach($winners as $w)
                <tr class="border-t border-white/5 hover:bg-white/5 transition-colors">
                    <td class="px-5 py-3 text-white/40">{{ $loop->iteration }}</td>
                    <td class="px-2 py-3 font-medium">{{ $w->user->name ?? 'N/A' }}</td>
                    <td class="px-2 py-3 text-yellow-400 font-semibold">{{ $w->box_title }}</td>
                    <td class="px-2 py-3 text-center text-green-400">
                        {{ $w->token_reward ? \App\Support\ZrkFormatter::format($w->token_reward) . ' ZRK' : 'Not set' }}
                        <div class="text-[10px] text-white/40">${{ number_format($w->prize_amount, 5) }} value</div>
                    </td>
                    <td class="px-2 py-3 text-center">
                        <span class="px-2 py-0.5 rounded text-xs {{ $w->status === 'unopened' ? 'bg-blue-500/10 text-blue-400' : ($w->status === 'opened' ? 'bg-green-500/10 text-green-400' : 'bg-white/5 text-white/40') }}">
                            {{ $w->status }}
                        </span>
                    </td>
                    <td class="px-2 py-3 text-right text-white/60">{{ $w->opened_at ? $w->opened_at->format('M d, H:i') : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6">
    Admin Panel &mdash; Lucky Draw Detail
</div>

<script>
function toggleSelectAll(el) {
    const checkboxes = document.querySelectorAll('.participant-check');
    checkboxes.forEach(cb => cb.checked = el.checked);
    updateWinnerCount();
}

function updateWinnerCount() {
    const selected = document.querySelectorAll('.participant-check:checked').length;
    document.getElementById('count').textContent = selected;
    
    const numWinners = document.getElementById('numWinners');
    numWinners.max = selected || 1;
}

async function runDraw() {
    const selected = document.querySelectorAll('.participant-check:checked');
    if (selected.length === 0) {
        alert('Please select at least one participant.');
        return;
    }

    const numWinners = parseInt(document.getElementById('numWinners').value) || 1;
    if (numWinners > selected.length) {
        alert('Number of winners cannot exceed selected participants.');
        return;
    }

    const selectedIds = Array.from(selected).map(el => el.dataset.id);

    if (!confirm(`Draw ${numWinners} winner(s) from ${selected.length} selected participants?`)) {
        return;
    }

    try {
        const response = await fetch('{{ route("admin.lucky-draw-run") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                draw_id: {{ $draw->id }},
                selected_ids: selectedIds,
                num_winners: numWinners,
            })
        });

        const data = await response.json();
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to run draw'));
        }
    } catch (error) {
        alert('Request failed: ' + error.message);
    }
}
</script>

@endsection
