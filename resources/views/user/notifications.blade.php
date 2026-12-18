@php
    $title = 'Notifications — Zerkun';
    $activeNav = 'more';
@endphp
@extends('layouts.user-shell')

@section('content')
<div class="mx-auto w-full max-w-3xl space-y-3 pt-4">
    <div class="mb-4 flex items-center justify-between gap-3">
        <div>
            <p class="text-sm font-semibold text-white">Latest announcements</p>
            <p class="mt-1 text-xs text-white/50">Important updates shared with all users.</p>
        </div>
        <span class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1.5 text-xs font-semibold text-cyan-200">
            {{ $notifications->total() }} {{ \Illuminate\Support\Str::plural('update', $notifications->total()) }}
        </span>
    </div>

    @forelse($notifications as $notification)
        <article class="rounded-2xl border border-white/10 bg-white/5 p-4 sm:p-5">
            <div class="flex items-start gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-cyan-400/15 bg-cyan-400/10 text-cyan-300">
                    <i class="fa-solid fa-bullhorn" aria-hidden="true"></i>
                </span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <h2 class="font-semibold text-white">{{ $notification->title }}</h2>
                        <time class="text-[11px] text-white/40" datetime="{{ $notification->created_at->toIso8601String() }}">
                            {{ $notification->created_at->format('M j, Y · g:i A') }}
                        </time>
                    </div>
                    <p class="mt-2 whitespace-pre-line break-words text-sm leading-6 text-white/65">{{ $notification->message }}</p>
                </div>
            </div>
        </article>
    @empty
        <section class="rounded-2xl border border-white/10 bg-white/5 px-5 py-14 text-center">
            <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl border border-cyan-400/15 bg-cyan-400/10 text-xl text-cyan-300">
                <i class="fa-regular fa-bell-slash" aria-hidden="true"></i>
            </span>
            <h2 class="mt-4 font-semibold text-white">You're all caught up</h2>
            <p class="mt-1 text-sm text-white/50">New announcements from Zerkun will show up here.</p>
            <a href="{{ route('user.dashboard') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-cyan-400/10 px-4 py-2.5 text-sm font-semibold text-cyan-200 transition hover:bg-cyan-400/15">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to dashboard
            </a>
        </section>
    @endforelse

    @if($notifications->hasPages())
        <div class="pt-2">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
