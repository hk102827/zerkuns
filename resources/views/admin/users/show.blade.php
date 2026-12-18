@extends('admin.layout')

@section('title', 'User Details')
@section('content')
<style>
.admin-profile-page{max-width:1000px;margin:0 auto}.admin-profile-page .profile-overview{overflow:hidden;border:1px solid rgba(40,145,255,.24);border-radius:22px;background:radial-gradient(circle at 100% 0%,rgba(0,169,255,.15),transparent 40%),linear-gradient(145deg,rgba(16,35,65,.92),rgba(8,20,38,.96));box-shadow:0 16px 42px rgba(0,0,0,.19),inset 0 1px rgba(255,255,255,.04)}.admin-profile-page .profile-identity{display:flex;align-items:center;gap:14px;padding:19px}.admin-profile-page .profile-avatar{display:grid;width:58px;height:58px;flex:0 0 auto;place-items:center;border:1px solid rgba(0,217,255,.38);border-radius:18px;background:linear-gradient(145deg,rgba(0,169,255,.26),rgba(8,20,38,.92));box-shadow:0 0 24px rgba(0,169,255,.16);color:#dffaff;font-size:22px;font-weight:850}.admin-profile-page .profile-identity-copy{min-width:0;flex:1}.admin-profile-page .profile-identity-copy h1{margin:0;overflow-wrap:anywhere;color:#f5f9ff;font-size:19px;font-weight:800;letter-spacing:-.025em}.admin-profile-page .profile-identity-copy p{margin:4px 0 0;overflow-wrap:anywhere;color:#8da6c5;font-size:12px}.admin-profile-page .profile-stat-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px;padding:0 19px 19px}.admin-profile-page .profile-stat{min-width:0;padding:12px;border:1px solid rgba(40,145,255,.16);border-radius:14px;background:rgba(5,11,24,.4)}.admin-profile-page .profile-stat-label,.admin-profile-page .profile-detail-label{color:#8da6c5;font-size:9px;font-weight:750;letter-spacing:.055em;text-transform:uppercase}.admin-profile-page .profile-stat-value{margin-top:7px;overflow-wrap:anywhere;color:#f5f9ff;font-size:14px;font-weight:800}.admin-profile-page .profile-detail{min-width:0;padding:11px 12px;border:1px solid rgba(40,145,255,.13);border-radius:12px;background:rgba(11,25,48,.58)}.admin-profile-page .profile-detail-value{margin-top:4px;overflow-wrap:anywhere;color:#deebf9;font-size:12px;font-weight:650}.admin-profile-page .account-summary-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px}.admin-profile-page .section-title{display:flex;align-items:center;gap:8px;margin:20px 0 10px;color:#eff8ff;font-size:15px;font-weight:800}.admin-profile-page .section-title i{color:#00d9ff}.admin-profile-page [class~="bg-white/5"][class*="rounded-2xl"],.admin-profile-page [class~="bg-white/5"][class*="rounded-xl"]{border-color:rgba(40,145,255,.16);background:linear-gradient(145deg,rgba(16,35,65,.72),rgba(8,20,38,.78))}.admin-profile-page [class~="border-white/10"][class*="rounded-2xl"],.admin-profile-page [class~="border-white/10"][class*="rounded-xl"]{border-color:rgba(40,145,255,.16)}@media(max-width:620px){.admin-profile-page .profile-stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:380px){.admin-profile-page .profile-identity{align-items:flex-start;gap:10px;padding:15px}.admin-profile-page .profile-avatar{width:48px;height:48px;border-radius:15px;font-size:19px}.admin-profile-page .profile-identity-copy h1{font-size:16px}.admin-profile-page .profile-stat-grid{padding-right:15px;padding-left:15px}.admin-profile-page .profile-stat{padding:10px}}
</style>

<div class="admin-profile-page space-y-6">
    <header class="profile-overview">
        <div class="profile-identity">
            <div class="profile-avatar" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div class="profile-identity-copy">
                <h1>{{ $user->name }}</h1>
                <p>{{ $user->email }}</p>
                <div class="mt-2 flex flex-wrap gap-2 text-[10px]">
                    <span class="rounded-full px-2.5 py-1 font-bold {{ $user->is_active ? 'bg-green-400/10 text-green-300' : 'bg-red-400/10 text-red-300' }}">{{ $user->is_active ? 'Active account' : 'Suspended account' }}</span>
                    <span class="rounded-full bg-white/5 px-2.5 py-1 text-white/60">{{ $user->email_verified_at ? 'Email verified' : 'Email not verified' }}</span>
                    <span class="rounded-full bg-white/5 px-2.5 py-1 text-white/60">Joined {{ $user->created_at?->format('d M Y, H:i') ?? '—' }}</span>
                </div>
            </div>
        </div>
        <div class="profile-stat-grid" aria-label="Account and mining statistics">
            @foreach([
                ['ZRK Address', $user->zrk_address],
                ['Joining date', $user->created_at?->format('d M Y') ?? '—'],
                ['Referral code', $user->referral_code ?: 'Not set'],
                ['Mining speed', number_format($details['miningSpeed'], 5, '.', ',') . ' ZRK/sec'],
                ['Mining time', $details['miningDuration']],
                ['Total team', number_format($details['totalTeam'])],
            ] as [$label, $value])
                <article class="profile-stat">
                    <div class="profile-stat-label">{{ $label }}</div>
                    <div class="profile-stat-value {{ $label === 'ZRK Address' ? 'break-all font-mono' : '' }}">{{ $value }}</div>
                </article>
            @endforeach
        </div>
        @if(!$user->is_active && ($user->suspension_reason || $user->suspended_at))
            <p class="border-t border-white/10 px-5 py-3 text-xs text-red-200/70">Suspension: {{ $user->suspension_reason ?: 'No reason recorded' }} @if($user->suspended_at)· {{ $user->suspended_at->format('d M Y, H:i') }}@endif</p>
        @endif
    </header>

    <div class="flex flex-wrap justify-end gap-2">
        <a href="{{ route('admin.users.manage', $user) }}" class="rounded-xl bg-[#F53003] px-4 py-2.5 text-sm font-bold"><i class="fas fa-user-gear mr-1" aria-hidden="true"></i>Manage Account</a>
        <a href="{{ route('admin.users') }}" class="rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold">All Users</a>
    </div>

    <section aria-label="Account summary">
        <h2 class="section-title"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i>Account Summary</h2>
        <div class="profile-overview p-4 sm:p-5">
            <div class="account-summary-grid">
                @foreach([
                    ['Total ZRK balance', \App\Support\ZrkFormatter::format($details['totalTokensFromRequestedSources']), 'text-cyan-300'],
                    ['Mined ZRK', \App\Support\ZrkFormatter::format($user->total_mined_tokens ?? 0), 'text-cyan-300'],
                    ['Referral earned ZRK', \App\Support\ZrkFormatter::format($details['referralEarningTokens']), 'text-green-300'],
                    ['Pro membership ZRK', \App\Support\ZrkFormatter::format($details['proMembershipTokens']), 'text-violet-300'],
                    ['Speed booster ZRK', \App\Support\ZrkFormatter::format($details['speedBoosterTokens']), 'text-cyan-300'],
                    ['Mining booster ZRK', \App\Support\ZrkFormatter::format($details['miningBoosterTokens']), 'text-blue-300'],
                    ['Task earned ZRK', \App\Support\ZrkFormatter::format($details['taskEarnedTokens']), 'text-orange-300'],
                    ['Lucky draw bought ZRK', \App\Support\ZrkFormatter::format($details['luckyDrawEntryTokens']), 'text-violet-300'],
                    ['Lucky draw win ZRK', \App\Support\ZrkFormatter::format($details['luckyDrawWonTokens']), 'text-yellow-300'],
                    ['Current balance', \App\Support\ZrkFormatter::format(\App\Http\Controllers\User\MinerController::dashboardBalanceForUser($user)), 'text-yellow-300'],
                    ['Sent ZRK', \App\Support\ZrkFormatter::format($details['sentTransfers']), 'text-orange-300'],
                    ['Received ZRK', \App\Support\ZrkFormatter::format($details['receivedTransfers']), 'text-green-300'],
                ] as [$label, $value, $color])
                    <article class="profile-detail">
                        <div class="profile-detail-label">{{ $label }}</div>
                        <div class="profile-detail-value {{ $color }}">{{ $value }} ZRK</div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section>
        <h2 class="section-title">Account &amp; Mining Details</h2>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['Referral code', $user->referral_code ?: 'Not set'],
                ['Referred by address', $details['referrerAddress'] ?: 'No referrer'],
                ['Direct referrals', number_format($details['referredUsers']->count())],
                ['Current weekly streak', number_format($details['currentWeeklyStreak']) . ' days'],
                ['Best weekly streak', number_format((int) ($user->best_streak ?? 0)) . ' days'],
                ['Last check-in', $user->last_checkin_date ? \Illuminate\Support\Carbon::parse($user->last_checkin_date)->format('d M Y') : 'Never'],
                ['Monthly active days', number_format((int) ($user->mining_active_days ?? 0)) . ' / ' . now()->daysInMonth],
                ['Monthly streak level', number_format((int) ($user->monthly_streak_bonus ?? 0)) . ' claims'],
                ['Mining level', number_format((int) ($user->mining_level ?? 1))],
                ['Total recorded mining time', number_format((int) ($user->total_clicks ?? 0)) . ' seconds'],
            ] as [$label, $value])
                <div class="rounded-xl border border-white/10 bg-white/5 p-4"><div class="text-[10px] font-bold uppercase tracking-wider text-white/45">{{ $label }}</div><div class="mt-1 break-words text-sm font-semibold text-white/85">{{ $value }}</div></div>
            @endforeach
        </div>
        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="rounded-xl border border-cyan-400/15 bg-white/5 p-4"><div class="text-[10px] font-bold uppercase tracking-wider text-white/45">Effective mining speed</div><div class="mt-1 text-xl font-extrabold text-cyan-200">{{ number_format($details['miningSpeed'], 5, '.', ',') }} ZRK/sec</div><div class="text-[10px] text-white/40">Active plan, daily Pro bonus and streak bonuses are included in the rate</div></div>
            <div class="rounded-xl border border-white/10 bg-white/5 p-4"><div class="text-[10px] font-bold uppercase tracking-wider text-white/45">Mining cycle status</div><div class="mt-1 text-sm font-bold {{ $details['isMining'] ? 'text-green-300' : 'text-white/65' }}">{{ $details['isMining'] ? 'Active' : 'Inactive' }}</div><div class="text-[10px] text-white/40">Started {{ $user->mining_started_at?->format('d M Y, H:i') ?? '—' }} · Ends {{ $user->mining_ends_at?->format('d M Y, H:i') ?? '—' }}</div>@if($details['isMining'])<div class="mt-1 text-[10px] text-cyan-200">Remaining {{ gmdate('H:i:s', $details['miningRemaining']) }}</div>@endif</div>
            <div class="rounded-xl border border-white/10 bg-white/5 p-4"><div class="text-[10px] font-bold uppercase tracking-wider text-white/45">Email / registration</div><div class="mt-1 text-sm font-semibold text-white/85">{{ $user->email_verified_at ? 'Verified' : 'Not verified' }}</div><div class="text-[10px] text-white/40">Created {{ $user->created_at?->format('d M Y, H:i') ?? '—' }} · Updated {{ $user->updated_at?->format('d M Y, H:i') ?? '—' }}</div></div>
        </div>
    </section>

    <section>
        <h2 class="section-title">Premium Details</h2>
        <div class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
            @foreach([
                ['Weekly streaks claimed', $details['claimedWeeklyStreaks']],
                ['Monthly streaks claimed', $details['claimedMonthlyStreaks']],
                ['Mining boosters bought', $details['timeBoosterCount']],
                ['Speed boosters bought', $details['speedBoosterCount']],
                ['Pro memberships bought', $details['proMembershipCount']],
            ] as [$label, $value])
                <article class="rounded-xl border border-white/10 bg-white/5 p-4">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-white/45">{{ $label }}</div>
                    <div class="mt-1 text-xl font-extrabold text-white">{{ number_format($value) }}</div>
                </article>
            @endforeach
        </div>
        <h2 class="section-title">Premiums</h2>
        <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
            <article class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                <h3 class="border-b border-white/10 px-5 py-4 font-bold"><i class="fas fa-crown mr-2 text-violet-300" aria-hidden="true"></i>Pro Memberships</h3>
                <div class="space-y-3 p-4">
                    @forelse($details['memberships'] as $membership)
                        @php
                            $proPlan = \App\Models\ProMembership::plans()[$membership->plan_id] ?? null;
                            $membershipActive = $membership->starts_at?->lte(now())
                                && (!$membership->expires_at || $membership->expires_at->gt(now()));
                        @endphp
                        <div class="rounded-xl border border-white/10 bg-black/10 p-3">
                            <div class="flex justify-between gap-2"><strong class="text-xs text-violet-200">{{ $proPlan['name'] ?? 'Pro ' . $membership->plan_id }}</strong><span class="text-[10px] {{ $membershipActive ? 'text-green-300' : 'text-white/45' }}">{{ $membershipActive ? 'Active' : 'Expired / scheduled' }}</span></div>
                            <div class="mt-1 text-[10px] text-white/55">+@zrk($proPlan['daily_bonus'] ?? 0) ZRK / 24 hours · 1 month auto-mining</div>
                            <div class="mt-1 text-[10px] text-white/55">Paid ${{ number_format((float) $membership->price_paid, 5) }} · @zrk($membership->token_reward ?? 0) reward ZRK</div>
                            <div class="mt-1 text-[10px] text-white/45">{{ $membership->starts_at?->format('d M Y, H:i') ?? '—' }} → {{ $membership->expires_at?->format('d M Y, H:i') ?? 'Lifetime' }}</div>
                        </div>
                    @empty
                        <p class="text-xs text-white/40">No Pro membership purchases.</p>
                    @endforelse
                </div>
            </article>
            <article class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                <h3 class="border-b border-white/10 px-5 py-4 font-bold"><i class="fas fa-rocket mr-2 text-cyan-300" aria-hidden="true"></i>Speed Booster Plans</h3>
                <div class="space-y-3 p-4">
                    @forelse($details['speedBoosts'] as $boost)
                        @php $plan = \App\Http\Controllers\User\BoostController::BOOSTERS[(int) $boost->boost_id] ?? null; @endphp
                        <div class="rounded-xl border border-white/10 bg-black/10 p-3"><div class="flex justify-between gap-2"><strong class="text-xs text-cyan-200">{{ $boost->name }}</strong><span class="text-[10px] text-green-300">${{ number_format((float) $boost->purchased_price, 5) }}</span></div><div class="mt-1 text-[10px] text-white/55">{{ $plan['multiplier'] ?? 1 }}x mining rate for one month + 1 month auto-mining · @zrk($boost->token_reward ?? 0) reward ZRK</div><div class="mt-1 text-[10px] text-white/40">Purchased {{ $boost->created_at?->format('d M Y, H:i') }}</div></div>
                    @empty
                        <p class="text-xs text-white/40">No speed booster purchases.</p>
                    @endforelse
                </div>
            </article>
            <article class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                <h3 class="border-b border-white/10 px-5 py-4 font-bold"><i class="fas fa-clock mr-2 text-blue-300" aria-hidden="true"></i>Mining Time Expand</h3>
                <div class="space-y-3 p-4">
                    @forelse($details['timeBoosts'] as $boost)
                        @php $plan = \App\Http\Controllers\User\BoostController::TIME_BOOSTERS[(int) $boost->boost_id] ?? null; @endphp
                        <div class="rounded-xl border border-white/10 bg-black/10 p-3"><div class="flex justify-between gap-2"><strong class="text-xs text-blue-200">{{ $boost->name }}</strong><span class="text-[10px] text-green-300">${{ number_format((float) $boost->purchased_price, 5) }}</span></div><div class="mt-1 text-[10px] text-white/55">{{ $plan['months'] ?? '—' }} months auto-mining + 2x rate for {{ $plan['months'] ?? '—' }} months · @zrk($boost->token_reward ?? 0) reward ZRK</div><div class="mt-1 text-[10px] text-white/40">Purchased {{ $boost->created_at?->format('d M Y, H:i') }}</div></div>
                    @empty
                        <p class="text-xs text-white/40">No time booster purchases.</p>
                    @endforelse
                </div>
            </article>
        </div>
    </section>

    <section>
        <h2 class="section-title">Referral Details</h2>
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <article class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                <h3 class="border-b border-white/10 px-5 py-4 font-bold">Direct referrals · {{ number_format($details['referredUsers']->count()) }}</h3>
                <div class="space-y-2 p-4">
                    @forelse($details['referredUsers'] as $referral)
                        @php $commissionRows = $details['referralsSent']->where('referred_user_id', $referral->id); @endphp
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-white/10 bg-black/10 p-3"><div><div class="text-xs font-bold text-white/85">{{ $referral->name }}</div><div class="break-all font-mono text-[10px] text-white/45">{{ $referral->email }} · {{ $referral->zrk_address }} · Joined {{ $referral->created_at?->format('d M Y') }}</div></div><div class="text-right text-[10px] text-green-300">@zrk($commissionRows->sum('commission')) earned ZRK</div></div>
                    @empty
                        <p class="text-xs text-white/40">No direct referrals.</p>
                    @endforelse
                </div>
            </article>
            <article class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                <h3 class="border-b border-white/10 px-5 py-4 font-bold">Referral commission by user and level</h3>
                <div class="space-y-2 p-4">
                    @forelse($details['referralsSent'] as $commission)
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-white/10 bg-black/10 p-3"><div><div class="text-xs font-bold text-white/85">{{ $commission->referredUser->name ?? 'Deleted user' }} <span class="text-white/40">· Level {{ $commission->level }}</span></div><div class="text-[10px] text-white/45">{{ $commission->referredUser->email ?? '' }} · Updated {{ $commission->updated_at?->format('d M Y, H:i') }}</div></div><div class="text-xs font-bold text-green-300">+@zrk($commission->commission) ZRK</div></div>
                    @empty
                        <p class="text-xs text-white/40">No commission records.</p>
                    @endforelse
                </div>
            </article>
        </div>
        <div class="mt-4 rounded-2xl border border-white/10 bg-white/5 p-5">
            <h3 class="font-bold">Referred by</h3>
            @forelse($details['referredBy'] as $referrer)
                <div class="mt-2 text-xs text-white/70">{{ $referrer->user->name ?? 'Unknown' }} · {{ $referrer->user->email ?? 'N/A' }} · Level {{ $referrer->level }}</div>
            @empty
                <p class="mt-2 text-xs text-white/45">No referrer commission record.</p>
            @endforelse
        </div>
    </section>

    <section>
        <h2 class="section-title">Streak Details</h2>
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <article class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                <h3 class="border-b border-white/10 px-5 py-4 font-bold">Weekly streak claims · {{ $details['weeklyStreakClaims']->count() }}</h3>
                <div class="max-h-96 space-y-2 overflow-y-auto p-4">
                    @forelse($details['weeklyStreakClaims'] as $claim)
                        <div class="flex items-center justify-between gap-2 rounded-xl border border-white/10 bg-black/10 p-3"><div class="text-xs text-white/75">Claimed {{ $claim->claimed_at?->format('d M Y, H:i') ?? '—' }}<div class="text-[10px] text-white/40">Streak day {{ number_format((int) $claim->streak_day) }}</div></div><strong class="text-xs text-orange-300">@zrk($claim->reward_points) ZRK</strong></div>
                    @empty
                        <p class="text-xs text-white/40">No weekly streak claims.</p>
                    @endforelse
                </div>
            </article>
            <article class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                <h3 class="border-b border-white/10 px-5 py-4 font-bold">Monthly streak levels · {{ $details['monthlyStreakHistory']->count() }} claims</h3>
                <div class="max-h-96 space-y-2 overflow-y-auto p-4">
                    @forelse($details['monthlyStreakHistory'] as $claim)
                        <div class="flex items-center justify-between gap-2 rounded-xl border border-white/10 bg-black/10 p-3"><div class="text-xs text-white/75">Claimed {{ $claim->claimed_at?->format('d M Y, H:i') ?? '—' }}</div><strong class="text-xs text-cyan-300">@zrk($claim->reward_points) ZRK</strong></div>
                    @empty
                        <p class="text-xs text-white/40">No monthly streak claims. These claims increase mining speed, not an instant ZRK balance.</p>
                    @endforelse
                </div>
            </article>
        </div>
    </section>

    <section>
        <h2 class="section-title">Lucky Draw</h2>
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <article class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                <h3 class="border-b border-white/10 px-5 py-4 font-bold">Entries · {{ $details['luckyDraws']->count() }} · @zrk($details['luckyDrawEntryTokens']) reward ZRK</h3>
                <div class="max-h-96 space-y-2 overflow-y-auto p-4">
                    @forelse($details['luckyDraws'] as $entry)
                        <div class="rounded-xl border border-white/10 bg-black/10 p-3"><div class="flex justify-between gap-2"><strong class="text-xs text-white/85">{{ $entry->luckyDraw->title ?? 'Lucky Draw' }}</strong><span class="text-[10px] text-cyan-200">{{ ucfirst($entry->status) }}</span></div><div class="mt-1 text-[10px] text-white/50">Month {{ $entry->luckyDraw->draw_month ?? '—' }} · Fee ${{ number_format((float) ($entry->luckyDraw->entry_fee ?? 0), 5) }}</div><div class="mt-1 text-[10px] text-white/40">Entered {{ $entry->created_at?->format('d M Y, H:i') }} · Reward @zrk($entry->token_reward ?? 0) ZRK</div></div>
                    @empty
                        <p class="text-xs text-white/40">No lucky draw entries.</p>
                    @endforelse
                </div>
            </article>
            <article class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                <h3 class="border-b border-white/10 px-5 py-4 font-bold">Winnings · {{ $details['luckyWins']->count() }} · @zrk($details['luckyDrawWonTokens']) opened-prize ZRK</h3>
                <div class="max-h-96 space-y-2 overflow-y-auto p-4">
                    @forelse($details['luckyWins'] as $win)
                        <div class="rounded-xl border border-white/10 bg-black/10 p-3"><div class="flex justify-between gap-2"><strong class="text-xs text-yellow-200">{{ $win->box_title ?: ($win->luckyDraw->title ?? 'Lucky Draw prize') }}</strong><span class="text-[10px] {{ in_array($win->status, ['confirmed', 'opened'], true) ? 'text-green-300' : 'text-yellow-300' }}">{{ ucfirst($win->status) }}</span></div><div class="mt-1 text-[10px] text-white/50">Draw {{ $win->luckyDraw->draw_month ?? '—' }} · Cash prize {{ $win->prize_amount !== null ? '$' . number_format((float) $win->prize_amount, 5) : '—' }}</div><div class="mt-1 text-[10px] text-white/40">Won {{ $win->created_at?->format('d M Y, H:i') }} · @zrk($win->token_reward ?? 0) ZRK{{ $win->opened_at ? ' · Credited ' . $win->opened_at->format('d M Y, H:i') : ' · Not yet credited' }}</div></div>
                    @empty
                        <p class="text-xs text-white/40">No lucky draw wins.</p>
                    @endforelse
                </div>
            </article>
        </div>
    </section>

    <section>
        <h2 class="section-title">Exchange History</h2>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            @foreach([
                ['Sent ZRK', $details['sentTransfers'], 'text-orange-300'],
                ['Received ZRK', $details['receivedTransfers'], 'text-green-300'],
            ] as [$label, $amount, $color])
                <article class="rounded-2xl border border-white/10 bg-white/5 p-4">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-white/45">{{ $label }}</div>
                    <div class="mt-2 text-2xl font-extrabold {{ $color }}">@zrk($amount)</div>
                    <div class="text-[10px] text-white/40">ZRK total</div>
                </article>
            @endforeach
        </div>
    </section>
</div>
@endsection
