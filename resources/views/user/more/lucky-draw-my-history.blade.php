@php
    $activeNav = 'more';
    $formatPaymentAmount = static function ($amount): string {
        $formatted = number_format((float) $amount, 8, '.', ',');

        return strpos($formatted, '.') === false
            ? $formatted
            : rtrim(rtrim($formatted, '0'), '.');
    };
@endphp
@extends('layouts.user-shell')

@section('content')
<style>
.ld-my-history{width:100%;max-width:980px;margin:0 auto;padding:14px 0 28px;color:#eff8ff}
.ldmh-hero,.ldmh-card{overflow:hidden;border:1px solid rgba(0,217,255,.18);border-radius:20px;background:radial-gradient(ellipse at 92% 0%,rgba(0,169,255,.14),transparent 42%),linear-gradient(145deg,#102847,#091629 76%);box-shadow:0 14px 38px rgba(0,0,0,.24)}
.ldmh-hero{padding:clamp(20px,4vw,30px)}
.ldmh-kicker{display:inline-flex;align-items:center;gap:7px;padding:6px 10px;border:1px solid rgba(0,217,255,.2);border-radius:999px;background:rgba(0,169,255,.1);color:#8eeaff;font-size:9px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.ldmh-title{margin:14px 0 0;color:#f5f9ff;font-size:clamp(22px,4vw,30px);font-weight:850;letter-spacing:-.03em}
.ldmh-subtitle{margin:7px 0 0;color:#9bb2ce;font-size:12px;line-height:1.6}
.ldmh-list{display:grid;gap:13px;margin-top:15px}
.ldmh-card{padding:clamp(15px,3vw,20px)}
.ldmh-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding-bottom:13px;border-bottom:1px solid rgba(107,162,210,.13)}
.ldmh-month{margin:0;color:#f5f9ff;font-size:17px;font-weight:850}
.ldmh-date{margin-top:4px;color:#819ab7;font-size:10px}
.ldmh-status{flex:0 0 auto;padding:6px 9px;border:1px solid rgba(0,217,255,.2);border-radius:999px;background:rgba(0,169,255,.08);color:#8eeaff;font-size:9px;font-weight:800;text-transform:uppercase}
.ldmh-status.winner{border-color:rgba(32,230,160,.2);background:rgba(32,230,160,.08);color:#72f1c0}
.ldmh-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;margin-top:13px}
.ldmh-item{min-width:0;padding:11px 12px;border:1px solid rgba(107,162,210,.13);border-radius:13px;background:rgba(5,16,31,.45)}
.ldmh-label{color:#819ab7;font-size:9px;font-weight:800;letter-spacing:.07em;text-transform:uppercase}
.ldmh-value{margin-top:5px;color:#dcecff;font-size:12px;font-weight:750;line-height:1.5;overflow-wrap:anywhere}
.ldmh-value.highlight{color:#72f1c0}
.ldmh-hash{display:block;max-width:100%;overflow-wrap:anywhere;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:10px;font-weight:600}
.ldmh-empty{margin-top:15px;padding:35px 15px;border:1px dashed rgba(107,162,210,.17);border-radius:16px;color:#819ab7;font-size:11px;text-align:center}
.ldmh-empty i{display:block;margin-bottom:8px;color:#00d9ff;font-size:22px;opacity:.8}
.ldmh-pagination{display:flex;justify-content:center;gap:6px;margin-top:16px;flex-wrap:wrap}
.ldmh-pagination a,.ldmh-pagination span{padding:7px 10px;border:1px solid rgba(0,217,255,.16);border-radius:8px;background:rgba(255,255,255,.025);color:#8eeaff;font-size:10px;text-decoration:none}
.ldmh-pagination .current{background:rgba(0,169,255,.17);font-weight:800}
.ldmh-back{display:inline-flex;align-items:center;justify-content:center;gap:7px;margin-top:14px;padding:10px 14px;border:1px solid rgba(0,217,255,.2);border-radius:12px;background:rgba(255,255,255,.025);color:#8eeaff;font-size:11px;font-weight:800;text-decoration:none}
.ldmh-back:hover{background:rgba(0,169,255,.1)}
@media(max-width:520px){.ldmh-grid{grid-template-columns:minmax(0,1fr)}.ldmh-head{gap:8px}.ldmh-month{font-size:15px}.ldmh-card{padding:14px}}
</style>

<div class="ld-my-history">
    <header class="ldmh-hero">
        <div class="ldmh-kicker"><i class="fa-solid fa-user-clock" aria-hidden="true"></i> Personal archive</div>
        <h1 class="ldmh-title">Your Lucky Draw History</h1>
        <p class="ldmh-subtitle">Your monthly entries, current status, winner details, and associated payment records.</p>
    </header>

    @if($participations->isNotEmpty())
        <div class="ldmh-list">
            @foreach($participations as $participation)
                @php
                    $draw = $participation->luckyDraw;
                    $winner = $winners->get($participation->lucky_draw_id);
                    $payment = $payments->get($participation->lucky_draw_id, collect())->first();
                    $entryStatus = $winner
                        ? 'Winner — prize credited'
                        : ($draw?->status === 'completed'
                            ? 'Not selected'
                            : ($entry?->is_active ? 'Active — rolls over' : 'Entry closed'));
                    $monthDate = $draw
                        ? \Illuminate\Support\Carbon::createFromFormat('Y-m', $draw->draw_month)
                        : null;
                    $winnerDate = $winner?->created_at ?? $winner?->opened_at;
                @endphp
                <article class="ldmh-card">
                    <div class="ldmh-head">
                        <div>
                            <h2 class="ldmh-month">{{ $monthDate?->format('F Y') ?? 'Monthly draw' }}</h2>
                            <div class="ldmh-date">{{ $draw?->title ?? 'ZRK Lucky Draw' }}</div>
                        </div>
                        <span class="ldmh-status {{ $winner ? 'winner' : '' }}">{{ $entryStatus }}</span>
                    </div>

                    <div class="ldmh-grid">
                        <div class="ldmh-item">
                            <div class="ldmh-label">Join date</div>
                            <div class="ldmh-value">{{ $participation->created_at?->format('d M Y, H:i') ?? '—' }}</div>
                        </div>
                        <div class="ldmh-item">
                            <div class="ldmh-label">Current status</div>
                            <div class="ldmh-value {{ $winner ? 'highlight' : '' }}">{{ $entryStatus }}</div>
                        </div>
                        <div class="ldmh-item">
                            <div class="ldmh-label">Winner date</div>
                            <div class="ldmh-value">{{ $winnerDate?->format('d M Y, H:i') ?? '—' }}</div>
                        </div>
                        <div class="ldmh-item">
                            <div class="ldmh-label">Winning amount</div>
                            <div class="ldmh-value highlight">
                                @if($winner)
                                    ${{ number_format((float) $winner->prize_amount, 2) }} USDT
                                    · {{ \App\Support\ZrkFormatter::format($winner->token_reward ?? 0) }} ZRK
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                        <div class="ldmh-item">
                            <div class="ldmh-label">Payment details</div>
                            @if($payment)
                                <div class="ldmh-value">
                                    {{ strtoupper($payment->coin) }} · {{ $payment->network }}<br>
                                    {{ $formatPaymentAmount($payment->amount) }} {{ strtoupper($payment->coin) }}
                                    (${{ number_format((float) $payment->usd_amount, 2) }} USD)<br>
                                    {{ ucfirst($payment->status) }}{{ $payment->paid_at ? ' · ' . $payment->paid_at->format('d M Y, H:i') : '' }}
                                </div>
                                @if($payment->tx_hash)
                                    <span class="ldmh-value ldmh-hash">TX: {{ $payment->tx_hash }}</span>
                                @endif
                            @else
                                <div class="ldmh-value">No payment record available</div>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($participations->hasPages())
            <nav class="ldmh-pagination" aria-label="Your lucky draw history pages">
                @if($participations->onFirstPage())
                    <span>← Previous</span>
                @else
                    <a href="{{ $participations->previousPageUrl() }}">← Previous</a>
                @endif
                @foreach($participations->getUrlRange(1, $participations->lastPage()) as $page => $url)
                    @if($page === $participations->currentPage())
                        <span class="current" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
                @if($participations->hasMorePages())
                    <a href="{{ $participations->nextPageUrl() }}">Next →</a>
                @else
                    <span>Next →</span>
                @endif
            </nav>
        @endif
    @else
        <div class="ldmh-empty"><i class="fa-solid fa-inbox" aria-hidden="true"></i>You have not joined a Lucky Draw yet.</div>
    @endif

    <a href="{{ route('user.lucky-draw') }}" class="ldmh-back"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to ZRK Lucky Draw</a>
</div>
@endsection
