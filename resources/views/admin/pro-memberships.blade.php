@extends('admin.layout')

@section('title', 'Pro Membership History')
@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <div class="text-white/70 text-sm uppercase tracking-wider">Pro Membership History</div>
            <div class="text-3xl font-extrabold mt-1">Pro Membership History</div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-white/50 hover:text-white flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl hover:bg-white/10 transition-colors">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <div class="text-3xl font-extrabold text-violet-300">{{ number_format($totalMemberships) }}</div>
                    <div class="text-sm text-white/60 mt-1">Total Pro Memberships Bought</div>
                </div>
                <i class="fas fa-crown text-violet-300/70 text-2xl" aria-hidden="true"></i>
            </div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <div class="text-3xl font-extrabold text-green-400 break-words">${{ number_format($totalRevenue, 5) }}</div>
                    <div class="text-sm text-white/60 mt-1">Total Spent on Pro Memberships</div>
                </div>
                <i class="fas fa-dollar-sign text-green-400/70 text-2xl" aria-hidden="true"></i>
            </div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <div class="text-3xl font-extrabold text-cyan-300">@zrk($totalMembershipTokens)</div>
                    <div class="text-sm text-white/60 mt-1">Pro Membership Bought ZRK</div>
                </div>
                <i class="fas fa-users text-cyan-300/70 text-2xl" aria-hidden="true"></i>
            </div>
        </div>
    </div>

    <section class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
        <div class="flex items-center justify-between border-b border-white/5 px-5 py-4">
            <span class="font-bold">Purchase Records</span>
            <span class="rounded-full bg-white/5 px-2 py-1 text-xs text-white/40">{{ $memberships->total() }} total</span>
        </div>
        <form method="GET" action="{{ route('admin.pro-membership-history') }}" class="flex flex-wrap items-end gap-3 p-4">
            <div class="min-w-[180px] flex-1">
                <label class="mb-1 block text-xs uppercase tracking-wider text-white/40">Search User</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..." class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-white/30 focus:border-violet-400/50 focus:outline-none">
            </div>
            <div class="min-w-[150px]">
                <label class="mb-1 block text-xs uppercase tracking-wider text-white/40">Status</label>
                <select name="status" class="w-full rounded-xl border border-white/10 bg-[#151515] px-4 py-2.5 text-sm text-white">
                    <option value="">All memberships</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="expired" @selected(request('status') === 'expired')>Expired</option>
                </select>
            </div>
            <button type="submit" class="rounded-xl bg-violet-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-400"><i class="fas fa-filter mr-1"></i> Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-t border-white/5 text-xs uppercase text-white/40">
                        <th class="px-5 py-3">#</th>
                        <th class="px-2 py-3">User</th>
                        <th class="px-2 py-3">Plan</th>
                        <th class="px-2 py-3">Daily Bonus</th>
                        <th class="px-2 py-3">Duration</th>
                        <th class="px-2 py-3 text-right">Paid</th>
                        <th class="px-5 py-3 text-right">Status / Expiry</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($memberships as $membership)
                        @php
                            $plan = $plans[$membership->plan_id];
                            $active = $membership->starts_at->lte(now())
                                && (!$membership->expires_at || $membership->expires_at->gt(now()));
                        @endphp
                        <tr class="border-t border-white/5">
                            <td class="px-5 py-3 text-white/40">{{ $memberships->firstItem() + $loop->index }}</td>
                            <td class="px-2 py-3">
                                <div class="font-medium">{{ $membership->user->name ?? 'N/A' }}</div>
                                <div class="text-xs text-white/45">{{ $membership->user->email ?? 'N/A' }}</div>
                            </td>
                            <td class="px-2 py-3 font-semibold text-violet-300">{{ $plan['name'] }}</td>
                            <td class="px-2 py-3 text-yellow-300">+@zrk($plan['daily_bonus']) ZRK / 24 hours</td>
                            <td class="px-2 py-3 text-white/60">1 month</td>
                            <td class="px-2 py-3 text-right font-semibold text-green-400">${{ number_format($membership->price_paid, 5) }}</td>
                            <td class="px-5 py-3 text-right">
                                <span class="rounded-full {{ $active ? 'bg-green-400/15 text-green-300' : 'bg-white/10 text-white/50' }} px-2 py-1 text-[10px] font-bold">{{ $active ? 'Active' : 'Expired' }}</span>
                                <div class="mt-1 text-[10px] text-white/40">{{ $membership->expires_at?->format('d M Y, H:i') ?? 'Lifetime' }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-white/30">No Pro memberships found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($memberships->hasPages())
            <div class="border-t border-white/5 px-5 py-4">{{ $memberships->links() }}</div>
        @endif
    </section>
@endsection
