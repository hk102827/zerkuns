@extends('admin.layout')

@section('title', 'Added Collab Projects History')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div><div class="text-sm uppercase tracking-wider text-white/55">Admin published projects</div><h1 class="mt-1 text-3xl font-extrabold">Added Collab Projects History</h1></div>
    <a href="{{ route('admin.add-collab') }}" class="rounded-xl bg-pink-400/10 px-4 py-2.5 text-sm font-bold text-pink-200 hover:bg-pink-400/20"><i class="fas fa-plus mr-1"></i> Add Project</a>
</div>
<section class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
    <form method="GET" action="{{ route('admin.added-collab-history') }}" class="flex flex-wrap items-end gap-3 p-4">
        <label class="min-w-[220px] flex-1 text-xs uppercase text-white/45">Search projects<input name="search" value="{{ request('search') }}" placeholder="Title, platform or description" class="mt-1 w-full rounded-xl border border-white/10 bg-black/20 px-4 py-2.5 text-sm normal-case text-white"></label>
        <button class="rounded-xl bg-[#F53003] px-5 py-2.5 text-sm font-semibold text-white"><i class="fas fa-search mr-1"></i> Search</button>
    </form>
    <div class="space-y-4 p-4">
        @forelse($projects as $project)
            <article class="rounded-2xl border border-white/10 bg-black/10 p-4 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div><h2 class="text-lg font-bold text-white">{{ $project->title }}</h2><div class="mt-1 text-xs text-cyan-200">{{ $project->platform ?: 'Platform not specified' }} · Project #{{ $project->id }}</div></div>
                    <span class="rounded-full bg-green-400/10 px-3 py-1 text-xs font-bold text-green-300">{{ ucfirst($project->status) }}</span>
                </div>
                <p class="mt-4 whitespace-pre-line break-words text-sm leading-6 text-white/70">{{ $project->description }}</p>
                @if($project->link)<a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex break-all text-sm text-cyan-300 underline">{{ $project->link }}</a>@endif
                <div class="mt-4 border-t border-white/5 pt-3 text-xs text-white/45">Added {{ $project->created_at?->format('d M Y, H:i') ?? '—' }} · Last updated {{ $project->updated_at?->format('d M Y, H:i') ?? '—' }}</div>
            </article>
        @empty
            <div class="px-4 py-10 text-center text-sm text-white/45">No admin-added collab projects found.</div>
        @endforelse
    </div>
    @if($projects->hasPages())<div class="border-t border-white/5 px-5 py-4">{{ $projects->links() }}</div>@endif
</section>
@endsection
