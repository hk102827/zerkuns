@php $activeNav = 'profile'; @endphp
@extends('layouts.user-shell')

@section('content')
    <style>
        .profile-page { max-width:860px; margin:0 auto; padding-top:8px; }
        .profile-overview { overflow:hidden; border:1px solid rgba(40,145,255,.24); border-radius:22px; background:radial-gradient(circle at 100% 0%,rgba(0,169,255,.15),transparent 40%),linear-gradient(145deg,rgba(16,35,65,.92),rgba(8,20,38,.96)); box-shadow:0 16px 42px rgba(0,0,0,.19),inset 0 1px rgba(255,255,255,.04); }
        .profile-identity { display:flex; align-items:center; gap:14px; padding:19px; }
        .profile-avatar { display:grid; width:58px; height:58px; flex:0 0 auto; place-items:center; border:1px solid rgba(0,217,255,.38); border-radius:18px; background:linear-gradient(145deg,rgba(0,169,255,.26),rgba(8,20,38,.92)); box-shadow:0 0 24px rgba(0,169,255,.16); color:#dffaff; font-size:22px; font-weight:850; }
        .profile-identity-copy { min-width:0; flex:1; }
        .profile-identity-copy h1 { margin:0; overflow-wrap:anywhere; color:#f5f9ff; font-size:19px; font-weight:800; letter-spacing:-.025em; }
        .profile-identity-copy p { margin:4px 0 0; overflow-wrap:anywhere; color:#8da6c5; font-size:12px; }
        .profile-status { flex:0 0 auto; padding:6px 9px; border:1px solid rgba(32,230,160,.2); border-radius:999px; background:rgba(32,230,160,.08); color:#72f1c0; font-size:9px; font-weight:800; letter-spacing:.06em; }
        .profile-status.offline { border-color:rgba(141,166,197,.18); background:rgba(141,166,197,.07); color:#9cb1ca; }
        .profile-stat-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:9px; padding:0 19px 19px; }
        .profile-stat { min-width:0; padding:12px; border:1px solid rgba(40,145,255,.16); border-radius:14px; background:rgba(5,11,24,.4); }
        .profile-stat-label { display:flex; align-items:center; gap:6px; color:#8da6c5; font-size:9px; font-weight:750; letter-spacing:.055em; text-transform:uppercase; }
        .profile-stat-label i { color:#00d9ff; font-size:11px; }
        .profile-stat-value { margin-top:7px; color:#f5f9ff; font-size:16px; font-weight:800; overflow-wrap:anywhere; }
        .profile-stat-value small { color:#00d9ff; font-size:10px; font-weight:700; }
        .profile-detail { min-width:0; padding:11px 12px; border:1px solid rgba(40,145,255,.13); border-radius:12px; background:rgba(11,25,48,.58); }
        .profile-detail-label { color:#7f99b7; font-size:9px; font-weight:750; letter-spacing:.07em; text-transform:uppercase; }
        .profile-detail-value { margin-top:4px; overflow-wrap:anywhere; color:#deebf9; font-size:12px; font-weight:650; }
        .profile-section-title { display:flex; align-items:center; gap:8px; margin:20px 0 10px; color:#eff8ff; font-size:13px; font-weight:800; }
        .profile-section-title i { color:#00d9ff; }
        .token-transfer-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
        .token-transfer-card { min-width:0; overflow:hidden; padding:15px; border:1px solid rgba(40,145,255,.18); border-radius:16px; background:linear-gradient(145deg,rgba(16,35,65,.72),rgba(8,20,38,.78)); }
        .token-transfer-heading { display:flex; align-items:center; gap:8px; color:#dcecff; font-size:11px; font-weight:800; }
        .token-transfer-heading i { color:#00d9ff; }
        .token-transfer-total { margin-top:8px; color:#f5f9ff; font-size:22px; font-weight:850; overflow-wrap:anywhere; }
        .token-transfer-caption { color:#8da6c5; font-size:10px; }
        .token-transfer-list { display:grid; gap:7px; margin-top:13px; }
        .token-transfer-empty { margin-top:12px; color:#8da6c5; font-size:10px; }
        @media(max-width:620px) {
            .profile-stat-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .token-transfer-grid { grid-template-columns:1fr; }
        }
        @media(max-width:380px) {
            .profile-identity { align-items:flex-start; gap:10px; padding:15px; }
            .profile-avatar { width:48px; height:48px; border-radius:15px; font-size:19px; }
            .profile-identity-copy h1 { font-size:16px; }
            .profile-status { padding:5px 7px; font-size:8px; }
            .profile-stat-grid { padding-right:15px; padding-left:15px; }
            .profile-stat { padding:10px; }
            .profile-stat-value { font-size:14px; }
        }
    </style>

    <div class="profile-page space-y-4">
        @if(session('success'))
            <div class="rounded-xl border border-green-400/20 bg-green-400/10 p-3 text-xs text-green-300">
                <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-xl border border-red-400/20 bg-red-400/10 p-3 text-xs text-red-300">
                <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <section class="profile-overview" aria-labelledby="accountOverview">
            <div class="profile-identity">
                <div class="profile-avatar" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div class="profile-identity-copy">
                    <h1 id="accountOverview">{{ $user->name }}</h1>
                    <p>{{ $user->email }}</p>
                </div>
                <span class="profile-status {{ $isMining ? '' : 'offline' }}">
                    <i class="fa-solid {{ $isMining ? 'fa-circle-play' : 'fa-circle-pause' }} mr-1" aria-hidden="true"></i>
                    {{ $isMining ? 'MINING' : 'IDLE' }}
                </span>
            </div>

            <div class="profile-stat-grid" aria-label="Account and mining statistics">
                <article class="profile-stat">
                    <div class="profile-stat-label"><i class="fa-solid fa-id-card" aria-hidden="true"></i>Personal Deposit Address</div>
                    <div class="profile-stat-value break-all font-mono">{{ $user->zrk_address }}</div>
                </article>
                <article class="profile-stat">
                    <div class="profile-stat-label"><i class="fa-solid fa-calendar" aria-hidden="true"></i>Joining date</div>
                    <div class="profile-stat-value">{{ $user->created_at?->format('d M Y') ?? '—' }}</div>
                </article>
                <article class="profile-stat">
                    <div class="profile-stat-label"><i class="fa-solid fa-ticket" aria-hidden="true"></i>Referral code</div>
                    <div class="profile-stat-value">{{ $user->referral_code ?: 'Not set' }}</div>
                </article>
                <article class="profile-stat">
                    <div class="profile-stat-label"><i class="fa-solid fa-gauge-high" aria-hidden="true"></i>Mining speed</div>
                    <div class="profile-stat-value">{{ number_format($miningSpeed, 5, '.', ',') }} <small>ZRK/sec</small></div>
                </article>
                <article class="profile-stat">
                    <div class="profile-stat-label"><i class="fa-solid fa-clock" aria-hidden="true"></i>Mining time</div>
                    <div class="profile-stat-value">{{ $miningDuration }}</div>
                </article>
                <article class="profile-stat">
                    <div class="profile-stat-label"><i class="fa-solid fa-users" aria-hidden="true"></i>Total team</div>
                    <div class="profile-stat-value">{{ indian_format($totalTeam) }}</div>
                </article>
            </div>
        </section>

        <h2 class="profile-section-title"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i>Account Summary</h2>
        <section class="profile-overview p-4 sm:p-5">
            <div class="grid grid-cols-2 gap-3 lg:grid-cols-3">
                <div class="profile-detail">
                    <div class="profile-detail-label">Total ZRK earning</div>
                    <div class="profile-detail-value"><span id="totalEarningText" data-total-offset="{{ $dashboardTotalEarning - (int) $user->points }}">@zrk($dashboardTotalEarning)</span> ZRK</div>
                    
                </div>
                <div class="profile-detail"><div class="profile-detail-label">Mined ZRK</div><div class="profile-detail-value"><span id="totalMinedText">@zrk($dashboardMined)</span> ZRK</div></div>
                <div class="profile-detail"><div class="profile-detail-label">Referral earned ZRK</div><div class="profile-detail-value">@zrk($referralEarningTokens)</div></div>
                <div class="profile-detail"><div class="profile-detail-label">Pro membership ZRK</div><div class="profile-detail-value">@zrk($proMembershipBoughtTokens)</div></div>
                <div class="profile-detail"><div class="profile-detail-label">Speed booster ZRK</div><div class="profile-detail-value">@zrk($speedBoosterBoughtTokens)</div></div>
                <div class="profile-detail"><div class="profile-detail-label">Mining booster ZRK</div><div class="profile-detail-value">@zrk($miningBoosterBoughtTokens)</div></div>
                <div class="profile-detail"><div class="profile-detail-label">Task earned ZRK</div><div class="profile-detail-value">@zrk($taskEarnedTokens)</div></div>
                <div class="profile-detail"><div class="profile-detail-label">Lucky draw bought ZRK</div><div class="profile-detail-value">@zrk($luckyDrawEntryTokens)</div></div>
                <div class="profile-detail"><div class="profile-detail-label">Lucky draw win ZRK</div><div class="profile-detail-value">@zrk($luckyDrawWonTokens)</div></div>
                <div class="profile-detail">
                    <div class="profile-detail-label">Current balance</div>
                    <div class="profile-detail-value"><span data-user-token-balance>@zrk($dashboardBalance)</span> ZRK</div>
                </div>
                <div class="profile-detail">
                    <div class="profile-detail-label">Sent ZRK</div>
                    <div class="profile-detail-value">@zrk($tokensSentTotal) ZRK</div>
                </div>
                <div class="profile-detail">
                    <div class="profile-detail-label">Received ZRK</div>
                    <div class="profile-detail-value">@zrk($tokensReceivedTotal) ZRK</div>
                </div>
            </div>
        </section>

        <h2 class="profile-section-title"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i>Premium details</h2>
        <section class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5" aria-label="Premium and streak purchase counts">
            @foreach([
                ['Weekly streaks claimed', $claimedWeeklyStreaks, 'fa-calendar-check'],
                ['Monthly streaks claimed', $claimedMonthlyStreaks, 'fa-calendar-days'],
                ['Mining boosters bought', $timeBoosterCount, 'fa-clock'],
                ['Speed boosters bought', $purchasedSpeedBoosts, 'fa-rocket'],
                ['Pro memberships bought', $purchasedProMemberships, 'fa-crown'],
            ] as [$label, $count, $icon])
                <article class="token-transfer-card">
                    <div class="token-transfer-heading"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i>{{ $label }}</div>
                    <div class="token-transfer-total">{{ number_format($count) }}</div>
                </article>
            @endforeach
        </section>

        <h2 class="profile-section-title"><i class="fa-solid fa-gem" aria-hidden="true"></i>Premiums</h2>
        <div class="grid grid-cols-1 gap-3 lg:grid-cols-3">
            

            <section class="token-transfer-card">
                <div class="token-transfer-heading"><i class="fa-solid fa-rocket" aria-hidden="true"></i>Mining boost</div>
                
                <div class="token-transfer-list">
                    @forelse($speedBoosters as $booster)
                        @php $speedPlan = \App\Http\Controllers\User\BoostController::BOOSTERS[(int) $booster->boost_id] ?? null; @endphp
                        <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                            <div class="flex items-start justify-between gap-2"><strong class="text-xs text-cyan-200">{{ $booster->name }}</strong><span class="text-[10px] text-green-300">${{ number_format((float) $booster->purchased_price, 5) }}</span></div>
                            <div class="mt-1 text-[10px] text-white/55">{{ $speedPlan['multiplier'] ?? 1 }}x mining rate for one month + one month auto-mining · {{ $booster->created_at?->format('d M Y, H:i') }}</div>
                            <div class="mt-1 text-[10px] text-white/40">@zrk($booster->token_reward ?? 0) reward ZRK</div>
                        </div>
                    @empty
                        <div class="token-transfer-empty">No boost mining purchases.</div>
                    @endforelse
                </div>
            </section>

            <section class="token-transfer-card">
                <div class="token-transfer-heading"><i class="fa-solid fa-clock" aria-hidden="true"></i>Time Expand</div>
                
                <div class="token-transfer-list">
                    @forelse($timeBoosters as $booster)
                        @php $timePlan = \App\Http\Controllers\User\BoostController::TIME_BOOSTERS[(int) $booster->boost_id] ?? null; @endphp
                        <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                            <div class="flex items-start justify-between gap-2"><strong class="text-xs text-blue-200">{{ $booster->name }}</strong><span class="text-[10px] text-green-300">${{ number_format((float) $booster->purchased_price, 5) }}</span></div>
                            <div class="mt-1 text-[10px] text-white/55">{{ $timePlan['months'] ?? '—' }} months auto-mining + 2x rate for {{ $timePlan['months'] ?? '—' }} months · {{ $booster->created_at?->format('d M Y, H:i') }}</div>
                            <div class="mt-1 text-[10px] text-white/40">@zrk($booster->token_reward ?? 0) reward ZRK</div>
                        </div>
                    @empty
                        <div class="token-transfer-empty">No time expand purchases.</div>
                    @endforelse
                </div>
            </section>

            <section class="token-transfer-card">
                <div class="token-transfer-heading"><i class="fa-solid fa-crown" aria-hidden="true"></i>Premium memberships</div>
                
                <div class="token-transfer-list">
                    @forelse($memberships as $membership)
                        @php $membershipPlan = \App\Models\ProMembership::plans()[$membership->plan_id] ?? null; @endphp
                        <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                            <div class="flex items-start justify-between gap-2"><strong class="text-xs text-violet-200">{{ $membershipPlan['name'] ?? 'Pro ' . $membership->plan_id }}</strong><span class="text-[10px] text-green-300">${{ number_format((float) $membership->price_paid, 5) }}</span></div>
                            <div class="mt-1 text-[10px] text-white/55">+@zrk($membershipPlan['daily_bonus'] ?? 0) ZRK / 24 hours · one month auto-mining</div>
                            <div class="mt-1 text-[10px] text-white/55">{{ $membership->starts_at?->format('d M Y') ?? '—' }} – {{ $membership->expires_at?->format('d M Y') ?? 'Lifetime' }}</div>
                            <div class="mt-1 text-[10px] text-white/40">@zrk($membership->token_reward ?? 0) reward ZRK</div>
                        </div>
                    @empty
                        <div class="token-transfer-empty">No Premium membership purchases.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <h2 class="profile-section-title"><i class="fa-solid fa-fire" aria-hidden="true"></i>Streak details</h2>
        <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
            <section class="token-transfer-card">
                <div class="token-transfer-heading"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i>Weekly streak claims · {{ $weeklyStreakClaims->count() }}</div>
                <div class="token-transfer-list max-h-80 overflow-y-auto pr-1">
                    @forelse($weeklyStreakClaims as $claim)
                        <div class="rounded-xl border border-white/10 bg-black/20 p-3"><div class="text-xs font-semibold text-white/80">Claimed {{ $claim->claimed_at?->format('d M Y, H:i') ?? '—' }}</div><div class="mt-1 text-[10px] text-green-200">Reward: @zrk($claim->reward_points) ZRK (day {{ number_format((int) $claim->streak_day) }})</div></div>
                    @empty
                        <div class="token-transfer-empty">No weekly streak claims yet.</div>
                    @endforelse
                </div>
            </section>
            <section class="token-transfer-card">
                <div class="token-transfer-heading"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i>Monthly streak claims · {{ $monthlyStreakHistory->count() }} total</div>
                <div class="token-transfer-list max-h-80 overflow-y-auto pr-1">
                    @forelse($monthlyStreakHistory as $claim)
                        <div class="rounded-xl border border-white/10 bg-black/20 p-3"><div class="text-xs font-semibold text-white/80">Claimed {{ $claim->claimed_at?->format('d M Y, H:i') ?? '—' }}</div><div class="mt-1 text-[10px] text-cyan-200">Reward: @zrk(200) ZRK</div></div>
                    @empty
                        <div class="token-transfer-empty">No monthly streak claims yet. Monthly streak raises mining speed, not an instant ZRK payout.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <h2 class="profile-section-title"><i class="fa-solid fa-ticket" aria-hidden="true"></i>Lucky Draw</h2>
        <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
            <section class="token-transfer-card">
                <div class="token-transfer-heading"><i class="fa-solid fa-ticket-simple" aria-hidden="true"></i>Entries · {{ $luckyDrawEntries->count() }} · @zrk($luckyDrawEntryTokens) ZRK</div>
                <div class="token-transfer-list max-h-96 overflow-y-auto pr-1">
                    @forelse($luckyDrawEntries as $entry)
                        <div class="rounded-xl border border-white/10 bg-black/20 p-3"><div class="flex items-start justify-between gap-2"><strong class="text-xs text-white/85">{{ $entry->luckyDraw->title ?? 'Lucky Draw' }}</strong><span class="text-[10px] text-cyan-200">{{ ucfirst($entry->status) }}</span></div><div class="mt-1 text-[10px] text-white/55">Draw month: {{ $entry->luckyDraw->draw_month ?? '—' }} · Entry fee: ${{ number_format((float) ($entry->luckyDraw->entry_fee ?? 0), 5) }}</div><div class="mt-1 text-[10px] text-white/45">Entered {{ $entry->created_at?->format('d M Y, H:i') }} · @zrk($entry->token_reward ?? 0) entry reward ZRK</div></div>
                    @empty
                        <div class="token-transfer-empty">No lucky draw entries.</div>
                    @endforelse
                </div>
            </section>
            <section class="token-transfer-card">
                <div class="token-transfer-heading"><i class="fa-solid fa-trophy" aria-hidden="true"></i>Winnings · {{ $luckyDrawWinnings->count() }} · @zrk($luckyDrawWonTokens) opened-prize ZRK</div>
                <div class="token-transfer-list max-h-96 overflow-y-auto pr-1">
                    @forelse($luckyDrawWinnings as $win)
                        <div class="rounded-xl border border-white/10 bg-black/20 p-3"><div class="flex items-start justify-between gap-2"><strong class="text-xs text-yellow-200">{{ $win->box_title ?: ($win->luckyDraw->title ?? 'Lucky Draw prize') }}</strong><span class="text-[10px] {{ in_array($win->status, ['confirmed', 'opened'], true) ? 'text-green-300' : 'text-yellow-300' }}">{{ ucfirst($win->status) }}</span></div><div class="mt-1 text-[10px] text-white/55">Draw month: {{ $win->luckyDraw->draw_month ?? '—' }} · Prize: {{ $win->prize_amount !== null ? '$' . number_format((float) $win->prize_amount, 5) : '—' }}</div><div class="mt-1 text-[10px] text-white/45">Won {{ $win->created_at?->format('d M Y, H:i') }} · @zrk($win->token_reward ?? 0) ZRK reward{{ $win->opened_at ? ' · Credited ' . $win->opened_at->format('d M Y, H:i') : ' · Not yet credited' }}</div></div>
                    @empty
                        <div class="token-transfer-empty">No lucky draw winnings.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <h2 class="profile-section-title"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>Account Settings</h2>
        <section class="rounded-2xl border border-cyan-400/20 bg-white/5 p-5">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <form method="POST" action="{{ route('user.exchanger-profile.name.update') }}" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <h3 class="text-sm font-bold text-white">Change name</h3>
                        <p class="mt-1 text-xs text-white/50">Update the name shown on your account.</p>
                    </div>
                    <label for="account-name" class="block text-xs font-semibold text-white/60">Account name</label>
                    <input id="account-name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white placeholder:text-white/35 outline-none focus:border-cyan-400/50">
                    <button type="submit" class="w-full rounded-xl bg-cyan-400 px-4 py-3 text-sm font-bold text-slate-950 hover:bg-cyan-300"><i class="fa-solid fa-floppy-disk mr-1" aria-hidden="true"></i> Save name</button>
                </form>

                <form method="POST" action="{{ route('user.exchanger-profile.password.update') }}" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <h3 class="text-sm font-bold text-white">Change password</h3>
                        <p class="mt-1 text-xs text-white/50">Enter your current password and choose a new one.</p>
                    </div>
                    <label for="current-password" class="block text-xs font-semibold text-white/60">Current password</label>
                    <input id="current-password" name="current_password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white outline-none focus:border-cyan-400/50">
                    <label for="new-password" class="block text-xs font-semibold text-white/60">New password</label>
                    <input id="new-password" name="password" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white outline-none focus:border-cyan-400/50">
                    <label for="confirm-password" class="block text-xs font-semibold text-white/60">Confirm new password</label>
                    <input id="confirm-password" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white outline-none focus:border-cyan-400/50">
                    <button type="submit" class="w-full rounded-xl bg-yellow-400 px-4 py-3 text-sm font-bold text-slate-950 hover:bg-yellow-300"><i class="fa-solid fa-key mr-1" aria-hidden="true"></i> Change password</button>
                    <a href="{{ route('password.request', ['email' => $user->email]) }}" class="block text-center text-xs font-semibold text-cyan-300 hover:text-cyan-200">Forgot your password? Email me a reset link</a>
                </form>
            </div>
        </section>

        <h2 class="profile-section-title"><i class="fa-solid fa-arrow-right-arrow-left" aria-hidden="true"></i>Exchange history</h2>
        <div class="token-transfer-grid">
            <section class="token-transfer-card" aria-label="ZRK sent">
                <div class="token-transfer-heading"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i>ZRK sent</div>
                <div class="token-transfer-total">@zrk($tokensSentTotal)</div>
                <div class="token-transfer-caption">ZRK sent in total</div>
            </section>

            <section class="token-transfer-card" aria-label="ZRK received">
                <div class="token-transfer-heading"><i class="fa-solid fa-inbox" aria-hidden="true"></i>ZRK received</div>
                <div class="token-transfer-total">@zrk($tokensReceivedTotal)</div>
                <div class="token-transfer-caption">ZRK received in total</div>
            </section>
        </div>

    </div>
@endsection
