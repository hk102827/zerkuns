@extends('admin.layout')

@section('title', 'Manage Users')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div><div class="text-white/70 text-sm uppercase tracking-wider">Users</div><div class="text-3xl font-extrabold mt-1">Manage Users</div></div>
    <form method="GET" class="flex gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Search name, email or code" class="w-64 max-w-full rounded-xl bg-white/5 border border-white/10 px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:border-[#F53003]">
        <button class="rounded-xl bg-[#F53003] px-4 py-2.5 text-sm font-bold">Search</button>
    </form>
</div>
<div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 text-sm text-white/60">{{ $users->total() }} registered users</div>
    <div class="overflow-x-auto"><table class="w-full text-sm text-left">
        <thead><tr class="text-white/40 text-xs uppercase border-b border-white/5"><th class="px-5 py-3">User</th><th class="px-2 py-3">Available Balance</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
        <tbody>
        @forelse($users as $user)
                <tr class="border-t border-white/5"><td class="px-5 py-4"><div class="font-semibold">{{ $user->name }}</div><div class="text-xs text-white/40">{{ $user->email }}</div></td><td class="px-2 py-4 text-cyan-300 font-bold">@zrk(\App\Http\Controllers\User\MinerController::dashboardBalanceForUser($user)) ZRK</td><td class="px-5 py-4 text-right whitespace-nowrap"><a href="{{ route('admin.users.show', $user) }}" class="text-cyan-400 hover:text-cyan-300 font-semibold mr-4">Details</a><a href="{{ route('admin.users.manage', $user) }}" class="text-[#F53003] hover:text-orange-300 font-semibold">Manage</a></td></tr>
        @empty
        <tr><td colspan="3" class="px-5 py-10 text-center text-white/30">No users found.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($users->hasPages())<div class="px-5 py-4 border-t border-white/10">{{ $users->links() }}</div>@endif
</div>
@endsection
