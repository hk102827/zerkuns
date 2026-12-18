@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.collab-wrap{padding-top:14px}.collab-hero{padding:20px;border:1px solid rgba(0,217,255,.2);border-radius:16px;background:radial-gradient(circle at 50% 0%,rgba(0,169,255,.16),transparent 65%),linear-gradient(145deg,rgba(16,35,65,.88),rgba(5,11,24,.96));text-align:center}.collab-hero i{font-size:28px;color:#52dbff}.collab-hero h1{margin-top:8px;font-size:20px;font-weight:800;color:#fff}.collab-hero p{margin-top:5px;font-size:11px;color:#8da6c5;line-height:1.5}.collab-panel{margin-top:14px}.collab-form{padding:15px;border:1px solid rgba(40,145,255,.16);border-radius:13px;background:linear-gradient(145deg,rgba(16,35,65,.7),rgba(8,20,38,.84))}.collab-input{width:100%;margin-bottom:9px;padding:11px;border:1px solid rgba(40,145,255,.16);border-radius:9px;background:rgba(5,11,24,.46);color:#fff;font-size:12px;outline:none}.collab-input:focus{border-color:rgba(0,217,255,.6)}.collab-submit{width:100%;padding:12px;border:1px solid rgba(0,217,255,.28);border-radius:10px;background:linear-gradient(100deg,#087bff,#00a9ff 66%,#00d9ff);color:#04111f;font-size:12px;font-weight:850;cursor:pointer}
</style>
<div class="collab-wrap">
    <div class="mb-3 flex justify-end">
        <a href="{{ route('user.collab.history') }}" class="inline-flex items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-2.5 text-xs font-bold text-cyan-200 transition hover:bg-cyan-400/15">
            <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> History
        </a>
    </div>
    <section class="collab-hero">
        <i class="fa-solid fa-handshake"></i>
        <div class="mt-2 text-[10px] font-bold uppercase tracking-widest text-cyan-200/70">Collaboration</div>
        <h1>Collab Now</h1>
        <p>Pay the $5.00000 submission fee to send your collaboration idea to the team for review.</p>
    </section>
    @if(session('success'))
        <div class="mt-3 rounded-xl border border-green-400/20 bg-green-400/10 p-3 text-xs text-green-300">
            <i class="fa-solid fa-circle-check mr-1"></i>{{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mt-3 rounded-xl border border-red-400/20 bg-red-400/10 p-3 text-xs text-red-300">{{ $errors->first() }}</div>
    @endif
    <section class="collab-panel">
        <div class="mb-4 flex w-full items-center gap-3 rounded-xl border border-cyan-400/20 bg-cyan-400/[.06] p-4">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-400/10 text-cyan-200"><i class="fa-solid fa-tag"></i></span>
            <span>
                <strong class="block text-sm text-white">Submission fee: $5.00000 USDT</strong>
                <span class="mt-1 block text-[10px] leading-4 text-white/55">Payment is required after submitting the form. Your request is sent to the admin review queue once payment is confirmed.</span>
            </span>
        </div>
        <h2 class="text-sm font-bold text-white">Collab Now</h2>
        <p class="mt-1 mb-3 text-xs text-white/50">Complete the form and pay the $5.00000 fee. Once payment is confirmed, your request will be sent to admins for review.</p>
        <form method="POST" action="{{ route('user.collab.submit') }}" class="collab-form">
            @csrf
            <input name="title" required maxlength="255" placeholder="Project title" class="collab-input">
            <input name="platform" maxlength="100" placeholder="Platform or company" class="collab-input">
            <input type="url" name="link" maxlength="500" placeholder="Project URL (optional)" class="collab-input">
            <textarea name="description" required maxlength="1500" rows="4" placeholder="Describe your project, roles, and expected outcome" class="collab-input"></textarea>
            <textarea name="offer_details" required maxlength="1500" rows="3" placeholder="Your collaboration offer, terms, or proposal" class="collab-input"></textarea>
            <input name="contact_details" required maxlength="255" placeholder="Contact details: email, WhatsApp, Telegram" class="collab-input">
            <button type="submit" class="collab-submit"><i class="fa-solid fa-credit-card mr-1"></i> Continue to $5.00000 Payment</button>
        </form>
    </section>
</div>
@endsection
