@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.tk-page{width:100%;max-width:1040px;margin:14px auto 28px;color:#eff8ff}.tk-hero{position:relative;overflow:hidden;padding:clamp(22px,5vw,36px);border:1px solid rgba(0,217,255,.2);border-radius:24px;background:radial-gradient(ellipse at 92% 0,rgba(0,169,255,.2),transparent 42%),radial-gradient(ellipse at 0 100%,rgba(124,58,237,.12),transparent 38%),linear-gradient(145deg,#102847,#071426 78%);box-shadow:0 18px 48px rgba(0,0,0,.24)}
.tk-eyebrow{display:flex;align-items:center;gap:8px;color:#8eeaff;font-size:9px;font-weight:850;letter-spacing:.14em;text-transform:uppercase}.tk-title{margin:11px 0 0;color:#f7fbff;font-size:clamp(26px,6vw,42px);font-weight:900;letter-spacing:-.045em;line-height:1.05}.tk-description{max-width:700px;margin:10px 0 0;color:#a6bad2;font-size:12px;line-height:1.75}.tk-facts{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px;margin-top:22px}.tk-fact{padding:12px;border:1px solid rgba(64,156,255,.18);border-radius:14px;background:rgba(3,12,25,.35)}.tk-fact-label{color:#829bb9;font-size:8px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}.tk-fact-value{margin-top:5px;color:#f4f9ff;font-size:clamp(12px,2.4vw,16px);font-weight:850;overflow-wrap:anywhere}.tk-fact-value.cyan{color:#75e8ff}
.tk-section{margin-top:18px}.tk-section-head{display:flex;align-items:flex-end;justify-content:space-between;gap:12px;margin:0 2px 10px}.tk-section-title{margin:0;color:#eff8ff;font-size:16px;font-weight:850}.tk-section-copy{margin:4px 0 0;color:#8fa7c3;font-size:10px;line-height:1.6}.tk-total-pill{padding:7px 10px;border:1px solid rgba(0,217,255,.18);border-radius:99px;background:rgba(0,169,255,.08);color:#8eeaff;font-size:9px;font-weight:850;white-space:nowrap}
.tk-allocation-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.tk-allocation{padding:15px;border:1px solid rgba(64,156,255,.16);border-radius:17px;background:linear-gradient(145deg,rgba(16,35,65,.82),rgba(8,20,38,.92))}.tk-allocation-top{display:flex;align-items:flex-start;justify-content:space-between;gap:10px}.tk-allocation-name{color:#f3f8ff;font-size:12px;font-weight:850}.tk-allocation-value{color:#8eeaff;font-size:13px;font-weight:900;text-align:right;white-space:nowrap}.tk-allocation-value small{display:block;margin-top:3px;color:#849db9;font-size:9px;font-weight:700}.tk-track{height:7px;margin-top:12px;overflow:hidden;border-radius:99px;background:rgba(255,255,255,.08)}.tk-track span{display:block;height:100%;border-radius:inherit;background:linear-gradient(90deg,#087bff,#00d9ff)}.tk-allocation-copy{min-height:45px;margin:9px 0 0;color:#9bb2ce;font-size:10px;line-height:1.6}
.tk-roadmap{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}.tk-step{position:relative;padding:16px;border:1px solid rgba(64,156,255,.16);border-radius:17px;background:linear-gradient(145deg,rgba(16,35,65,.8),rgba(8,20,38,.92))}.tk-step-number{display:grid;width:29px;height:29px;place-items:center;border:1px solid rgba(0,217,255,.2);border-radius:9px;background:rgba(0,169,255,.12);color:#8eeaff;font-size:11px;font-weight:900}.tk-step h3{margin:11px 0 0;color:#f3f8ff;font-size:13px;font-weight:850}.tk-step p{margin:5px 0 0;color:#9bb2ce;font-size:10px;line-height:1.65}.tk-arrow{position:absolute;top:21px;right:17px;color:#4f86ae;font-size:13px}
.tk-note{display:flex;gap:10px;margin-top:13px;padding:12px 14px;border:1px solid rgba(0,217,255,.12);border-radius:13px;background:rgba(0,169,255,.04);color:#9bb2ce;font-size:9px;line-height:1.6}.tk-note i{flex:0 0 auto;margin-top:2px;color:#52dbff}
.tk-social{margin-top:18px;padding:16px;border:1px solid rgba(64,156,255,.16);border-radius:18px;background:linear-gradient(145deg,rgba(16,35,65,.82),rgba(8,20,38,.92))}.tk-social-head{display:flex;align-items:flex-end;justify-content:space-between;gap:12px}.tk-social-title{margin:0;color:#eff8ff;font-size:15px;font-weight:850}.tk-social-copy{margin:4px 0 0;color:#8fa7c3;font-size:9px}.tk-social-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:8px;margin-top:12px}.tk-social-link{display:flex;aspect-ratio:1.15;min-height:64px;align-items:center;justify-content:center;flex-direction:column;gap:7px;border:1px solid rgba(64,156,255,.16);border-radius:14px;background:rgba(3,12,25,.38);color:#aeefff;text-decoration:none;transition:.18s ease}.tk-social-link i{font-size:21px}.tk-social-link span{font-size:8px;font-weight:850}.tk-social-link:hover{transform:translateY(-2px);border-color:rgba(0,217,255,.42);background:rgba(0,169,255,.12);color:#75e8ff}
@media(max-width:680px){.tk-facts{grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}.tk-fact{padding:9px}.tk-fact-label{font-size:7px}.tk-facts .tk-fact-value{font-size:11px}.tk-allocation-grid,.tk-roadmap{grid-template-columns:1fr}.tk-allocation-copy{min-height:0}.tk-section-head{align-items:flex-start}.tk-total-pill{font-size:8px}.tk-social-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.tk-social-link{aspect-ratio:auto;min-height:72px}}
@media(prefers-reduced-motion:reduce){.tk-track span{transition:none}}
</style>

<main class="tk-page">
    <header class="tk-hero">
        <div class="tk-eyebrow"><i class="fa-solid fa-compass" aria-hidden="true"></i> Token plan · Roadmap</div>
        <h1 class="tk-title">Roadmap &amp; Tokenomics</h1>
        <p class="tk-description">Our official exchange reference price is 0.002 USDT. Listing at a higher price than the exchange reference price is the possibility we are building toward, but no listing price or market value is confirmed.</p>

        <section class="tk-facts" aria-label="OPEN token facts">
            <article class="tk-fact"><div class="tk-fact-label">Current Price</div><div class="tk-fact-value cyan">{{ number_format((float) config('zrk.premium_token_price'), 5) }} USDT</div></article>
            <article class="tk-fact"><div class="tk-fact-label">Listing Price</div><div class="tk-fact-value">Coming Soon</div></article>
            <article class="tk-fact"><div class="tk-fact-label">Listing Date</div><div class="tk-fact-value">Coming Soon</div></article>
        </section>
    </header>

    <section class="tk-section" aria-labelledby="allocationTitle">
        <div class="tk-section-head">
            <div><h2 class="tk-section-title" id="allocationTitle">100% supply allocation</h2><p class="tk-section-copy">The complete 1,000,000,000 OPEN supply is divided into four planned allocations totaling exactly 100%.</p></div>
            <span class="tk-total-pill">1B OPEN total</span>
        </div>
        <div class="tk-allocation-grid">
            <article class="tk-allocation">
                <div class="tk-allocation-top"><h3 class="tk-allocation-name">Mining rewards</h3><div class="tk-allocation-value">60%<small>600,000,000 OPEN</small></div></div>
                <div class="tk-track" role="img" aria-label="60 percent allocation"><span style="width:60%"></span></div>
                <p class="tk-allocation-copy">The largest 60% share is reserved for community miners and app activity, including mining, referrals and completed tasks. This pool forms the main reward base for active users.</p>
            </article>
            <article class="tk-allocation">
                <div class="tk-allocation-top"><h3 class="tk-allocation-name">Liquidity &amp; listings</h3><div class="tk-allocation-value">30%<small>300,000,000 OPEN</small></div></div>
                <div class="tk-track" role="img" aria-label="30 percent allocation"><span style="width:30%"></span></div>
                <p class="tk-allocation-copy">The 30% liquidity and exchange allocation is planned to support future trading availability and healthy market activity. It may help the project grow toward public exchange access.</p>
            </article>
            <article class="tk-allocation">
                <div class="tk-allocation-top"><h3 class="tk-allocation-name">Sponsors &amp; partners</h3><div class="tk-allocation-value">5%<small>50,000,000 OPEN</small></div></div>
                <div class="tk-track" role="img" aria-label="5 percent allocation"><span style="width:5%"></span></div>
                <p class="tk-allocation-copy">The 5% partner allocation is planned for campaigns, sponsored opportunities and approved community partnerships.</p>
            </article>
            <article class="tk-allocation">
                <div class="tk-allocation-top"><h3 class="tk-allocation-name">Team</h3><div class="tk-allocation-value">5%<small>50,000,000 OPEN</small></div></div>
                <div class="tk-track" role="img" aria-label="5 percent allocation"><span style="width:5%"></span></div>
                <p class="tk-allocation-copy">The remaining 5% is assigned to the project team allocation, supporting long-term development, operations and ecosystem growth.</p>
            </article>
        </div>
    </section>

    <section class="tk-section" aria-labelledby="roadmapTitle">
        <div class="tk-section-head"><div><h2 class="tk-section-title" id="roadmapTitle">Road to listing</h2><p class="tk-section-copy">The community is building toward an exchange listing. The listing price and date are not announced yet, and the platform may continue growing before confirmation.</p></div></div>
        <div class="tk-roadmap">
            <article class="tk-step"><span class="tk-step-number">1</span><i class="tk-arrow fa-solid fa-arrow-right" aria-hidden="true"></i><h3>Mine</h3><p>Community members earn from the 600 million OPEN mining rewards pool.</p></article>
            <article class="tk-step"><span class="tk-step-number">2</span><i class="tk-arrow fa-solid fa-arrow-right" aria-hidden="true"></i><h3>Grow</h3><p>Stay active in the ecosystem as development, community growth and the 100% supply plan move forward.</p></article>
            <article class="tk-step"><span class="tk-step-number">3</span><h3>Listing Potential</h3><p>Listings may open at a price higher than the current 0.002 USDT exchange reference price, subject to future market conditions and confirmation.</p></article>
        </div>
    </section>

    <aside class="tk-note"><i class="fa-solid fa-circle-info" aria-hidden="true"></i><span>The 100% allocation above is the planned division of the 1,000,000,000 OPEN supply. The current official exchange reference price is 0.002 USDT; a higher future listing price is possible and desired, but is not confirmed. Listing price and listing date will be announced when confirmed.</span></aside>

    <section class="tk-social" aria-labelledby="officialSocialTitle">
        <div class="tk-social-head">
            <div><h2 class="tk-social-title" id="officialSocialTitle">Official Social Media</h2><p class="tk-social-copy">Follow Zerkun for updates, announcements and community news.</p></div>
        </div>
        <div class="tk-social-grid">
            <a class="tk-social-link" href="{{ config('social.facebook') }}" target="_blank" rel="noopener noreferrer" aria-label="Zerkun on Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i><span>Facebook</span></a>
            <a class="tk-social-link" href="{{ config('social.whatsapp') }}" target="_blank" rel="noopener noreferrer" aria-label="Zerkun on WhatsApp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span>WhatsApp</span></a>
            <a class="tk-social-link" href="{{ config('social.instagram') }}" target="_blank" rel="noopener noreferrer" aria-label="Zerkun on Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i><span>Instagram</span></a>
            <a class="tk-social-link" href="{{ config('social.tiktok') }}" target="_blank" rel="noopener noreferrer" aria-label="Zerkun on TikTok"><i class="fa-brands fa-tiktok" aria-hidden="true"></i><span>TikTok</span></a>
            <a class="tk-social-link" href="{{ config('social.telegram') }}" target="_blank" rel="noopener noreferrer" aria-label="Zerkun on Telegram"><i class="fa-brands fa-telegram" aria-hidden="true"></i><span>Telegram</span></a>
            <a class="tk-social-link" href="{{ config('social.x') }}" target="_blank" rel="noopener noreferrer" aria-label="Zerkun on X"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i><span>X / Twitter</span></a>
        </div>
    </section>
</main>
@endsection
