@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.winners-hero{
    width:100%;
    margin-top:14px;
    border-radius:18px;
    overflow:hidden;
    position:relative;
    background:radial-gradient(circle at 50% 0%,rgba(0,169,255,.18),transparent 60%),linear-gradient(145deg,rgba(16,35,65,.92),rgba(5,11,24,.98));
    border:1px solid rgba(0,217,255,.2);
    box-shadow:0 12px 30px rgba(0,0,0,.4)
}

.winners-hero-bg{
    position:absolute;
    inset:0;
    background:radial-gradient(circle at 20% 10%,rgba(0,217,255,.12),transparent 55%)
}

.winners-hero-inner{
    position:relative;
    padding:20px 16px;
    text-align:center
}

.winners-badge{
    display:inline-flex;
    align-items:center;
    gap:5px;
    background:rgba(0,169,255,.12);
    border:1px solid rgba(0,217,255,.25);
    color:#52dbff;
    font-size:10px;
    font-weight:700;
    letter-spacing:.5px;
    padding:4px 12px;
    border-radius:99px;
    text-transform:uppercase
}

.winners-title{
    font-size:20px;
    font-weight:800;
    color:#fff;
    margin-top:10px
}

.winners-subtitle{
    font-size:11px;
    color:#8fa0b7;
    margin-top:3px
}

.winners-table{
    width:100%;
    margin-top:16px;
    border-collapse:collapse
}

.winners-table thead tr{
    background:rgba(255,255,255,.06);
    border-bottom:1px solid rgba(255,255,255,.1)
}

.winners-table th{
    padding:12px 10px;
    text-align:left;
    font-size:11px;
    font-weight:700;
    color:#52dbff;
    text-transform:uppercase;
    letter-spacing:.3px
}

.winners-table tbody tr{
    border-bottom:1px solid rgba(255,255,255,.06);
    transition:background .2s ease
}

.winners-table tbody tr:hover{
    background:rgba(255,255,255,.03)
}

.winners-table td{
    padding:12px 10px;
    font-size:12px;
    color:#fff
}

.winner-rank{
    font-weight:800;
    color:#52dbff;
    min-width:30px
}

.winner-name{
    font-weight:600;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
    max-width:120px
}

.winner-prize{
    font-weight:800;
    color:#66bb6a
}

.winner-time{
    font-size:10px;
    color:#8fa0b7
}

.winners-empty{
    text-align:center;
    padding:40px 20px;
    color:#8fa0b7
}

.winners-empty i{
    font-size:48px;
    display:block;
    margin-bottom:12px;
    opacity:.4
}

.back-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    margin-top:16px;
    padding:10px 16px;
    border:1px solid rgba(0,217,255,.25);
    border-radius:12px;
    background:transparent;
    color:#52dbff;
    font-size:12px;
    font-weight:600;
    cursor:pointer;
    transition:all .2s ease;
    text-decoration:none;
    display:block;
    width:fit-content
}

.back-btn:hover{
    background:rgba(0,169,255,.1);
    border-color:rgba(0,217,255,.45)
}

.pagination-wrapper{
    margin-top:20px;
    display:flex;
    justify-content:center;
    gap:4px;
    flex-wrap:wrap
}

.pagination-wrapper a,
.pagination-wrapper span{
    padding:6px 10px;
    border-radius:6px;
    border:1px solid rgba(0,217,255,.18);
    color:#52dbff;
    font-size:11px;
    font-weight:600;
    text-decoration:none;
    transition:all .2s ease;
    background:rgba(255,255,255,.02)
}

.pagination-wrapper a:hover{
    background:rgba(0,169,255,.12);
    border-color:rgba(0,217,255,.35)
}

.pagination-wrapper .active{
    background:rgba(0,169,255,.2);
    border-color:rgba(0,217,255,.45)
}

.pagination-wrapper span.disabled{
    opacity:.4;
    cursor:not-allowed
}

/* Mobile: table horizontally scrollable */
.table-scroll{
    width:100%;
    overflow-x:auto;
    -webkit-overflow-scrolling:touch;
    border-radius:12px
}
.winners-table{min-width:330px}

@media (max-width:360px){
    .winners-table th,.winners-table td{padding:10px 6px}
    .winner-name{max-width:96px}
}
</style>

<!-- Hero Card -->
<div class="winners-hero">
    <div class="winners-hero-bg"></div>
    <div class="winners-hero-inner">
        <div class="winners-badge"><i class="fa-solid fa-trophy"></i> Monthly Winners</div>
        <div class="winners-title">🏆 ZRK Lucky Draw Winners</div>
        <div class="winners-subtitle">Each completed monthly draw awards 5% of eligible participants ZRK prizes worth $200.00000-$500.00000.</div>
    </div>
</div>

<!-- Winners Table -->
@if($winners->count() > 0)
    <div class="table-scroll">
    <table class="winners-table">
        <thead>
            <tr>
                <th style="width: 40px;">#</th>
                <th>Winner Name</th>
                <th style="text-align: right;">Prize Won</th>
                <th style="text-align: right; width: 100px;">Date Won</th>
            </tr>
        </thead>
        <tbody>
            @foreach($winners as $index => $winner)
            <tr>
                <td class="winner-rank">{{ ($winners->currentPage() - 1) * $winners->perPage() + $loop->iteration }}</td>
                <td class="winner-name" title="{{ $winner->user->name }}">{{ $winner->user->name }}<br><span class="winner-time">{{ $winner->luckyDraw->title ?? 'Monthly Lucky Draw' }}</span></td>
                <td class="winner-prize" style="text-align: right;">{{ $winner->token_reward ? \App\Support\ZrkFormatter::format($winner->token_reward) . ' ZRK' : '$' . number_format($winner->prize_amount, 5) . ' legacy prize' }}</td>
                <td class="winner-time" style="text-align: right;">{{ $winner->opened_at ? $winner->opened_at->format('M d, Y') : 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>

    <!-- Pagination -->
    @if($winners->hasPages())
    <div class="pagination-wrapper">
        {{-- Previous Page Link --}}
        @if ($winners->onFirstPage())
            <span class="disabled">← Previous</span>
        @else
            <a href="{{ $winners->previousPageUrl() }}">← Previous</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($winners->getUrlRange(1, $winners->lastPage()) as $page => $url)
            @if ($page == $winners->currentPage())
                <span class="active">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($winners->hasMorePages())
            <a href="{{ $winners->nextPageUrl() }}">Next →</a>
        @else
            <span class="disabled">Next →</span>
        @endif
    </div>
    @endif
@else
    <div class="winners-empty">
        <i class="fa-solid fa-inbox"></i>
        <p>No monthly lucky-draw winners have been announced yet.</p>
        <p style="font-size: 10px; margin-top: 8px; color: #5fa0b7;">Confirmed winners and credited prizes will appear here after each monthly draw.</p>
    </div>
@endif

<!-- Back Button -->
<a href="{{ route('user.lucky-draw') }}" class="back-btn">
    <i class="fa-solid fa-arrow-left"></i> Back to ZRK Lucky Draw
</a>

@endsection
