@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.p2p-page{width:100%;max-width:980px;margin:14px auto 28px;color:#eff8ff}.p2p-hero{position:relative;overflow:hidden;padding:clamp(22px,6vw,42px);border:1px solid rgba(0,217,255,.2);border-radius:24px;background:radial-gradient(ellipse at 85% 0,rgba(0,169,255,.2),transparent 42%),radial-gradient(ellipse at 0 100%,rgba(124,58,237,.12),transparent 38%),linear-gradient(145deg,#102847,#071426 78%);box-shadow:0 18px 48px rgba(0,0,0,.24)}
.p2p-eyebrow{display:inline-flex;align-items:center;gap:8px;padding:7px 10px;border:1px solid rgba(0,217,255,.18);border-radius:99px;background:rgba(0,169,255,.08);color:#8eeaff;font-size:9px;font-weight:850;letter-spacing:.13em;text-transform:uppercase}.p2p-title{margin:18px 0 0;color:#f7fbff;font-size:clamp(29px,7vw,48px);font-weight:900;letter-spacing:-.05em;line-height:1.04}.p2p-title span{color:#65e5ff}.p2p-copy{max-width:620px;margin:12px 0 0;color:#a6bad2;font-size:13px;line-height:1.75}.p2p-badge{display:inline-flex;align-items:center;gap:8px;margin-top:22px;padding:11px 15px;border:1px solid rgba(251,191,36,.25);border-radius:13px;background:rgba(251,191,36,.08);color:#ffe28a;font-size:11px;font-weight:850}.p2p-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:14px}.p2p-card{padding:18px;border:1px solid rgba(64,156,255,.16);border-radius:18px;background:linear-gradient(145deg,rgba(16,35,65,.82),rgba(8,20,38,.9))}.p2p-icon{display:grid;width:40px;height:40px;place-items:center;border:1px solid rgba(0,217,255,.18);border-radius:13px;background:rgba(0,169,255,.11);color:#7ee9ff;font-size:15px}.p2p-card h2{margin:13px 0 0;color:#eff8ff;font-size:13px;font-weight:850}.p2p-card p{margin:6px 0 0;color:#91a9c7;font-size:10px;line-height:1.65}.p2p-note{display:flex;gap:10px;margin-top:14px;padding:13px 15px;border:1px solid rgba(0,217,255,.13);border-radius:14px;background:rgba(0,169,255,.045);color:#a5bad2;font-size:10px;line-height:1.6}.p2p-note i{margin-top:2px;color:#65e5ff}
@media(max-width:680px){.p2p-grid{grid-template-columns:1fr}.p2p-card{padding:15px}.p2p-title{font-size:34px}.p2p-copy{font-size:12px}}
@media(prefers-reduced-motion:no-preference){.p2p-orb{animation:p2pFloat 4s ease-in-out infinite alternate}@keyframes p2pFloat{from{transform:translateY(0)}to{transform:translateY(-5px)}}}
</style>

<main class="p2p-page">
    <section class="p2p-hero">
        <div class="p2p-eyebrow"><i class="fa-solid fa-arrow-right-arrow-left" aria-hidden="true"></i> Peer-to-peer marketplace</div>
        <h1 class="p2p-title">Trade directly.<br><span>When the network is ready.</span></h1>
        <p class="p2p-copy">We’re preparing a safer P2P experience for the Zerkun community. The marketplace will connect buyers and sellers with clearer offers, verified trader profiles, and a straightforward trade flow.</p>
        <div class="p2p-badge p2p-orb"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i> P2P trading · Coming soon</div>
    </section>

    <section class="p2p-grid" aria-label="Planned P2P marketplace features">
        <article class="p2p-card"><span class="p2p-icon"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span><h2>Verified traders</h2><p>Trader profiles and eligibility checks designed to help people make informed decisions.</p></article>
        <article class="p2p-card"><span class="p2p-icon"><i class="fa-solid fa-rectangle-list" aria-hidden="true"></i></span><h2>Clear offers</h2><p>Compare available buy and sell offers, limits, and payment details before starting a trade.</p></article>
        <article class="p2p-card"><span class="p2p-icon"><i class="fa-solid fa-lock" aria-hidden="true"></i></span><h2>Safer trade flow</h2><p>We’re working on clear steps and support guidance to make P2P transactions easier to follow.</p></article>
    </section>

    <aside class="p2p-note"><i class="fa-solid fa-circle-info" aria-hidden="true"></i><span>P2P trading is not available yet. No offers or applications are being accepted from this page. We’ll publish official availability and rules here when the marketplace is ready.</span></aside>
</main>
@endsection
