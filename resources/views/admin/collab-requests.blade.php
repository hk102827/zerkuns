@extends('admin.layout')

@section('title', 'Collab Requests')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div><div class="text-xs font-bold uppercase tracking-wider text-white/50">Paid Collaboration</div><h1 class="mt-1 text-3xl font-extrabold">Collaboration Requests</h1></div>
    <a href="{{ route('admin.collab-history') }}" class="rounded-xl bg-white/5 px-4 py-2.5 text-sm font-semibold text-white/65 hover:bg-white/10">Decision History</a>
</div>

@if(session('success'))<div class="mb-4 rounded-xl border border-green-400/20 bg-green-400/10 p-4 text-sm text-green-300">{{ session('success') }}</div>@endif
@if($errors->any())<div class="mb-4 rounded-xl border border-red-400/20 bg-red-400/10 p-4 text-sm text-red-300">{{ $errors->first() }}</div>@endif

<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
    <article class="rounded-2xl border border-white/10 bg-white/5 p-5 text-center"><div class="text-3xl font-extrabold text-cyan-300">{{ number_format($totalRequests) }}</div><div class="mt-1 text-sm text-white/60">Total Requests</div></article>
    <article class="rounded-2xl border border-white/10 bg-white/5 p-5 text-center"><div class="text-3xl font-extrabold text-green-300">${{ number_format((float) $totalRevenue, 5) }}</div><div class="mt-1 text-sm text-white/60">Total Request Revenue</div></article>
</div>

<section class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
    <div class="flex items-center justify-between gap-3 border-b border-white/5 px-5 py-4"><h2 class="font-bold">Paid requests awaiting decision</h2><span class="rounded-full bg-white/5 px-2 py-1 text-xs text-white/45">{{ $requests->total() }} pending</span></div>
    <form method="GET" action="{{ route('admin.collab-requests') }}" class="flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[220px] flex-1"><label for="collab-search" class="mb-1 block text-xs uppercase tracking-wider text-white/45">Search requests</label><input id="collab-search" name="search" value="{{ request('search') }}" placeholder="Title, platform, user or email..." class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white"></div>
        <button class="rounded-xl bg-[#F53003] px-5 py-2.5 text-sm font-semibold text-white"><i class="fas fa-search mr-1"></i> Search</button>
        @if(request('search'))<a href="{{ route('admin.collab-requests') }}" class="px-3 py-2.5 text-sm text-white/50">Clear</a>@endif
    </form>
    <div class="space-y-4 p-4">
        @forelse($requests as $project)
            <article class="overflow-hidden rounded-2xl border border-white/10 bg-black/10">
                <header class="flex flex-wrap items-start justify-between gap-4 border-b border-white/5 p-4 sm:p-5">
                    <div class="min-w-0"><div class="text-[10px] font-bold uppercase tracking-wider text-pink-200/60">Request #{{ $project->id }} · {{ $project->created_at?->format('d M Y, H:i') }}</div><h3 class="mt-1 text-lg font-bold text-white">{{ $project->title }}</h3><div class="mt-1 text-xs text-white/50">{{ $project->platform ?: 'Platform not specified' }} @if($project->link)· <a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer" class="text-cyan-300 underline">Open project link</a>@endif</div></div>
                    <div class="text-right"><div class="text-lg font-extrabold text-green-300">${{ number_format((float) $project->submission_fee, 5) }}</div><div class="text-[10px] text-white/45">Paid {{ $project->paid_at?->format('d M Y, H:i') ?? 'date unavailable' }}</div></div>
                </header>
                <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 sm:p-5">
                    <div><div class="text-[10px] font-bold uppercase tracking-wider text-white/40">Requester</div><div class="mt-1 text-sm font-semibold text-white/85">{{ $project->user->name ?? 'Deleted user' }}</div><div class="break-all font-mono text-[10px] text-white/50">{{ $project->user->email ?? 'N/A' }} · ZRK Address: {{ $project->user->zrk_address ?? 'N/A' }}</div></div>
                    <div><div class="text-[10px] font-bold uppercase tracking-wider text-white/40">Description</div><p class="mt-1 whitespace-pre-line break-words text-sm text-white/70">{{ $project->description }}</p></div>
                    <div><div class="text-[10px] font-bold uppercase tracking-wider text-white/40">Offer details</div><p class="mt-1 whitespace-pre-line break-words text-sm text-white/70">{{ $project->offer_details ?: 'No offer details provided.' }}</p></div>
                    <div><div class="text-[10px] font-bold uppercase tracking-wider text-white/40">Contact details</div><p class="mt-1 whitespace-pre-line break-words text-sm text-white/70">{{ $project->contact_details ?: 'No contact details provided.' }}</p></div>
                </div>
                <div class="flex flex-col-reverse gap-2 border-t border-white/5 bg-white/[0.02] p-4 sm:flex-row sm:justify-end sm:p-5">
                    <a href="{{ route('admin.collab-requests.show', $project) }}" class="inline-flex items-center justify-center rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-5 py-2.5 text-sm font-bold text-cyan-200 hover:bg-cyan-400/20"><i class="fas fa-circle-info mr-1"></i> Details</a>
                    <form method="POST" action="{{ route('admin.collab-requests.update', $project) }}" onsubmit="return confirm('Reject this paid collaboration request?')">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="w-full rounded-xl border border-red-400/20 bg-red-400/10 px-5 py-2.5 text-sm font-bold text-red-200 hover:bg-red-400/20 sm:w-auto"><i class="fas fa-xmark mr-1"></i> Reject</button></form>
                    <form method="POST" action="{{ route('admin.collab-requests.update', $project) }}" onsubmit="return confirm('Approve this paid collaboration request?')">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="w-full rounded-xl bg-green-500 px-5 py-2.5 text-sm font-bold text-slate-950 hover:bg-green-400 sm:w-auto"><i class="fas fa-check mr-1"></i> Approve</button></form>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-white/10 bg-black/10 px-4 py-10 text-center text-sm text-white/45">No paid collaboration requests are waiting for review.</div>
        @endforelse
    </div>
    @if($requests->hasPages())<div class="border-t border-white/5 px-5 py-4">{{ $requests->links() }}</div>@endif
</section>
@endsection
