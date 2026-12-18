@extends('admin.layout')

@section('title', 'Paid Promotion Details')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div><div class="text-sm uppercase tracking-wider text-white/55">Promotion request #{{ $promotion->id }}</div><h1 class="mt-1 text-3xl font-extrabold">Request Details</h1></div>
    <a href="{{ route('admin.paid-promotion-requests') }}" class="rounded-xl bg-white/5 px-4 py-2.5 text-sm font-semibold text-white/70 hover:bg-white/10"><i class="fas fa-arrow-left mr-1"></i> Promotion Requests</a>
</div>

<div class="grid gap-5 lg:grid-cols-2">
    <section class="rounded-2xl border border-white/10 bg-white/5 p-5">
        <h2 class="text-lg font-bold">Promotion</h2>
        <dl class="mt-4 space-y-4 text-sm">
            <div><dt class="text-xs uppercase text-white/40">Title</dt><dd class="mt-1 break-words text-white/85">{{ $promotion->title ?: 'Untitled promotion' }}</dd></div>
            <div><dt class="text-xs uppercase text-white/40">Website</dt><dd class="mt-1 break-all">@if($promotion->website_link)<a class="text-cyan-300 underline" href="{{ $promotion->website_link }}" target="_blank" rel="noopener noreferrer">{{ $promotion->website_link }}</a>@else — @endif</dd></div>
            <div><dt class="text-xs uppercase text-white/40">Message</dt><dd class="mt-1 whitespace-pre-line break-words text-white/75">{{ $promotion->message ?: 'No message provided.' }}</dd></div>
            <div class="grid grid-cols-2 gap-3">
                <div><dt class="text-xs uppercase text-white/40">Duration</dt><dd class="mt-1 text-white/85">{{ $promotion->duration_days ?? 1 }} days</dd></div>
                <div><dt class="text-xs uppercase text-white/40">Price</dt><dd class="mt-1 text-green-300">${{ number_format((float) $promotion->price_paid, 5) }}</dd></div>
                <div><dt class="text-xs uppercase text-white/40">Status</dt><dd class="mt-1 capitalize text-white/85">{{ str_replace('_', ' ', $promotion->status) }}</dd></div>
                <div><dt class="text-xs uppercase text-white/40">Purchased</dt><dd class="mt-1 text-white/85">{{ $promotion->purchased_at?->format('d M Y, H:i') ?? '—' }}</dd></div>
                <div><dt class="text-xs uppercase text-white/40">Active from</dt><dd class="mt-1 text-white/85">{{ $promotion->active_from?->format('d M Y, H:i') ?? '—' }}</dd></div>
                <div><dt class="text-xs uppercase text-white/40">Expires</dt><dd class="mt-1 text-white/85">{{ $promotion->expires_at?->format('d M Y, H:i') ?? '—' }}</dd></div>
                <div><dt class="text-xs uppercase text-white/40">Completed</dt><dd class="mt-1 text-white/85">{{ $promotion->completed_at?->format('d M Y, H:i') ?? '—' }}</dd></div>
            </div>
        </dl>
    </section>

    <section class="rounded-2xl border border-white/10 bg-white/5 p-5">
        <h2 class="text-lg font-bold">Requester</h2>
        <dl class="mt-4 space-y-3 text-sm">
            <div><dt class="text-xs uppercase text-white/40">Name</dt><dd class="mt-1 text-white/85">{{ $promotion->user->name ?? 'Deleted user' }}</dd></div>
            <div><dt class="text-xs uppercase text-white/40">Email</dt><dd class="mt-1 break-all text-white/85">{{ $promotion->user->email ?? 'N/A' }}</dd></div>
            <div><dt class="text-xs uppercase text-white/40">ZRK address</dt><dd class="mt-1 break-all font-mono text-cyan-200">{{ $promotion->user->zrk_address ?? 'N/A' }}</dd></div>
            <div><dt class="text-xs uppercase text-white/40">User ID</dt><dd class="mt-1 text-white/85">{{ $promotion->user_id }}</dd></div>
        </dl>
    </section>
</div>

<section class="mt-5 overflow-hidden rounded-2xl border border-white/10 bg-white/5">
    <div class="border-b border-white/5 px-5 py-4"><h2 class="font-bold">Payment records</h2></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead><tr class="text-xs uppercase text-white/40"><th class="px-5 py-3">Payment</th><th class="px-3 py-3">Coin / network</th><th class="px-3 py-3">Amount</th><th class="px-3 py-3">Transaction</th><th class="px-5 py-3 text-right">Status / date</th></tr></thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr class="border-t border-white/5 align-top">
                        <td class="px-5 py-3">#{{ $payment->id }}<div class="mt-1 text-[10px] text-white/40">Gateway {{ $payment->gateway_payment_id ?: '—' }}</div></td>
                        <td class="px-3 py-3">{{ $payment->coin }} / {{ $payment->network }}</td>
                        <td class="px-3 py-3">${{ number_format((float) $payment->usd_amount, 5) }}<div class="mt-1 text-[10px] text-white/45">{{ $payment->amount ?: $payment->gateway_pay_amount }} {{ $payment->coin }}</div></td>
                        <td class="max-w-64 break-all px-3 py-3 font-mono text-xs text-white/60">{{ $payment->tx_hash ?: '—' }}</td>
                        <td class="px-5 py-3 text-right"><span class="capitalize">{{ $payment->status }}</span><div class="mt-1 text-xs text-white/45">{{ $payment->paid_at?->format('d M Y, H:i') ?? $payment->created_at?->format('d M Y, H:i') }}</div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-white/40">No payment records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
