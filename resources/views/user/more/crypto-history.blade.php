@php $activeNav='more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
*{box-sizing:border-box}
.ch-wrap{width:100%;margin-top:16px}
.ch-label{font-size:11px;color:#8fa0b7;font-weight:600;text-transform:uppercase;letter-spacing:.4px;margin-bottom:8px;display:flex;align-items:center;gap:6px}
.ch-label i{font-size:12px}
.ch-card{background:linear-gradient(135deg,rgba(255,255,255,.06),rgba(255,255,255,.02));border:1px solid rgba(255,255,255,.08);border-radius:12px;padding:12px;margin-bottom:8px;width:100%}
.ch-top{display:flex;align-items:center;justify-content:space-between}
.ch-coin{display:flex;align-items:center;gap:8px}
.ch-coin-ico{width:30px;height:30px;border-radius:8px;background:rgba(255,213,77,.12);display:flex;align-items:center;justify-content:center;font-size:13px;color:#ffd54d;flex-shrink:0}
.ch-coin .ch-coin-name{font-weight:700;font-size:13px;color:#fff}
.ch-coin .ch-coin-meta{font-size:9px;color:#8fa0b7}
.ch-status{font-size:9px;font-weight:700;padding:3px 8px;border-radius:99px;text-transform:uppercase;letter-spacing:.3px}
.ch-status.pending{background:rgba(255,152,0,.15);color:#ffb74d}
.ch-status.paid{background:rgba(76,175,80,.15);color:#66bb6a}
.ch-status.failed{background:rgba(244,67,54,.15);color:#ef9a9a}
.ch-status.expired{background:rgba(255,255,255,.08);color:#8fa0b7}
.ch-details{margin-top:10px;display:grid;grid-template-columns:1fr 1fr;gap:6px 12px}
.ch-details .ch-row{font-size:10px;color:#8fa0b7}
.ch-details .ch-row b{color:#fff;font-weight:600}
.ch-tx{font-size:9px;color:#5a6775;word-break:break-all;margin-top:8px;background:rgba(255,255,255,.03);border-radius:6px;padding:6px 8px}
.ch-empty{text-align:center;padding:30px 10px;color:#8fa0b7;font-size:12px}
.ch-empty i{font-size:32px;display:block;margin-bottom:8px;opacity:.4}
</style>

<div class="ch-wrap">
    <div class="ch-label"><i class="fa-solid fa-clock-rotate-left text-yellow-400"></i> Recent Transactions</div>

    @forelse($payments as $p)
    <div class="ch-card">
        <div class="ch-top">
            <div class="ch-coin">
                <div class="ch-coin-ico"><i class="fa-solid fa-coins"></i></div>
                <div>
                    <div class="ch-coin-name">{{ $p->coin }} • {{ $p->network }}</div>
                    <div class="ch-coin-meta">{{ $p->created_at->format('d M Y, h:i A') }}</div>
                </div>
            </div>
            <span class="ch-status {{ $p->status }}">{{ $p->status }}</span>
        </div>
        <div class="ch-details">
            <div class="ch-row">Amount: <b>{{ $p->gateway_pay_amount !== null ? rtrim(rtrim(number_format((float) $p->gateway_pay_amount, 8, '.', ''), '0'), '.') : number_format($p->amount, 8) }} {{ $p->coin }}</b></div>
            <div class="ch-row">USD: <b>${{ number_format($p->usd_amount, 5) }}</b></div>
            <div class="ch-row">Purpose: <b>{{ $p->purpose ?? 'deposit' }}</b></div>
            <div class="ch-row">Paid: <b>{{ $p->paid_at ? $p->paid_at->format('d M, h:i A') : '—' }}</b></div>
        </div>
        @if($p->tx_hash)
        <div class="ch-tx">TX: {{ $p->tx_hash }}</div>
        @endif
    </div>
    @empty
    <div class="ch-empty">
        <i class="fa-solid fa-vault"></i>
        No crypto transactions yet. Make a deposit to get started!
    </div>
    @endforelse
</div>
@endsection
