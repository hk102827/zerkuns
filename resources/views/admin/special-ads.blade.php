@extends('admin.layout')

@section('title', 'Special Ads')
@section('content')
<div class="mb-6"><div class="text-white/70 text-sm uppercase tracking-wider">Special Ads</div><div class="text-3xl font-extrabold mt-1">Sequential User Tasks</div></div>
@if(session('success'))<div class="mb-4 p-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-400 text-sm"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</div>@endif
@if($errors->any())<div class="mb-4 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm">{{ $errors->first() }}</div>@endif
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
    <div class="lg:col-span-2 bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-white/5 font-bold"><i class="fas fa-plus mr-2 text-yellow-400"></i>Add Special Task</div>
        <form method="POST" action="{{ route('admin.special-ads.store') }}" class="p-5 space-y-4">@csrf
            <div><label class="text-xs text-white/50 uppercase">Title</label><input name="title" required maxlength="255" value="{{ old('title') }}" placeholder="e.g. Visit our partner app" class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white"></div>
            <div><label class="text-xs text-white/50 uppercase">Task URL</label><input type="url" name="link" maxlength="500" value="{{ old('link') }}" placeholder="https://example.com" class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white"></div>
            <div><label class="text-xs text-white/50 uppercase">Reward ZRK</label><input type="number" name="reward_points" min="1" required value="{{ old('reward_points', 10) }}" class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white"></div>
            <div><label class="text-xs text-white/50 uppercase">Completion</label><select name="completion_mode" id="special-ad-completion-mode" class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white"><option value="click" @selected(old('completion_mode', 'click') === 'click')>Click to claim</option><option value="time" @selected(old('completion_mode') === 'time')>Timed view</option></select></div>
            <div><label class="text-xs text-white/50 uppercase">View duration (seconds)</label><input type="number" name="view_duration_seconds" min="1" max="3600" value="{{ old('view_duration_seconds', 15) }}" class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white"></div>
            <div><label class="text-xs text-white/50 uppercase">Order</label><input type="number" name="sort_order" min="1" required value="{{ old('sort_order', ($specialAds->max('sort_order') ?? 0) + 1) }}" class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white"></div>
            <div><label class="text-xs text-white/50 uppercase">Description</label><textarea name="description" rows="3" maxlength="1000" class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white">{{ old('description') }}</textarea></div>
            <select name="status" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white"><option value="active">Active</option><option value="inactive">Inactive</option></select>
            <button class="w-full bg-[#F53003] text-white font-semibold py-3 rounded-xl text-sm"><i class="fas fa-plus mr-2"></i>Add Special Task</button>
        </form>
    </div>
    <div class="lg:col-span-3 bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-white/5 font-bold">Special Task Sequence</div>
        <div class="overflow-x-auto"><table class="w-full text-sm text-left"><thead><tr class="text-white/40 text-xs uppercase border-b border-white/5"><th class="px-5 py-3">Order</th><th class="px-2 py-3">Task</th><th class="px-2 py-3">Reward</th><th class="px-2 py-3">Status</th><th class="px-5 py-3 text-right">Added</th></tr></thead><tbody>
        @forelse($specialAds as $ad)<tr class="border-t border-white/5"><td class="px-5 py-3 font-bold text-cyan-300">#{{ $ad->sort_order }}</td><td class="px-2 py-3"><div class="font-medium text-white">{{ $ad->title }}</div><div class="text-xs text-white/45">{{ $ad->description }}</div><div class="text-xs text-cyan-200">{{ $ad->completion_mode === 'time' ? 'Timed · '.$ad->view_duration_seconds.' seconds' : 'Click to claim' }}</div>@if($ad->link)<a href="{{ $ad->link }}" target="_blank" rel="noopener" class="text-xs text-blue-400">Open link</a>@endif</td><td class="px-2 py-3 text-yellow-300">+@zrk($ad->reward_points) ZRK</td><td class="px-2 py-3"><span class="rounded px-2 py-1 text-xs {{ $ad->status === 'active' ? 'bg-green-400/15 text-green-300' : 'bg-white/10 text-white/45' }}">{{ ucfirst($ad->status) }}</span></td><td class="px-5 py-3 text-right text-xs text-white/40">{{ $ad->created_at->format('d M, Y') }}</td></tr>@empty<tr><td colspan="5" class="px-5 py-8 text-center text-white/30">No special tasks added yet.</td></tr>@endforelse
        </tbody></table></div>
    </div>
</div>
@endsection
