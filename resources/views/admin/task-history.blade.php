@extends('admin.layout')

@section('title', 'Tasks History')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div><div class="text-sm uppercase tracking-wider text-white/55">Task Management</div><h1 class="mt-1 text-3xl font-extrabold">Tasks History</h1></div>
    <a href="{{ route('admin.add-tasks') }}" class="rounded-xl bg-cyan-400/10 px-4 py-2.5 text-sm font-bold text-cyan-200 hover:bg-cyan-400/20"><i class="fas fa-arrow-left mr-1"></i> Add Tasks</a>
</div>

<section class="mb-6 overflow-hidden rounded-2xl border border-white/10 bg-white/5">
    <div class="flex items-center justify-between gap-3 border-b border-white/5 px-5 py-4"><h2 class="font-bold">Task status history</h2><span class="text-xs text-white/45">{{ $taskHistory->total() }} events</span></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead><tr class="text-xs uppercase text-white/40"><th class="px-5 py-3">Task</th><th class="px-3 py-3">Details</th><th class="px-3 py-3">State</th><th class="px-5 py-3 text-right">Changed</th></tr></thead>
            <tbody>
                @forelse($taskHistory as $event)
                    <tr class="border-t border-white/5 align-top">
                        <td class="px-5 py-3"><strong>{{ $event->title }}</strong><div class="mt-1 text-xs text-white/45">Task #{{ $event->ad_id ?? 'removed' }}</div>@if($event->link)<a href="{{ $event->link }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block break-all text-xs text-cyan-300 underline">{{ $event->link }}</a>@endif</td>
                        <td class="px-3 py-3 text-white/60">{{ $event->description ?: 'No description' }}<div class="mt-1 text-xs">@zrk($event->reward_points) ZRK · {{ $event->completion_mode === 'time' ? $event->view_duration_seconds . ' second view' : 'Click to claim' }} · {{ $event->duration_days ?? '—' }} days</div></td>
                        <td class="px-3 py-3"><span class="rounded-full px-2 py-1 text-xs {{ $event->status === 'active' ? 'bg-green-400/10 text-green-300' : 'bg-white/10 text-white/60' }}">{{ ucfirst($event->status) }}</span><div class="mt-1 text-xs text-white/45">{{ ucfirst($event->event) }}</div></td>
                        <td class="px-5 py-3 text-right text-xs text-white/55">{{ $event->changed_at?->format('d M Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-white/40">No task status history found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($taskHistory->hasPages())<div class="border-t border-white/5 px-5 py-4">{{ $taskHistory->links() }}</div>@endif
</section>

<section class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
    <div class="flex items-center justify-between gap-3 border-b border-white/5 px-5 py-4"><h2 class="font-bold">User paid promotion task requests</h2><span class="text-xs text-white/45">{{ $promotions->total() }} requests</span></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead><tr class="text-xs uppercase text-white/40"><th class="px-5 py-3">User</th><th class="px-3 py-3">Promotion details</th><th class="px-3 py-3">Plan / payment</th><th class="px-5 py-3 text-right">Status / details</th></tr></thead>
            <tbody>
                @forelse($promotions as $promotion)
                    <tr class="border-t border-white/5 align-top">
                        <td class="px-5 py-3">{{ $promotion->user->name ?? 'Deleted user' }}<div class="text-xs text-white/45">{{ $promotion->user->email ?? 'N/A' }}</div></td>
                        <td class="px-3 py-3"><strong>{{ $promotion->title ?: 'Untitled' }}</strong><div class="max-w-md whitespace-pre-line text-xs text-white/55">{{ $promotion->message }}</div>@if($promotion->website_link)<a href="{{ $promotion->website_link }}" target="_blank" rel="noopener noreferrer" class="break-all text-xs text-cyan-300 underline">{{ $promotion->website_link }}</a>@endif</td>
                        <td class="px-3 py-3">{{ $promotion->duration_days ?? 1 }} days · ${{ number_format((float) $promotion->price_paid, 5) }}<div class="text-xs text-white/45">Expires {{ $promotion->expires_at?->format('d M Y, H:i') ?? '—' }}</div></td>
                        <td class="px-5 py-3 text-right"><span class="capitalize">{{ str_replace('_', ' ', $promotion->status) }}</span><a href="{{ route('admin.paid-promotion-requests.show', $promotion) }}" class="mt-2 inline-flex rounded-lg bg-cyan-400/10 px-3 py-1.5 text-xs font-bold text-cyan-200">Details</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-white/40">No user promotion task requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($promotions->hasPages())<div class="border-t border-white/5 px-5 py-4">{{ $promotions->links() }}</div>@endif
</section>
@endsection
