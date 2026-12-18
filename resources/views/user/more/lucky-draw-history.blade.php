@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.ld-history{width:100%;max-width:980px;margin:0 auto;padding:14px 0 28px;color:#eff8ff}
.ld-history-hero,.ld-month-card{overflow:hidden;border:1px solid rgba(0,217,255,.18);border-radius:20px;background:radial-gradient(ellipse at 92% 0%,rgba(0,169,255,.14),transparent 42%),linear-gradient(145deg,#102847,#091629 76%);box-shadow:0 14px 38px rgba(0,0,0,.24)}
.ld-history-hero{padding:clamp(20px,4vw,30px)}
.ld-history-kicker{display:inline-flex;align-items:center;gap:7px;padding:6px 10px;border:1px solid rgba(0,217,255,.2);border-radius:999px;background:rgba(0,169,255,.1);color:#8eeaff;font-size:9px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.ld-history-title{margin:14px 0 0;color:#f5f9ff;font-size:clamp(22px,4vw,30px);font-weight:850;letter-spacing:-.03em}
.ld-history-subtitle{margin:7px 0 0;color:#9bb2ce;font-size:12px;line-height:1.6}
.ld-history-list{display:grid;gap:13px;margin-top:15px}
.ld-month-card{padding:clamp(15px,3vw,20px)}
.ld-month-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding-bottom:14px;border-bottom:1px solid rgba(107,162,210,.13)}
.ld-month-name{margin:0;color:#f5f9ff;font-size:17px;font-weight:850}
.ld-month-date{margin-top:4px;color:#819ab7;font-size:10px}
.ld-completed-badge{flex:0 0 auto;padding:6px 9px;border:1px solid rgba(32,230,160,.2);border-radius:999px;background:rgba(32,230,160,.08);color:#72f1c0;font-size:9px;font-weight:800;text-transform:uppercase}
.ld-month-stats{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;margin:13px 0 15px}
.ld-month-stat{padding:11px 12px;border:1px solid rgba(107,162,210,.13);border-radius:13px;background:rgba(5,16,31,.45)}
.ld-month-stat-label{color:#819ab7;font-size:9px;font-weight:800;letter-spacing:.07em;text-transform:uppercase}
.ld-month-stat-value{margin-top:5px;color:#8eeaff;font-size:20px;font-weight:850}
.ld-winners-title{display:flex;align-items:center;gap:8px;margin:0 0 9px;color:#eaf5ff;font-size:12px;font-weight:800}
.ld-winners-title i{color:#8eeaff}
.ld-winner-list{display:grid;gap:7px}
.ld-winner-row{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:10px;padding:10px 11px;border:1px solid rgba(107,162,210,.1);border-radius:12px;background:rgba(5,15,29,.42)}
.ld-winner-name{min-width:0;color:#dcecff;font-size:11px;font-weight:750;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ld-winner-prize{text-align:right;color:#72f1c0;font-size:11px;font-weight:850;white-space:nowrap}
.ld-winner-prize small{display:block;margin-top:3px;color:#819ab7;font-size:9px;font-weight:650}
.ld-no-winners,.ld-empty{padding:18px 12px;border:1px dashed rgba(107,162,210,.17);border-radius:12px;color:#819ab7;font-size:11px;text-align:center}
.ld-no-winners i,.ld-empty i{display:block;margin-bottom:8px;color:#00d9ff;font-size:19px;opacity:.8}
.ld-empty{margin-top:15px;padding:35px 15px}
.ld-back{display:inline-flex;align-items:center;justify-content:center;gap:7px;margin-top:14px;padding:10px 14px;border:1px solid rgba(0,217,255,.2);border-radius:12px;background:rgba(255,255,255,.025);color:#8eeaff;font-size:11px;font-weight:800;text-decoration:none}
.ld-back:hover{background:rgba(0,169,255,.1)}
.ld-pagination{display:flex;justify-content:center;gap:6px;margin-top:16px;flex-wrap:wrap}
.ld-pagination a,.ld-pagination span{padding:7px 10px;border:1px solid rgba(0,217,255,.16);border-radius:8px;background:rgba(255,255,255,.025);color:#8eeaff;font-size:10px;text-decoration:none}
.ld-pagination .current{background:rgba(0,169,255,.17);font-weight:800}
@media(max-width:480px){.ld-month-head{align-items:flex-start}.ld-month-name{font-size:15px}.ld-month-stat{padding:10px}.ld-month-stat-value{font-size:18px}}
</style>

<div class="ld-history">
    <header class="ld-history-hero">
        <div class="ld-history-kicker"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Monthly archive</div>
        <h1 class="ld-history-title">ZRK Lucky Draw History</h1>
        <p class="ld-history-subtitle">Completed monthly draws, participant totals, winner counts, and each winner's prize. Participant names and individual participant records are not shown.</p>
    </header>

    @if($draws->isNotEmpty())
        <div class="ld-history-list">
            @foreach($draws as $draw)
                @php
                    $monthDate = \Illuminate\Support\Carbon::createFromFormat('Y-m', $draw->draw_month);
                    $announcedAt = $draw->completed_at ?? $draw->updated_at;
                @endphp
                <article class="ld-month-card">
                    <div class="ld-month-head">
                        <div>
                            <h2 class="ld-month-name">{{ $monthDate->format('F Y') }} Lucky Draw</h2>
                            <div class="ld-month-date">Completed {{ $announcedAt?->format('M d, Y') ?? $monthDate->endOfMonth()->format('M d, Y') }}</div>
                        </div>
                        <span class="ld-completed-badge"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Completed</span>
                    </div>

                    <div class="ld-month-stats" aria-label="Monthly draw totals">
                        <div class="ld-month-stat">
                            <div class="ld-month-stat-label">Total participants</div>
                            <div class="ld-month-stat-value">{{ number_format($draw->participants_count) }}</div>
                        </div>
                        <div class="ld-month-stat">
                            <div class="ld-month-stat-label">Winners this month</div>
                            <div class="ld-month-stat-value">{{ number_format($draw->winners->count()) }}</div>
                        </div>
                    </div>

                    <h3 class="ld-winners-title"><i class="fa-solid fa-trophy" aria-hidden="true"></i> Winner prizes</h3>
                    @if($draw->winners->isNotEmpty())
                        <div class="ld-winner-list">
                            @foreach($draw->winners as $winner)
                                <div class="ld-winner-row">
                                    <div class="ld-winner-name">{{ $winner->user->name ?? 'Winner' }}</div>
                                    <div class="ld-winner-prize">
                                        {{ $winner->token_reward ? \App\Support\ZrkFormatter::format($winner->token_reward) . ' ZRK' : 'Prize credited' }}
                                        <small>${{ number_format((float) $winner->prize_amount, 5) }} value</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="ld-no-winners"><i class="fa-solid fa-circle-info" aria-hidden="true"></i>No winners were recorded for this monthly draw.</div>
                    @endif
                </article>
            @endforeach
        </div>

        @if($draws->hasPages())
            <nav class="ld-pagination" aria-label="Lucky draw history pages">
                @if($draws->onFirstPage())
                    <span>← Previous</span>
                @else
                    <a href="{{ $draws->previousPageUrl() }}">← Previous</a>
                @endif
                @foreach($draws->getUrlRange(1, $draws->lastPage()) as $page => $url)
                    @if($page === $draws->currentPage())
                        <span class="current" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
                @if($draws->hasMorePages())
                    <a href="{{ $draws->nextPageUrl() }}">Next →</a>
                @else
                    <span>Next →</span>
                @endif
            </nav>
        @endif
    @else
        <div class="ld-empty"><i class="fa-solid fa-inbox" aria-hidden="true"></i>No completed monthly draws are available yet.</div>
    @endif

    <a href="{{ route('user.lucky-draw') }}" class="ld-back"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to ZRK Lucky Draw</a>
</div>
@endsection
