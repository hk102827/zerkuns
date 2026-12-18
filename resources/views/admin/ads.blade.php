@extends('admin.layout')

@section('title', 'Add Tasks')
@section('content')
<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <div class="text-white/70 text-sm uppercase tracking-wider">Tasks</div>
        <div class="text-3xl font-extrabold mt-1">Add Tasks</div>
    </div>
    <a href="{{ route('admin.task-history') }}" class="inline-flex items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-2.5 text-sm font-bold text-cyan-200 hover:bg-cyan-400/20">
        <i class="fas fa-clock-rotate-left"></i> Tasks History
    </a>
</div>

@if(session('success'))
<div class="mb-4 p-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-400 text-sm">
    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
</div>
@endif
@if($errors->any())
<div class="mb-4 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm">
    <i class="fas fa-exclamation-circle mr-2"></i>{{ $errors->first() }}
</div>
@endif

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
        <div class="text-3xl font-extrabold text-white">{{ $totalAds }}</div>
        <div class="text-sm text-white/50 mt-1">Total Tasks</div>
    </div>
    <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
        <div class="text-3xl font-extrabold text-green-400">{{ $activeAds }}</div>
        <div class="text-sm text-white/50 mt-1">Active Tasks</div>
    </div>
    <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
        <div class="text-3xl font-extrabold text-yellow-400">{{ $totalRewardBudget }} ZRK</div>
        <div class="text-sm text-white/50 mt-1">Total Reward Budget</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
    <!-- Add Task Form -->
    <div class="lg:col-span-2">
        <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-white/5 flex items-center gap-2">
                <span>🛒</span>
                <span class="font-bold">Add New Task</span>
            </div>
            <form method="POST" action="{{ route('admin.add-tasks.store') }}" class="p-5 space-y-4">
                @csrf
                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wide">Title</label>
                    <input type="text" name="title" required value="{{ old('title') }}"
                        class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#F53003] transition-colors"
                        placeholder="e.g. Explore Our App">
                </div>

                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wide">Task URL (short links accepted)</label>
                    <input type="url" name="link" required value="{{ old('link') }}"
                        class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#F53003] transition-colors"
                        placeholder="https://bit.ly/your-short-link">
                    <p class="mt-1 text-[11px] text-white/40">Paste the complete link from your link-shortener website, including https://.</p>
                </div>

                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wide">Reward ZRK</label>
                    <input type="number" name="reward_points" min="1" required value="{{ old('reward_points', 1) }}"
                        class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#F53003] transition-colors"
                        placeholder="1">
                </div>

                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wide">Completion method</label>
                    <select name="completion_mode" id="ad-completion-mode" required
                        class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#F53003] transition-colors">
                        <option value="click" {{ old('completion_mode', 'click') === 'click' ? 'selected' : '' }}>Claim by click</option>
                        <option value="time" {{ old('completion_mode') === 'time' ? 'selected' : '' }}>Claim after viewing time</option>
                    </select>
                </div>

                <div id="ad-view-duration-field">
                    <label class="text-xs text-white/50 uppercase tracking-wide">Required view time (seconds)</label>
                    <input type="number" name="view_duration_seconds" min="5" max="3600"
                        value="{{ old('view_duration_seconds', 15) }}"
                        class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#F53003] transition-colors">
                </div>

                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wide">Description</label>
                    <textarea name="description" rows="3"
                        class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#F53003] transition-colors"
                        placeholder="Short description of the ad">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wide">Task duration</label>
                    <select name="duration_days" required
                        class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#F53003] transition-colors">
                        @foreach([1, 7, 30] as $days)
                            <option value="{{ $days }}" @selected((int) old('duration_days', 30) === $days)>{{ $days }} {{ $days === 1 ? 'day' : 'days' }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-xs text-white/50 uppercase tracking-wide">Status</label>
                    <select name="status"
                        class="mt-1 w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-[#F53003] transition-colors">
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <button type="submit"
                    class="w-full bg-[#F53003] hover:bg-[#d42a02] transition-colors text-white font-semibold py-3 rounded-xl text-sm">
                    <i class="fas fa-plus mr-2"></i>Add Task
                </button>
            </form>
        </div>
    </div>

    <!-- Tasks List -->
    <div class="lg:col-span-3">
        <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span>📋</span>
                    <span class="font-bold">All Tasks</span>
                </div>
                <span class="text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $ads->count() }} total</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="text-white/40 text-xs uppercase border-t border-white/5">
                            <th class="px-5 py-3">#</th>
                            <th class="px-2 py-3">Title</th>
                            <th class="px-2 py-3">Reward</th>
                            <th class="px-2 py-3 text-center">Status</th>
                            <th class="px-2 py-3 text-center">Expires</th>
                            <th class="px-2 py-3 text-center">Action</th>
                            <th class="px-5 py-3 text-right">Added</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ads as $ad)
                        <tr class="border-t border-white/5 hover:bg-white/5 transition-colors">
                            <td class="px-5 py-3 text-white/40">{{ $ad->id }}</td>
                            <td class="px-2 py-3">
                                <div class="font-medium">{{ $ad->title }}</div>
                                @if($ad->description)
                                <div class="text-xs text-white/40 truncate max-w-[200px]">{{ $ad->description }}</div>
                                @endif
                                @if($ad->link)
                                <a href="{{ $ad->link }}" target="_blank" class="text-xs text-blue-400 hover:underline">link</a>
                                @endif
                                <div class="mt-1 text-[10px] text-white/40">
                                    {{ $ad->completion_mode === 'time' ? $ad->view_duration_seconds.' second view' : 'Click to claim' }}
                                </div>
                            </td>
                            <td class="px-2 py-3 text-yellow-400 font-semibold">@zrk($ad->reward_points) ZRK</td>
                            <td class="px-2 py-3 text-center">
                                <span class="px-2 py-0.5 rounded text-xs {{ $ad->status === 'active' ? 'bg-green-500/10 text-green-400' : 'bg-white/5 text-white/40' }}">
                                    {{ $ad->status }}
                                </span>
                            </td>
                            <td class="px-2 py-3 text-center text-xs text-white/55">{{ $ad->expires_at?->format('d M Y, H:i') ?? '—' }}<div class="text-[10px]">{{ $ad->duration_days }} days</div></td>
                            <td class="px-2 py-3 text-center">
                                <form method="POST" action="{{ route('admin.add-tasks.status', $ad) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $ad->status === 'active' ? 'inactive' : 'active' }}">
                                    <button type="submit" class="rounded-lg {{ $ad->status === 'active' ? 'bg-red-400/10 text-red-300 hover:bg-red-400/20' : 'bg-green-400/10 text-green-300 hover:bg-green-400/20' }} px-3 py-1.5 text-[10px] font-bold">
                                        {{ $ad->status === 'active' ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3 text-right text-white/40 text-xs">{{ $ad->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-white/30">No tasks added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const completionMode = document.getElementById('ad-completion-mode');
    const durationField = document.getElementById('ad-view-duration-field');
    function updateDurationField() {
        durationField.hidden = completionMode.value !== 'time';
    }
    completionMode.addEventListener('change', updateDurationField);
    updateDurationField();
</script>

<div class="mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6">
    Admin Panel &mdash; Add Tasks
</div>
@endsection
