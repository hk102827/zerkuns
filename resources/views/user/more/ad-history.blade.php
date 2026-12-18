@php $activeNav = 'ads'; @endphp
@extends('layouts.user-shell')

@section('content')
<div class="mt-3 flex items-center justify-between gap-3">
    <div>
        <h1 class="text-lg font-bold text-white">Completed task history</h1>
        <p class="mt-1 text-[10px] text-white/50">Your completed tasks, rewards, and completion dates.</p>
    </div>
    <a href="{{ route('user.ads') }}" class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-3 py-2 text-[10px] font-bold text-cyan-200">
        <i class="fa-solid fa-arrow-left"></i> Tasks
    </a>
</div>

<section class="mt-4 rounded-2xl border border-white/10 bg-white/5 p-4">
    <h2 class="text-sm font-bold text-white">Sponsored tasks</h2>
    <div class="mt-3 space-y-3">
        @forelse($adCompletions as $completion)
            <article class="rounded-xl border border-cyan-400/15 bg-black/20 p-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="break-words text-xs font-bold text-white">{{ $completion->ad?->title ?? 'Task no longer available' }}</h3>
                        @if($completion->ad?->description)
                            <p class="mt-1 text-[10px] leading-4 text-white/55">{{ $completion->ad->description }}</p>
                        @endif
                    </div>
                    <span class="shrink-0 text-[10px] font-bold text-emerald-300">+@zrk($completion->reward_points) ZRK</span>
                </div>
                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-[9px] text-white/45">
                    <span>Completed {{ $completion->completed_at?->format('d M Y, H:i') ?? '—' }}</span>
                    @if($completion->ad?->link)
                        <a href="{{ $completion->ad->link }}" target="_blank" rel="noopener noreferrer" class="text-cyan-300 underline">Task link</a>
                    @endif
                </div>
            </article>
        @empty
            <p class="rounded-xl bg-black/20 p-4 text-center text-xs text-white/50">No sponsored tasks completed yet.</p>
        @endforelse
    </div>
    <div class="mt-3">{{ $adCompletions->links() }}</div>
</section>

<section class="mt-4 rounded-2xl border border-cyan-400/15 bg-cyan-400/[.04] p-4">
    <h2 class="text-sm font-bold text-white">Special tasks</h2>
    <div class="mt-3 space-y-3">
        @forelse($specialAdCompletions as $completion)
            <article class="rounded-xl border border-cyan-400/15 bg-black/20 p-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="break-words text-xs font-bold text-white">{{ $completion->specialAd?->title ?? 'Special task no longer available' }}</h3>
                        @if($completion->specialAd?->description)
                            <p class="mt-1 text-[10px] leading-4 text-white/55">{{ $completion->specialAd->description }}</p>
                        @endif
                    </div>
                    <span class="shrink-0 text-[10px] font-bold text-emerald-300">+@zrk($completion->reward_points) ZRK</span>
                </div>
                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-[9px] text-white/45">
                    <span>Completed {{ $completion->completed_at?->format('d M Y, H:i') ?? '—' }}</span>
                    @if($completion->specialAd?->link)
                        <a href="{{ $completion->specialAd->link }}" target="_blank" rel="noopener noreferrer" class="text-cyan-300 underline">Task link</a>
                    @endif
                </div>
            </article>
        @empty
            <p class="rounded-xl bg-black/20 p-4 text-center text-xs text-white/50">No special tasks completed yet.</p>
        @endforelse
    </div>
    <div class="mt-3">{{ $specialAdCompletions->links() }}</div>
</section>
@endsection
