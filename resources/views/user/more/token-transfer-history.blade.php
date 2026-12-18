@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
    <style>
        .transfer-history { max-width:860px; margin:0 auto; padding-top:14px; }
        .transfer-totals { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
        .transfer-total-card { min-width:0; padding:15px; border:1px solid rgba(40,145,255,.2); border-radius:16px; background:linear-gradient(145deg,rgba(16,35,65,.82),rgba(8,20,38,.88)); }
        .transfer-total-label { display:flex; align-items:center; gap:7px; color:#8da6c5; font-size:10px; font-weight:750; text-transform:uppercase; }
        .transfer-total-label i { color:#00d9ff; }
        .transfer-total-value { margin-top:7px; color:#f5f9ff; font-size:22px; font-weight:850; overflow-wrap:anywhere; }
        .transfer-total-caption { color:#8da6c5; font-size:10px; }
        .transfer-section { margin-top:16px; overflow:hidden; border:1px solid rgba(40,145,255,.16); border-radius:16px; background:rgba(11,25,48,.58); }
        .transfer-section-header { padding:14px 15px; border-bottom:1px solid rgba(40,145,255,.12); color:#eff8ff; font-size:13px; font-weight:800; }
        .transfer-list { display:grid; gap:8px; padding:12px; }
        .transfer-row { display:flex; min-width:0; align-items:center; justify-content:space-between; gap:10px; padding:11px; border:1px solid rgba(40,145,255,.1); border-radius:12px; background:rgba(5,11,24,.38); }
        .transfer-person { min-width:0; color:#dcecff; font-size:12px; font-weight:700; overflow-wrap:anywhere; }
        .transfer-date { margin-top:3px; color:#7f99b7; font-size:10px; }
        .transfer-amount { flex:0 0 auto; color:#67e8b3; font-size:12px; font-weight:800; white-space:nowrap; }
        .transfer-empty { padding:22px 14px; color:#8da6c5; font-size:12px; text-align:center; }
        .transfer-pagination { padding:0 12px 12px; }
        @media(max-width:420px) {
            .transfer-totals { gap:7px; }
            .transfer-total-card { padding:12px 10px; }
            .transfer-total-value { font-size:18px; }
            .transfer-row { align-items:flex-start; padding:9px; }
        }
    </style>

    <div class="transfer-history space-y-4">
        <div class="transfer-totals">
            <article class="transfer-total-card">
                <div class="transfer-total-label"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i>ZRK sent</div>
                <div class="transfer-total-value">@zrk($tokensSentTotal)</div>
                <div class="transfer-total-caption">Lifetime sent total</div>
            </article>
            <article class="transfer-total-card">
                <div class="transfer-total-label"><i class="fa-solid fa-inbox" aria-hidden="true"></i>ZRK received</div>
                <div class="transfer-total-value">@zrk($tokensReceivedTotal)</div>
                <div class="transfer-total-caption">Lifetime received total</div>
            </article>
        </div>

        <section class="transfer-section">
            <h2 class="transfer-section-header">ZRK sent</h2>
            <div class="transfer-list">
                @forelse($sentTransfers as $transfer)
                    <article class="transfer-row">
                        <div class="min-w-0">
                            <div class="transfer-person">To {{ $transfer->recipient?->name ?? 'Deleted user' }}</div>
                            <div class="transfer-date break-all font-mono">{{ $transfer->recipient?->zrk_address ?? 'Address unavailable' }}</div>
                            <div class="transfer-date">{{ $transfer->created_at->format('d M Y, H:i') }}</div>
                        </div>
                        <div class="transfer-amount">−@zrk($transfer->amount) ZRK</div>
                    </article>
                @empty
                    <div class="transfer-empty">You have not sent any ZRK yet.</div>
                @endforelse
            </div>
            @if($sentTransfers->hasPages())
                <div class="transfer-pagination">{{ $sentTransfers->links() }}</div>
            @endif
        </section>

        <section class="transfer-section">
            <h2 class="transfer-section-header">ZRK received</h2>
            <div class="transfer-list">
                @forelse($receivedTransfers as $transfer)
                    <article class="transfer-row">
                        <div class="min-w-0">
                            <div class="transfer-person">From {{ $transfer->sender?->name ?? 'Deleted user' }}</div>
                            <div class="transfer-date break-all font-mono">{{ $transfer->sender?->zrk_address ?? 'Address unavailable' }}</div>
                            <div class="transfer-date">{{ $transfer->created_at->format('d M Y, H:i') }}</div>
                        </div>
                        <div class="transfer-amount">+@zrk($transfer->amount) ZRK</div>
                    </article>
                @empty
                    <div class="transfer-empty">You have not received any ZRK yet.</div>
                @endforelse
            </div>
            @if($receivedTransfers->hasPages())
                <div class="transfer-pagination">{{ $receivedTransfers->links() }}</div>
            @endif
        </section>
    </div>
@endsection
