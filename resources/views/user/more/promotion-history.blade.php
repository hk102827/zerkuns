@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.promotion-history{max-width:980px;margin:0 auto;padding:14px 0 28px;color:#eff8ff}
.promotion-history-hero,.promotion-history-card{overflow:hidden;border:1px solid rgba(0,217,255,.18);border-radius:18px;background:radial-gradient(ellipse at 92% 0%,rgba(0,169,255,.13),transparent 42%),linear-gradient(145deg,#102847,#091629 76%)}
.promotion-history-hero{padding:clamp(17px,4vw,25px)}
.promotion-history-kicker{display:inline-flex;align-items:center;gap:7px;color:#8eeaff;font-size:9px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.promotion-history-title{margin:8px 0 0;color:#f5f9ff;font-size:clamp(20px,4vw,27px);font-weight:850}
.promotion-history-copy{margin:5px 0 0;color:#9bb2ce;font-size:11px;line-height:1.55}
.promotion-history-list{display:grid;gap:12px;margin-top:14px}
.promotion-history-card{padding:clamp(14px,3vw,19px)}
.promotion-history-stat{padding:11px;border:1px solid rgba(107,162,210,.13);border-radius:12px;background:rgba(5,16,31,.45)}
.promotion-history-label{color:#819ab7;font-size:9px;font-weight:800;letter-spacing:.07em;text-transform:uppercase}
.promotion-history-value{margin-top:5px;color:#8eeaff;font-size:12px;font-weight:800;overflow-wrap:anywhere}
</style>

<div class="promotion-history">
<header class="promotion-history-hero">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div><div class="promotion-history-kicker"><i class="fa-solid fa-clock-rotate-left"></i> Promotion archive</div><h1 class="promotion-history-title">Promotion history</h1><p class="promotion-history-copy">Payment status, promotion content, and run dates for your submissions.</p></div>
        <a href="{{ route('user.more.promotion') }}" class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-cyan-400/20 bg-cyan-400/10 px-3 py-2 text-[10px] font-bold text-cyan-200"><i class="fa-solid fa-arrow-left"></i> Promotions</a>
    </div>
</header>

<div class="promotion-history-list">
    @forelse($promotions as $promotion)
        <article class="promotion-history-card">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="break-words text-sm font-bold text-white">{{ $promotion->title }}</h2>
                    <a href="{{ $promotion->website_link }}" target="_blank" rel="noopener noreferrer" class="mt-1 block break-all text-[10px] text-cyan-300 underline">{{ $promotion->website_link }}</a>
                </div>
                <span class="shrink-0 rounded-full border border-cyan-400/15 bg-cyan-400/10 px-2 py-1 text-[9px] font-bold text-cyan-200">{{ str_replace('_', ' ', ucfirst($promotion->status)) }}</span>
            </div>
            <p class="mt-3 whitespace-pre-line text-xs leading-5 text-white/65">{{ $promotion->message }}</p>
            <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-4">
                <div class="promotion-history-stat"><div class="promotion-history-label">Duration</div><div class="promotion-history-value">{{ $promotion->duration_days }} days</div></div>
                <div class="promotion-history-stat"><div class="promotion-history-label">Plan price</div><div class="promotion-history-value">${{ number_format((float) $promotion->price_paid, 5) }}</div></div>
                <div class="promotion-history-stat"><div class="promotion-history-label">Submitted</div><div class="promotion-history-value">{{ $promotion->purchased_at?->format('d M Y, H:i') ?? '—' }}</div></div>
                <div class="promotion-history-stat"><div class="promotion-history-label">Expires</div><div class="promotion-history-value">{{ $promotion->expires_at?->format('d M Y, H:i') ?? '—' }}</div></div>
            </div>
        </article>
    @empty
        <div class="rounded-2xl border border-white/10 bg-white/5 p-8 text-center text-xs text-white/50">You have not created any promotions yet.</div>
    @endforelse
</div>
<div class="mt-4">{{ $promotions->links() }}</div>
</div>
@endsection
