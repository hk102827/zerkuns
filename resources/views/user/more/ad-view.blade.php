@php $activeNav = 'ads'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.ad-view-wrap{padding-top:14px}.ad-view-card{overflow:hidden;border:1px solid rgba(40,145,255,.2);border-radius:16px;background:linear-gradient(145deg,rgba(16,35,65,.82),rgba(8,20,38,.92))}.ad-view-copy{padding:15px}.ad-view-title{color:#f5f9ff;font-size:16px;font-weight:800}.ad-view-description{margin-top:5px;color:#8da6c5;font-size:11px;line-height:1.55}.ad-frame{display:block;width:100%;height:min(62vh,600px);min-height:320px;border:0;background:#fff}.ad-video{display:block;width:100%;max-height:min(62vh,600px);background:#000}.ad-view-meta{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:12px;color:#8da6c5;font-size:10px}.ad-view-action{display:flex;width:100%;align-items:center;justify-content:center;gap:8px;margin-top:12px;padding:13px;border:1px solid rgba(0,217,255,.28);border-radius:11px;background:linear-gradient(100deg,#087bff,#00a9ff 66%,#00d9ff);color:#04111f;font-size:13px;font-weight:850;cursor:pointer}.ad-view-action:disabled{opacity:.5;cursor:not-allowed}.ad-view-fallback{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:8px;padding:11px;border:1px solid rgba(0,217,255,.25);border-radius:10px;color:#52dbff;font-size:11px;font-weight:750;text-decoration:none}.ad-view-fallback:hover{background:rgba(0,169,255,.08)}.ad-view-status{min-height:17px;margin-top:8px;color:#8da6c5;font-size:10px;text-align:center}.ad-view-status.error{color:#ffb6b6}.ad-view-status.success{color:#9ff0d0}
.ad-external-task{display:grid;min-height:190px;place-items:center;padding:24px;background:radial-gradient(ellipse at 50% 30%,rgba(0,169,255,.12),transparent 65%);text-align:center}.ad-external-task i{color:#52dbff;font-size:30px}.ad-external-task strong{display:block;margin-top:12px;color:#eaf7ff;font-size:13px}.ad-external-task span{display:block;max-width:320px;margin:6px auto 0;color:#8da6c5;font-size:11px;line-height:1.6}
</style>

<div class="ad-view-wrap">
    <section class="ad-view-card">
        <div class="ad-view-copy">
            <h1 class="ad-view-title">{{ $ad->title }}</h1>
            @if($ad->description)<p class="ad-view-description">{{ $ad->description }}</p>@endif
            <div class="ad-view-meta">
                <span>Reward: <strong class="text-cyan-300">+@zrk($ad->reward_points) ZRK</strong></span>
                <span>{{ $ad->completion_mode === 'time' ? $ad->view_duration_seconds.' second view' : 'Click to claim' }}</span>
            </div>
        </div>

        @if($isVideo)
            <video class="ad-video" src="{{ $ad->link }}" controls playsinline preload="metadata">
                Your browser does not support embedded video. Use the task link below.
            </video>
        @elseif($isEmbeddableVideo)
            <iframe
                class="ad-frame"
                src="{{ $embedUrl }}"
                title="{{ $ad->title }}"
                loading="eager"
                referrerpolicy="strict-origin-when-cross-origin"
                allow="autoplay; fullscreen; picture-in-picture; encrypted-media"
                sandbox="allow-forms allow-scripts allow-popups allow-popups-to-escape-sandbox allow-presentation">
            </iframe>
        @else
            <div class="ad-external-task">
                <div>
                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                    <strong>Open this task on its website</strong>
                    <span>External websites and shortened links may block embedded viewing. Open the task link below to continue.</span>
                </div>
            </div>
        @endif

        <div class="ad-view-copy">
            @if($ad->completion_mode === 'time')
                <button type="button" class="ad-view-action" id="claimAdButton" disabled>
                    <i class="fa-solid fa-hourglass-half"></i>
                    <span id="claimAdLabel">Wait {{ $remainingSeconds }} seconds</span>
                </button>
            @else
                <button type="button" class="ad-view-action" id="claimAdButton">
                    <i class="fa-solid fa-circle-check"></i>
                    <span id="claimAdLabel">Claim {{ \App\Support\ZrkFormatter::format($ad->reward_points) }} ZRK</span>
                </button>
            @endif
            <a class="ad-view-fallback" href="{{ $ad->link }}" target="_blank" rel="noopener noreferrer">
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                Open task link in a new tab
            </a>
            <div class="ad-view-status" id="adViewStatus" role="status" aria-live="polite"></div>
        </div>
    </section>
</div>

<script>
(function () {
    var button = document.getElementById('claimAdButton');
    var label = document.getElementById('claimAdLabel');
    var status = document.getElementById('adViewStatus');
    if (!button) return;

    var secondsLeft = {{ (int) $remainingSeconds }};
    var timedAd = @json($ad->completion_mode === 'time');
    var defaultLabel = @json('Claim ' . \App\Support\ZrkFormatter::format($ad->reward_points) . ' ZRK');

    if (timedAd) {
        var countdown = window.setInterval(function () {
            secondsLeft = Math.max(0, secondsLeft - 1);
            if (secondsLeft === 0) {
                window.clearInterval(countdown);
                button.disabled = false;
                label.textContent = defaultLabel;
            } else {
                label.textContent = 'Wait ' + secondsLeft + ' seconds';
            }
        }, 1000);
        if (secondsLeft === 0) button.disabled = false;
    }

    button.addEventListener('click', async function () {
        button.disabled = true;
        status.className = 'ad-view-status';
        status.textContent = 'Claiming your reward...';

        try {
            var response = await fetch(@json($completionRoute), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                },
                credentials: 'same-origin',
            });
            var result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Unable to claim this task reward.');
            }

            status.className = 'ad-view-status success';
            status.textContent = result.already_completed
                ? 'This task has already been completed.'
                : '+' + new Intl.NumberFormat('en-IN', { minimumFractionDigits: 5, maximumFractionDigits: 5 }).format(Number(result.reward_points)) + ' ZRK added to your balance.';
            label.textContent = 'Completed';
            document.querySelectorAll('[data-user-token-balance]').forEach(function (element) {
                element.textContent = new Intl.NumberFormat('en-IN', { minimumFractionDigits: 5, maximumFractionDigits: 5 }).format(Number(result.points));
            });
        } catch (error) {
            status.className = 'ad-view-status error';
            status.textContent = error.message;
            button.disabled = timedAd && secondsLeft > 0;
        }
    });
})();
</script>
@endsection
