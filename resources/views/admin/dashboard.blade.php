@extends('admin.layout')

@section('title', 'Dashboard')
@section('content')
    <style>
        .dashboard-page { min-width:0; }
        .dashboard-heading { margin-bottom:22px; }
        .dashboard-eyebrow { color:#8da6c5; font-size:10px; font-weight:750; letter-spacing:.12em; text-transform:uppercase; }
        .dashboard-title { margin-top:5px; color:#f5f9ff; font-size:clamp(24px,4vw,32px); font-weight:850; letter-spacing:-.035em; line-height:1.15; }
        .dashboard-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; }
        .dashboard-section { margin-top:24px; }
        .dashboard-section-title { margin-bottom:11px; color:#dcecff; font-size:14px; font-weight:800; }
        .dashboard-stat { display:flex; min-width:0; min-height:112px; flex-direction:column; align-items:center; justify-content:center; padding:clamp(12px,2.2vw,20px); border:1px solid rgba(40,145,255,.17); border-radius:18px; background:linear-gradient(145deg,rgba(16,35,65,.72),rgba(8,20,38,.86)); box-shadow:inset 0 1px rgba(255,255,255,.025),0 12px 34px rgba(0,0,0,.09); text-align:center; }
        a.dashboard-stat { text-decoration:none; transition:transform .18s ease,border-color .18s ease; }
        a.dashboard-stat:hover { transform:translateY(-2px); border-color:rgba(0,217,255,.38); }
        .dashboard-stat-value { max-width:100%; color:#f5f9ff; font-size:clamp(18px,2.4vw,29px); font-variant-numeric:tabular-nums; font-weight:850; line-height:1.2; overflow-wrap:anywhere; }
        .dashboard-stat-label { margin-top:6px; color:#8da6c5; font-size:clamp(10px,1.2vw,12px); font-weight:600; line-height:1.35; }
        .dashboard-token-breakdown { display:grid; width:100%; gap:4px; margin-top:10px; padding-top:9px; border-top:1px solid rgba(40,145,255,.12); text-align:left; }
        .dashboard-token-breakdown-row { display:flex; align-items:center; justify-content:space-between; gap:7px; color:#8da6c5; font-size:9px; line-height:1.35; }
        .dashboard-token-breakdown-row strong { color:#dcecff; font-size:9px; font-weight:800; white-space:nowrap; }
        .dashboard-stat-value--users { color:#59cfff; }
        .dashboard-stat-value--tokens { color:#facc15; }
        .dashboard-stat-value--earnings { color:#34d399; font-size:clamp(15px,2vw,23px); }
        .dashboard-stat-value--referrals { color:#818cf8; }
        .dashboard-footer { margin-top:26px; padding:18px 8px 8px; border-top:1px solid rgba(40,145,255,.11); color:#7188a5; font-size:10px; text-align:center; }
        @media(max-width:760px) {
            .dashboard-stats { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
            .dashboard-stat { min-height:100px; border-radius:15px; }
            .dashboard-heading { margin-bottom:17px; }
        }
        @media(max-width:360px) {
            .dashboard-stats { gap:8px; }
            .dashboard-stat { min-height:90px; padding:10px 7px; }
            .dashboard-stat-value { font-size:18px; }
            .dashboard-stat-value--earnings { font-size:15px; }
            .dashboard-stat-label { font-size:9px; }
            .dashboard-section-title { font-size:12px; }
        }
    </style>

    <section class="dashboard-page" aria-labelledby="adminDashboardTitle">
        <header class="dashboard-heading">
            <div class="dashboard-eyebrow">Dashboard</div>
            <h1 class="dashboard-title" id="adminDashboardTitle">Overview</h1>
        </header>

        <section class="dashboard-section" aria-labelledby="tokenStatsTitle">
            <h2 class="dashboard-section-title" id="tokenStatsTitle">Main Overview</h2>
            <div class="dashboard-stats" aria-label="ZRK and referral statistics">
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--users">{{ number_format($totalUsers) }}</div>
                    <div class="dashboard-stat-label">Total Users</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--tokens">@zrk($totalMinedTokens)</div>
                    <div class="dashboard-stat-label">Total Mined ZRK</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--tokens">@zrk($totalReferralEarningTokens)</div>
                    <div class="dashboard-stat-label">Referrals Earnings</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--tokens">@zrk($totalLuckyDrawBoughtTokens)</div>
                    <div class="dashboard-stat-label">Lucky Draw Bought</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--tokens">@zrk($totalLuckyDrawWonTokens)</div>
                    <div class="dashboard-stat-label">Lucky Draw Winning Tokens</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--tokens">@zrk($totalProMembershipTokens)</div>
                    <div class="dashboard-stat-label">Pro Membership Tokens</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--tokens">@zrk($totalSpeedBoosterTokens)</div>
                    <div class="dashboard-stat-label">Speed Booster Tokens</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--tokens">@zrk($totalTimeBoosterTokens)</div>
                    <div class="dashboard-stat-label">Time Booster Tokens</div>
                </article>

                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--tokens">@zrk($totalTaskTokens)</div>
                    <div class="dashboard-stat-label">Task Earnings</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--tokens">@zrk($totalAddedTokens)</div>
                    <div class="dashboard-stat-label">Added ZRK</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--tokens">@zrk($totalSubtractedTokens)</div>
                    <div class="dashboard-stat-label">Subtracted ZRK </div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--tokens">@zrk($totalTokenSources)</div>
                    <div class="dashboard-stat-label">Total Overall Tokens</div>
                    
                </article>
            </div>
        </section>

        <section class="dashboard-section" aria-labelledby="purchaseStatsTitle">
            <h2 class="dashboard-section-title" id="purchaseStatsTitle">Premiums Overview</h2>
            <div class="dashboard-stats" aria-label="Purchase and service counts">
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value">{{ number_format($totalLuckyDrawBoughtCount) }}</div>
                    <div class="dashboard-stat-label">Lucky Draws Bought</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value">{{ number_format($totalProMemberships) }}</div>
                    <div class="dashboard-stat-label">Pro Memberships Bought</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value">{{ number_format($totalSpeedBoosters) }}</div>
                    <div class="dashboard-stat-label">Speed Boosters Bought</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value">{{ number_format($totalTimeBoosters) }}</div>
                    <div class="dashboard-stat-label">Time Boosters Bought</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value">{{ number_format($totalCompletedPromotions) }}</div>
                    <div class="dashboard-stat-label">Completed Paid Promotions</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value">{{ number_format($totalCollaborationHistory) }}</div>
                    <div class="dashboard-stat-label">Paid Collaboration History</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value">{{ number_format($totalExchangers) }}</div>
                    <div class="dashboard-stat-label">Approved Exchangers</div>
                </article>
            </div>
        </section>

        <section class="dashboard-section" aria-labelledby="revenueStatsTitle">
            <h2 class="dashboard-section-title" id="revenueStatsTitle">Earning Overview</h2>
            <div class="dashboard-stats" aria-label="Revenue statistics">
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--earnings">${{ number_format($totalLuckyDrawRevenue, 5) }}</div>
                    <div class="dashboard-stat-label">Lucky Draw Revenue</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--earnings">${{ number_format($totalProMembershipRevenue, 5) }}</div>
                    <div class="dashboard-stat-label">Pro Membership Revenue</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--earnings">${{ number_format($totalSpeedBoosterRevenue, 5) }}</div>
                    <div class="dashboard-stat-label">Speed Booster Revenue</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--earnings">${{ number_format($totalTimeBoosterRevenue, 5) }}</div>
                    <div class="dashboard-stat-label">Time Booster Revenue</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--earnings">${{ number_format($totalCompletedPromotionRevenue, 5) }}</div>
                    <div class="dashboard-stat-label">Paid Promotions Revenue</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--earnings">${{ number_format($totalCollaborationRevenue, 5) }}</div>
                    <div class="dashboard-stat-label">Paid Collaboration Revenue</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--earnings">${{ number_format($totalExchangerRevenue, 5) }}</div>
                    <div class="dashboard-stat-label">Paid Exchanger Revenue</div>
                </article>
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--earnings">${{ number_format($totalPremiumRevenue, 5) }}</div>
                    <div class="dashboard-stat-label">Total Premium Revenue</div>
                </article>
               
                <article class="dashboard-stat">
                    <div class="dashboard-stat-value dashboard-stat-value--earnings">${{ number_format($totalEarningRevenue, 5) }}</div>
                    <div class="dashboard-stat-label">Total Earning Revenue</div>
                </article>
            </div>
        </section>

        <footer class="dashboard-footer">Admin Panel &mdash; Data refreshes on page load</footer>
    </section>
@endsection
