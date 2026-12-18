@php($title = 'Terms & Conditions — Zerkun')
@extends('layouts.auth')

@section('auth-content')
<style>
.legal-page{width:100%;max-width:860px;margin:0 auto;padding:10px 0 28px;color:#dcecff}
.legal-hero,.legal-section{border:1px solid rgba(0,217,255,.16);border-radius:18px;background:linear-gradient(145deg,rgba(16,35,65,.82),rgba(8,20,38,.9));box-shadow:inset 0 1px rgba(255,255,255,.025)}
.legal-hero{padding:22px;background:radial-gradient(ellipse at 92% 0%,rgba(0,169,255,.17),transparent 42%),linear-gradient(145deg,#102847,#091629 76%)}
.legal-kicker{color:#8eeaff;font-size:9px;font-weight:800;letter-spacing:.13em;text-transform:uppercase}
.legal-title{margin-top:7px;color:#f5f9ff;font-size:clamp(23px,5vw,32px);font-weight:850;letter-spacing:-.03em}
.legal-updated{margin-top:7px;color:#8da6c5;font-size:11px}
.legal-intro{margin-top:14px;color:#b8cce4;font-size:12px;line-height:1.75}
.legal-sections{display:grid;gap:10px;margin-top:12px}
.legal-section{padding:16px}
.legal-section h2{color:#eff8ff;font-size:13px;font-weight:800}
.legal-section p,.legal-section li{margin-top:7px;color:#9bb2ce;font-size:11px;line-height:1.75}
.legal-section ul{padding-left:18px;list-style:disc}
.legal-actions{display:flex;justify-content:space-between;gap:10px;margin-top:14px}
.legal-link{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:10px 13px;border:1px solid rgba(0,217,255,.2);border-radius:11px;background:rgba(0,169,255,.09);color:#8eeaff;font-size:11px;font-weight:800;text-decoration:none}
.legal-link.primary{border:0;background:linear-gradient(100deg,#087bff,#00a9ff 66%,#00d9ff);color:#041422}
@media(max-width:420px){.legal-hero{padding:18px}.legal-section{padding:14px}.legal-actions{flex-direction:column}.legal-link{width:100%}}
</style>

<main class="legal-page">
    <header class="legal-hero">
        <div class="legal-kicker"><i class="fa-solid fa-file-contract" aria-hidden="true"></i> Service rules</div>
        <h1 class="legal-title">Terms &amp; Conditions</h1>
        <p class="legal-updated">Last updated: December 7, 2026</p>
        <p class="legal-intro">These terms govern your Zerkun account and use of its mining, streak, referral, task, token purchase, transfer, trader, and collaboration features. Read them carefully before registering.</p>
    </header>

    <div class="legal-sections">
        <section class="legal-section"><h2>1. Eligibility and accounts</h2><p>You must be at least 18 years old and able to enter a binding agreement to use Zerkun. Provide accurate registration details, keep your login credentials secure, and use one account for yourself unless Zerkun expressly permits otherwise. You are responsible for activity performed through your account. Notify support promptly if you suspect unauthorized access.</p></section>
        <section class="legal-section"><h2>2. Platform features and rewards</h2><p>Zerkun provides digital mining-style activities, streaks, tasks, referrals, and account features. Reward calculations, feature availability, rates, thresholds, and rules may change as the platform evolves. Mining or displayed rewards are platform records and are not a promise of income, investment return, or market value. Do not use bots, scripts, automation, multiple accounts, or other methods to manipulate activity or rewards.</p></section>
        <section class="legal-section"><h2>3. Purchases, crypto payments, and refunds</h2><p>Purchases are charged at the price and in the supported asset/network shown at checkout. You must send the exact amount to the specified payment address and network. Crypto transfers are generally irreversible; incorrect addresses, assets, networks, late or insufficient payments may not be recoverable. A purchase is fulfilled only after provider verification. Refunds are not guaranteed and may be considered only where required by law or where Zerkun confirms a processing error.</p></section>
        <section class="legal-section"><h2>4. Tokens and transfers</h2><p>ZRK balances and rewards are digital platform units. They are not bank deposits, securities, or guaranteed cash equivalents, and their displayed value may change or may not be redeemable. Transfers must comply with platform limits and applicable law. You are responsible for checking recipient details before confirming a transfer.</p></section>
        <section class="legal-section"><h2>5. Referrals, tasks, and streaks</h2><p>Referral rewards, task rewards, and streak benefits are subject to the rules displayed in the relevant feature. Referral rewards are based on eligible activity rather than signup alone. Claims may be rejected or reversed when activity is duplicated, fraudulent, automated, or otherwise ineligible. Missing daily activity may reset a streak where the feature says so.</p></section>
        <section class="legal-section"><h2>6. Monthly ZRK Lucky Draw</h2><p>Lucky Draw participation requires a confirmed eligible purchase of ZRK worth the displayed 10 USDT entry fee. The draw is scheduled for the last day of each month. The platform selects approximately 5% of eligible participants, rounded up to a whole participant and subject to at least one winner when eligible participants exist. Each selected winner receives a randomly assigned ZRK prize worth between 200 and 500 USDT, calculated using the configured ZRK price at settlement.</p><p>Eligible non-winners remain in future monthly draws without repurchasing. After winning, a participant’s entry is no longer active; to participate in a later draw they must make a new qualifying 10 USDT purchase. Draw timing may be delayed for technical, payment-verification, compliance, or security reasons. Accounts found to use duplicate identities, automated participation, fraud, or other manipulation may be excluded and investigated.</p></section>
        <section class="legal-section"><h2>7. Trader/exchanger and collaboration features</h2><p>Trader/exchanger offers and collaboration submissions may require accurate details, identity documents, payment of a disclosed fee, and administrator review. Submission or payment does not guarantee approval, a transaction, a partnership, or a particular outcome. Users are responsible for independently evaluating other users and offers. Do not submit another person’s identity documents without authorization.</p></section>
        <section class="legal-section"><h2>8. Prohibited conduct and enforcement</h2><p>You may not violate laws, infringe rights, harass or deceive others, exploit bugs, interfere with service operation, misuse payment, referral, task, streak, or draw systems, or attempt unauthorized access. Zerkun may investigate, suspend or terminate accounts, withhold disputed rewards, or remove content where reasonably necessary to protect users, the platform, or comply with law.</p></section>
        <section class="legal-section"><h2>9. Availability, third parties, and disclaimers</h2><p>The service is provided on an “as available” basis. We do not guarantee uninterrupted access, error-free operation, any specific reward amount, token price, mining result, draw outcome, or third-party payment service. External links, payment providers, and user offers are operated by third parties and may have separate terms.</p></section>
        <section class="legal-section"><h2>10. Limitation and changes</h2><p>To the maximum extent allowed by applicable law, Zerkun is not liable for indirect or consequential loss, lost profits, market changes, irreversible blockchain transfers, or third-party service failures. Nothing in these terms excludes liability that cannot legally be excluded. We may update features or these terms; the latest version and effective date will be posted here. Continued use after an update is subject to applicable law.</p></section>
        <section class="legal-section"><h2>11. Contact</h2><p>For questions about these terms, contact Zerkun support through the contact channel shown on the official platform.</p></section>
    </div>

    <nav class="legal-actions" aria-label="Legal pages">
        <a class="legal-link" href="{{ route('privacy') }}"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Privacy Policy</a>
        <a class="legal-link primary" href="{{ route('register') }}">Back to Sign Up <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </nav>
</main>
@endsection
