@extends('admin.layout')

@section('title', 'Notifications')
@section('content')
<div class="mb-6">
    <div class="text-white/70 text-sm uppercase tracking-wider">User communications</div>
    <h1 class="text-3xl font-extrabold mt-1">Notifications</h1>
    <p class="mt-2 text-sm text-white/50">Publish announcements that appear in every user's notification center.</p>
</div>

@if(session('success'))
    <div class="mb-5 rounded-xl border border-green-400/30 bg-green-400/10 px-4 py-3 text-sm text-green-300" role="status">
        <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-5 rounded-xl border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300" role="alert">
        <div class="mb-1 font-semibold">Please review the notification details.</div>
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="grid gap-5 xl:grid-cols-[minmax(280px,.8fr)_minmax(0,1.2fr)]">
    <section class="h-fit overflow-hidden rounded-2xl border border-white/10 bg-white/5">
        <div class="flex items-center gap-3 border-b border-white/10 px-5 py-4">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-cyan-400/10 text-cyan-300"><i class="fa-solid fa-paper-plane"></i></span>
            <div>
                <h2 class="font-bold">Create announcement</h2>
                <p class="mt-1 text-xs text-white/50">Visible to all users after publishing.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.notifications.store') }}" class="space-y-4 p-5">
            @csrf
            <div>
                <label for="title" class="mb-2 block text-xs font-semibold uppercase tracking-wide text-white/60">Title</label>
                <input id="title" name="title" type="text" maxlength="120" required value="{{ old('title') }}"
                       class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white outline-none focus:border-cyan-400/60"
                       placeholder="Notification title">
            </div>
            <div>
                <label for="message" class="mb-2 block text-xs font-semibold uppercase tracking-wide text-white/60">Message</label>
                <textarea id="message" name="message" rows="6" maxlength="5000" required
                          class="w-full resize-y rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white outline-none focus:border-cyan-400/60"
                          placeholder="Write an update for your users...">{{ old('message') }}</textarea>
                <p class="mt-2 text-xs text-white/40">Maximum 5,000 characters.</p>
            </div>
            <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#F53003] px-4 py-3 text-sm font-bold text-white transition hover:brightness-110">
                <i class="fa-solid fa-bullhorn"></i> Publish to all users
            </button>
        </form>
    </section>

    <section class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
        <div class="flex items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-400/10 text-blue-300"><i class="fa-solid fa-bell"></i></span>
                <div>
                    <h2 class="font-bold">Published notifications</h2>
                    <p class="mt-1 text-xs text-white/50">{{ $notifications->total() }} total</p>
                </div>
            </div>
        </div>
        <div class="divide-y divide-white/5">
            @forelse($notifications as $notification)
                <article class="p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <h3 class="font-semibold text-white">{{ $notification->title }}</h3>
                            <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-white/65">{{ $notification->message }}</p>
                            <time class="mt-3 block text-xs text-white/40" datetime="{{ $notification->created_at->toIso8601String() }}">
                                {{ $notification->created_at->format('M j, Y · g:i A') }}
                            </time>
                        </div>
                        <form method="POST" action="{{ route('admin.notifications.destroy', $notification) }}"
                              onsubmit="return confirm('Delete this notification for all users?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex min-h-9 items-center gap-2 rounded-lg border border-red-400/20 bg-red-400/5 px-3 py-2 text-xs font-semibold text-red-300 transition hover:bg-red-400/10">
                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i> Delete
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="px-5 py-14 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-blue-400/10 text-blue-300"><i class="fa-regular fa-bell-slash"></i></span>
                    <p class="mt-4 font-semibold text-white">No notifications yet</p>
                    <p class="mt-1 text-sm text-white/45">Published announcements will appear here.</p>
                </div>
            @endforelse
        </div>
        @if($notifications->hasPages())
            <div class="border-t border-white/10 px-5 py-4">{{ $notifications->links() }}</div>
        @endif
    </section>
</div>
@endsection
