@php($title = 'Privacy Policy — Zerkun')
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
        <div class="legal-kicker"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Your data and privacy</div>
        <h1 class="legal-title">Privacy Policy</h1>
        <p class="legal-updated">Last updated: December 7, 2026</p>
        <p class="legal-intro">This policy explains how Zerkun collects, uses, stores, and protects information when you create an account or use our mining, referral, task, purchase, and community features.</p>
    </header>

    <div class="legal-sections">
        <section class="legal-section"><h2>1. Information we collect</h2><p>We collect account information you provide, including your name, email address, password credentials, and referral code. We also record service activity such as mining sessions, streak claims, completed tasks, referrals and earned rewards, token transfers, purchases, and payment status or transaction references supplied by payment providers. When you register, we record the date and time you accepted these Terms &amp; Conditions and acknowledged this Privacy Policy. Basic technical and security logs, such as session and request information, may also be generated to operate and protect the service.</p></section>
        <section class="legal-section"><h2>2. Identity and trader applications</h2><p>If you apply to become a trader/exchanger, we may collect your phone number, address, experience, CNIC number, profile photo, CNIC front and back images, and selfie with CNIC. Identity documents are intended for authorized application review and are stored separately from publicly served files. Do not upload documents unless you choose to submit that application.</p></section>
        <section class="legal-section"><h2>3. How information is used</h2><ul><li>Create and secure your account and authenticate access.</li><li>Operate mining, streak, referral, task, and account features; calculate rewards and maintain balances.</li><li>Process and verify purchases, payments, transfers, applications, and support requests.</li><li>Prevent fraud, abuse, duplicate claims, and violations of our terms.</li><li>Provide service notices, payment confirmations, and important policy or security updates.</li><li>Maintain operational records, troubleshoot, and improve the service.</li></ul></section>
        <section class="legal-section"><h2>4. Sharing and service providers</h2><p>We do not sell personal information. Information may be processed by providers that help us host the service, process or verify crypto payments, maintain security, or deliver communications. We may disclose information when required by law, to protect users and the service, or to investigate suspected fraud or abuse. Admin reviewers may access information necessary to review paid collaboration, trader, or other submitted requests.</p></section>
        <section class="legal-section"><h2>5. Public and user-visible information</h2><p>Your profile name, referral activity, submitted offers, or other content may be visible to other users where a feature clearly displays it. Some histories are private to your account, while certain trader or marketplace information may be public after approval. Avoid putting sensitive information into public profile fields or public offers.</p></section>
        <section class="legal-section"><h2>6. Retention and security</h2><p>We retain account, reward, payment, and application records for as long as needed to provide the service, resolve disputes, meet operational or legal requirements, and prevent abuse. We use reasonable technical and organizational safeguards, including access controls for sensitive documents. No online storage or transmission method can be guaranteed completely secure.</p></section>
        <section class="legal-section"><h2>7. Your choices and requests</h2><p>You may keep your account details current and contact support to ask about access, correction, or deletion of personal data. Some records may need to be retained for security, payment reconciliation, dispute handling, or legal compliance. We may need to verify your identity before acting on a request.</p></section>
        <section class="legal-section"><h2>8. Children and policy changes</h2><p>Zerkun is not intended for children under 18. We do not knowingly invite children to create accounts. We may update this policy as the service changes; the current version and its effective date will be posted here. Continued use after an update means the revised policy applies to future use.</p></section>
        <section class="legal-section"><h2>9. Contact</h2><p>For privacy questions or requests, use the support contact shown in your Zerkun account or on the official Zerkun website. Do not send passwords, recovery codes, or private keys in a support request.</p></section>
    </div>

    <nav class="legal-actions" aria-label="Legal pages">
        <a class="legal-link" href="{{ route('terms') }}"><i class="fa-solid fa-file-contract" aria-hidden="true"></i> Terms &amp; Conditions</a>
        <a class="legal-link primary" href="{{ route('register') }}">Back to Sign Up <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </nav>
</main>
@endsection
