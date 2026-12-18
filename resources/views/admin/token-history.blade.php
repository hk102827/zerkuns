@extends('admin.layout')

@section('title', $historyTitle)
@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <div class="text-white/70 text-sm uppercase tracking-wider">ZRK accounting</div>
            <h1 class="mt-1 text-3xl font-extrabold">{{ $historyTitle }}</h1>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="rounded-xl bg-white/5 px-4 py-2.5 text-sm text-white/60 hover:bg-white/10">
            <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Dashboard
        </a>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <article class="rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
            <div class="text-3xl font-extrabold text-cyan-300">@zrk($totalAmount)</div>
            <div class="mt-1 text-sm text-white/60">Total ZRK in this history</div>
        </article>
        <article class="rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
            <div class="text-3xl font-extrabold text-white">{{ number_format($records->total()) }}</div>
            <div class="mt-1 text-sm text-white/60">Recorded entries</div>
        </article>
    </div>

    <section class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
        <div class="border-b border-white/5 p-4">
            <form method="GET" class="flex flex-wrap items-end gap-3">
                <div class="min-w-[220px] flex-1">
                    <label for="zrk-history-search" class="mb-1 block text-xs uppercase tracking-wider text-white/50">Search {{ $historyType === 'tasks' ? 'user or task' : 'user' }}</label>
                    <input id="zrk-history-search" type="search" name="search" value="{{ request('search') }}" placeholder="Name, email{{ $historyType === 'tasks' ? ' or task title' : '' }}"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-white placeholder-white/30">
                </div>
                <button class="rounded-xl bg-[#F53003] px-5 py-2.5 text-sm font-semibold text-white" type="submit">
                    <i class="fas fa-search mr-1" aria-hidden="true"></i> Search
                </button>
                @if(request('search'))
                    <a href="{{ url()->current() }}" class="px-3 py-2.5 text-sm text-white/50 hover:text-white">Clear</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/5 text-xs uppercase text-white/40">
                        <th class="px-5 py-3">User</th>
                        <th class="px-3 py-3">{{ $historyType === 'tasks' ? 'Task' : 'Details' }}</th>
                        @if($historyType === 'tasks')<th class="px-3 py-3">Type</th>@else<th class="px-3 py-3">Admin</th>@endif
                        <th class="px-3 py-3 text-right">ZRK</th>
                        <th class="px-5 py-3 text-right">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                        <tr class="border-t border-white/5">
                            @if($historyType === 'tasks')
                                <td class="px-5 py-3">
                                    <div class="font-semibold">{{ $record->user_name }}</div>
                                    <div class="text-xs text-white/40">{{ $record->user_email }}</div>
                                </td>
                                <td class="px-3 py-3">{{ $record->item_title }}</td>
                                <td class="px-3 py-3 text-white/50">{{ $record->task_type }}</td>
                                <td class="px-3 py-3 text-right font-bold text-cyan-300">+@zrk($record->amount)</td>
                                <td class="px-5 py-3 text-right text-xs text-white/50">{{ \Illuminate\Support\Carbon::parse($record->completed_at)->format('d M Y, H:i') }}</td>
                            @else
                                <td class="px-5 py-3">
                                    <div class="font-semibold">{{ $record->user->name ?? 'Deleted user' }}</div>
                                    <div class="text-xs text-white/40">{{ $record->user->email ?? 'N/A' }}</div>
                                </td>
                                <td class="px-3 py-3">{{ $record->reason ?: 'Manual adjustment' }}</td>
                                <td class="px-3 py-3 text-white/50">{{ $record->admin->name ?? 'Deleted admin' }}</td>
                                <td class="px-3 py-3 text-right font-bold {{ $historyType === 'add' ? 'text-emerald-300' : 'text-red-300' }}">
                                    {{ $historyType === 'add' ? '+' : '−' }}@zrk($record->amount)
                                </td>
                                <td class="px-5 py-3 text-right text-xs text-white/50">{{ $record->created_at->format('d M Y, H:i') }}</td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-white/40">No entries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($records->hasPages())
            <div class="border-t border-white/5 px-5 py-4">{{ $records->links() }}</div>
        @endif
    </section>
@endsection
