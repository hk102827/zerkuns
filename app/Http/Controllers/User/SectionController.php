<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ad;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawWinner;
use App\Models\MiddleManApplication;
use App\Models\MiddleManBid;
use App\Models\StreakCheckin;
use App\Models\UserLevelUpHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\UserTokenTransfer;
use App\Models\UserPointAdjustment;
use App\Models\SpecialAd;
use App\Models\UserPromotion;
use App\Models\UserSpecialAdCompletion;
use App\Models\UserSpecialAdView;
use App\Models\UserAdCompletion;
use App\Models\UserAdView;
use App\Models\CollaborationProject;
use App\Models\ProMembership;
use App\Models\UserBoost;
use App\Models\UserMiningHistory;
use App\Models\UserWeeklyStreakClaim;
use App\Models\CryptoPayment;
use App\Services\PayGateException;
use App\Services\PayGateService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Log;

class SectionController extends Controller
{
    public function refer()
    {
        return view('user.refer');
    }

    public function more()
    {
        return view('user.more');
    }

    public function collab()
    {
        return view('user.collab');
    }

    public function collabHistory()
    {
        $requests = CollaborationProject::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('user.collab-history', compact('requests'));
    }

    public function collabProjects()
    {
        $user = Auth::user();
        $projects = CollaborationProject::where('status', 'approved')
            ->where(function ($query) use ($user) {
                $query->whereNull('user_id')
                    ->orWhere('user_id', $user->id)
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('is_admin', true));
            })
            ->latest()
            ->get();

        return view('user.collab-projects', compact('projects'));
    }

    public function submitCollab(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'platform' => ['nullable', 'string', 'max:100'],
            'link' => ['nullable', 'url', 'max:500'],
            'description' => ['required', 'string', 'max:1500'],
            'contact_details' => ['required', 'string', 'max:255'],
            'offer_details' => ['required', 'string', 'max:1500'],
        ]);

        $project = CollaborationProject::create(array_merge($data, [
            'user_id' => Auth::id(),
            'status' => 'awaiting_payment',
            'submission_fee' => CollaborationProject::SUBMISSION_FEE,
        ]));

        return redirect()->route('user.crypto.deposit', [
            'amount' => number_format(CollaborationProject::SUBMISSION_FEE, 5, '.', ''),
            'purpose' => 'collaboration_request',
            'purpose_id' => $project->id,
        ])->with('success', 'Pay $5.00000 to submit your collaboration request.');
    }

    public function ads()
    {
        Ad::expirePastDue();
        $completedAdIds = UserAdCompletion::where('user_id', Auth::id())
            ->pluck('ad_id')
            ->all();
        $ads = Ad::where('status', 'active')
            ->whereNotIn('id', $completedAdIds)
            ->latest()
            ->get();
        $specialAd = $this->nextSpecialAd(Auth::user());

        return view('user.more.ads', compact('ads', 'specialAd'));
    }

    public function showAd(Ad $ad)
    {
        Ad::expirePastDue();
        abort_unless($ad->status === 'active' && filled($ad->link), 404);

        if (UserAdCompletion::where('user_id', Auth::id())->where('ad_id', $ad->id)->exists()) {
            return redirect()->route('user.ads')->with('success', 'You have already completed this task.');
        }

        $userAdView = UserAdView::firstOrCreate(
            ['user_id' => Auth::id(), 'ad_id' => $ad->id],
            ['started_at' => now()]
        );
        $remainingSeconds = max(0, (int) $ad->view_duration_seconds - $userAdView->started_at->diffInSeconds(now()));

        return view('user.more.ad-view', [
            'ad' => $ad,
            'remainingSeconds' => $remainingSeconds,
            'completionRoute' => route('user.ads.complete', $ad),
            'embedUrl' => $this->adEmbedUrl($ad->link),
            'isEmbeddableVideo' => $this->isEmbeddableVideoUrl($ad->link),
            'isVideo' => $this->isVideoUrl($ad->link),
        ]);
    }

    public function showSpecialAd(SpecialAd $specialAd)
    {
        abort_unless($specialAd->status === 'active' && filled($specialAd->link), 404);

        $user = Auth::user();
        $nextAd = $this->nextSpecialAd($user);
        if (!$nextAd || $nextAd->id !== $specialAd->id) {
            return redirect()->route('user.ads')->withErrors([
                'special_ad' => 'Complete the current special task before starting another one.',
            ]);
        }

        $userAdView = UserSpecialAdView::firstOrCreate(
            ['user_id' => $user->id, 'special_ad_id' => $specialAd->id],
            ['started_at' => now()]
        );
        $remainingSeconds = max(0, (int) $specialAd->view_duration_seconds - $userAdView->started_at->diffInSeconds(now()));

        return view('user.more.ad-view', [
            'ad' => $specialAd,
            'remainingSeconds' => $remainingSeconds,
            'completionRoute' => route('user.ads.special.complete', $specialAd),
            'embedUrl' => $this->adEmbedUrl($specialAd->link),
            'isEmbeddableVideo' => $this->isEmbeddableVideoUrl($specialAd->link),
            'isVideo' => $this->isVideoUrl($specialAd->link),
        ]);
    }

    public function adHistory()
    {
        $userId = Auth::id();

        return view('user.more.ad-history', [
            'adCompletions' => UserAdCompletion::with('ad')
                ->where('user_id', $userId)
                ->latest('completed_at')
                ->paginate(10, ['*'], 'tasks_page'),
            'specialAdCompletions' => UserSpecialAdCompletion::with('specialAd')
                ->where('user_id', $userId)
                ->latest('completed_at')
                ->paginate(10, ['*'], 'special_page'),
        ]);
    }

    public function promotionHistory()
    {
        return view('user.more.promotion-history', [
            'promotions' => UserPromotion::where('user_id', Auth::id())
                ->latest()
                ->paginate(10),
        ]);
    }

    public function completeAd(Ad $ad)
    {
        Ad::expirePastDue();
        abort_unless($ad->status === 'active' && filled($ad->link), 404);
        $adView = UserAdView::where('user_id', Auth::id())->where('ad_id', $ad->id)->first();
        abort_unless($adView, 403);

        if ($ad->completion_mode === 'time'
            && $adView->started_at->copy()->addSeconds((int) $ad->view_duration_seconds)->isFuture()) {
            return response()->json([
                'success' => false,
                'message' => 'Keep the ad open until the timer finishes before claiming your ZRK.',
            ], 422);
        }

        $result = DB::transaction(function () use ($ad): array {
            $user = User::whereKey(Auth::id())->lockForUpdate()->firstOrFail();
            $completion = UserAdCompletion::where('user_id', $user->id)
                ->where('ad_id', $ad->id)
                ->lockForUpdate()
                ->first();

            if ($completion) {
                return [
                    'already_completed' => true,
                    'reward_points' => 0,
                    'points' => (int) $user->fresh()->points,
                ];
            }

            $reward = max(0, (int) $ad->reward_points);
            UserAdCompletion::create([
                'user_id' => $user->id,
                'ad_id' => $ad->id,
                'reward_points' => $reward,
                'completed_at' => now(),
            ]);

            $user->points = (int) $user->points + $reward;
            $user->save();
            if ($reward > 0) {
                app(\App\Services\ReferralCommissionService::class)->awardForEarning($user, $reward);
            }

            return [
                'already_completed' => false,
                'reward_points' => $reward,
                'points' => (int) $user->points,
            ];
        });

        return response()->json([
            'success' => true,
            'already_completed' => $result['already_completed'],
            'reward_points' => $result['reward_points'],
            'points' => $result['points'],
        ]);
    }

    public function completeSpecialAd(Request $request, SpecialAd $specialAd)
    {
        $user = Auth::user();

        if ($specialAd->status === 'active' && UserSpecialAdCompletion::where('user_id', $user->id)
            ->where('special_ad_id', $specialAd->id)
            ->exists()) {
            return response()->json([
                'success' => true,
                'already_completed' => true,
                'reward_points' => 0,
                'points' => (int) $user->fresh()->points,
            ]);
        }

        $nextAd = $this->nextSpecialAd($user);

        if ($specialAd->status !== 'active' || !$nextAd || $nextAd->id !== $specialAd->id) {
            return response()->json([
                'success' => false,
                'message' => 'Complete the current special task before starting another one.',
            ], 422);
        }

        $adView = UserSpecialAdView::where('user_id', $user->id)
            ->where('special_ad_id', $specialAd->id)
            ->first();

        if (!$adView) {
            abort(403);
        }

        if ($specialAd->completion_mode === 'time'
            && $adView->started_at->copy()->addSeconds((int) $specialAd->view_duration_seconds)->isFuture()) {
            return response()->json([
                'success' => false,
                'message' => 'Keep the ad open until the timer finishes before claiming your ZRK.',
            ], 422);
        }

        $result = DB::transaction(function () use ($user, $specialAd): array {
            $alreadyComplete = UserSpecialAdCompletion::where('user_id', $user->id)
                ->where('special_ad_id', $specialAd->id)
                ->lockForUpdate()
                ->first();

            if ($alreadyComplete) {
                return ['already_completed' => true, 'points' => (int) $user->fresh()->points];
            }

            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $lockedUser->points = (int) $lockedUser->points + $specialAd->reward_points;
            $lockedUser->save();
            if ($specialAd->reward_points > 0) {
                app(\App\Services\ReferralCommissionService::class)->awardForEarning($lockedUser, (int) $specialAd->reward_points);
            }
            UserSpecialAdCompletion::create([
                'user_id' => $lockedUser->id,
                'special_ad_id' => $specialAd->id,
                'reward_points' => $specialAd->reward_points,
                'completed_at' => now(),
            ]);

            return ['already_completed' => false, 'points' => (int) $lockedUser->points];
        });

        return response()->json([
            'success' => true,
            'already_completed' => $result['already_completed'],
            'reward_points' => $result['already_completed'] ? 0 : (int) $specialAd->reward_points,
            'points' => $result['points'],
        ]);
    }

    public function nextSpecialAd(User $user): ?SpecialAd
    {
        $completedIds = UserSpecialAdCompletion::where('user_id', $user->id)->pluck('special_ad_id');

        return SpecialAd::where('status', 'active')
            ->whereNotIn('id', $completedIds)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();
    }

    public function promotion()
    {
        $user = Auth::user();
        $coins = \App\Models\CryptoPayment::availableCoins();
        $durationPlans = UserPromotion::durationPlans();

        return view('user.more.promotion', compact('user', 'coins', 'durationPlans'));
    }

    public function promotionCreatePayment(Request $request, PayGateService $payGate)
    {
        // Validate promotion form first
        $request->validate([
            'title' => 'required|string|max:100',
            'website_link' => 'required|url',
            'message' => 'required|string|max:500',
            'duration_days' => ['required', 'integer', 'in:1,7,30'],
            'coin' => 'required|string|in:TRX,USDT,BTC,ETH,SOL,LTC',
        ]);

        $user = Auth::user();
        $plan = UserPromotion::durationPlans()[(int) $request->input('duration_days')];
        $price = $plan['price'];
        $coin = strtoupper($request->coin);
        $coins = \App\Models\CryptoPayment::supportedCoins();
        if (!$payGate->isConfigured($coin)) {
            return response()->json([
                'success' => false,
                'message' => 'Crypto payments are temporarily unavailable. Please contact support.',
            ], 503);
        }

        if (!isset($coins[$coin])) {
            return response()->json(['success' => false, 'message' => 'Invalid coin.'], 400);
        }

        // Create promotion record first
        $promo = UserPromotion::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'website_link' => $request->website_link,
            'message' => $request->message,
            'duration_days' => $plan['days'],
            'price_paid' => $price,
            'status' => 'pending_payment',
            'purchased_at' => now(),
        ]);

        // Create crypto payment for this promotion
        $payment = CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => $coin,
            'network' => $coins[$coin]['network'],
            'amount' => 0,
            'usd_amount' => $price,
            'wallet_address' => null,
            'tx_hash' => null,
            'purpose' => 'promotion',
            'purpose_id' => $promo->id,
            'status' => 'pending',
        ]);

        try {
            $payGate->createOrderPayment(
                $payment,
                route('user.crypto.ipn'),
                'Zerkun paid promotion #' . $promo->id
            );
        } catch (ConnectionException|RequestException|\RuntimeException $exception) {
            $payment->update(['status' => 'failed']);
            Log::error('PayGate.to promotion invoice creation failed.', [
                'payment_id' => $payment->id,
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $exception instanceof PayGateException
                    ? $exception->getMessage()
                    : 'The payment provider could not create your invoice. Please try again.',
            ], 502);
        }

        return response()->json([
            'success' => true,
            'message' => 'Promotion created. Send the exact amount shown; payment status updates automatically.',
            'promo_id' => $promo->id,
            'duration_days' => $plan['days'],
            'payment' => [
                'id' => $payment->id,
                'coin' => $payment->coin,
                'network' => $payment->network,
                'amount' => rtrim(rtrim(number_format((float) $payment->gateway_pay_amount, 18, '.', ''), '0'), '.'),
                'usd_amount' => '$' . number_format($payment->usd_amount, 5),
                'wallet_address' => $payment->wallet_address,
                'gateway_status' => $payment->gateway_status,
            ],
        ]);
    }

    public function promotionConfirmPayment(Request $request, PayGateService $payGate)
    {
        $request->validate([
            'payment_id' => 'required|integer',
        ]);

        $payment = CryptoPayment::query()
            ->where('user_id', Auth::id())
            ->where('purpose', 'promotion')
            ->whereKey($request->integer('payment_id'))
            ->first();
        if (!$payment) {
            return response()->json(['success' => false, 'message' => 'Payment not found.'], 404);
        }

        return app(CryptoPaymentController::class)->confirm($request, $payGate);
    }

    public function social()
    {
        return view('user.more.social');
    }

    public function streak()
    {
        return view('user.more.streak');
    }

    public function teamChallenge()
    {
        return view('user.more.team-challenge');
    }

    public function dailyCheckIn()
    {
        return view('user.more.daily-checkin');
    }

    public function tokenExchange(Request $request)
    {
        return view('user.more.token-exchange', [
            'user' => Auth::user(),
            'mode' => $request->query('mode', 'receive') === 'send' ? 'send' : 'receive',
        ]);
    }

    public function exchangers()
    {
        return view('user.more.exchangers', [
            'user' => Auth::user(),
        ]);
    }

    public function tokenTransferHistory()
    {
        $user = Auth::user();

        return view('user.more.token-transfer-history', [
            'user' => $user,
            'tokensSentTotal' => UserTokenTransfer::where('sender_id', $user->id)->sum('amount'),
            'tokensReceivedTotal' => UserTokenTransfer::where('recipient_id', $user->id)->sum('amount'),
            'sentTransfers' => UserTokenTransfer::with('recipient:id,name,zrk_address')
                ->where('sender_id', $user->id)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(15, ['*'], 'sent_page'),
            'receivedTransfers' => UserTokenTransfer::with('sender:id,name,zrk_address')
                ->where('recipient_id', $user->id)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(15, ['*'], 'received_page'),
        ]);
    }

    public function middleMan()
    {
        return view('user.more.traders-coming-soon');
    }

    public function exchangerProfile()
    {
        $user = Auth::user();
        $userId = $user->id;
        $activeMembership = ProMembership::where('user_id', $user->id)
            ->active()
            ->latest('starts_at')
            ->first();
        $user->pro_membership_id = $activeMembership?->id;

        $isMining = $user->mining_started_at
            && (($activeMembership && !$activeMembership->expires_at)
                || ($user->mining_ends_at && now()->lt($user->mining_ends_at)));
        $application = MiddleManApplication::where('user_id', $user->id)
            ->where('status', 'approved')
            ->latest()
            ->first() ?? MiddleManApplication::where('user_id', $user->id)->latest()->first();

        $memberships = ProMembership::where('user_id', $userId)->latest('starts_at')->get();
        $speedBoosters = UserBoost::where('user_id', $userId)
            ->where('boost_type', 'booster')
            ->latest()
            ->get();
        $timeBoosters = UserBoost::where('user_id', $userId)
            ->where('boost_type', 'auto_mining')
            ->latest()
            ->get();
        $weeklyStreakClaims = UserWeeklyStreakClaim::where('user_id', $userId)
            ->orderByDesc('claimed_at')
            ->get();
        $monthlyStreakHistory = UserLevelUpHistory::where('user_id', $userId)
            ->where('claim_type', 'monthly_streak')
            ->orderByDesc('claimed_at')
            ->get();
        $luckyDrawEntries = LuckyDrawParticipant::with('luckyDraw:id,title,draw_month,entry_fee,status')
            ->where('user_id', $userId)
            ->latest()
            ->get();
        $luckyDrawWinnings = LuckyDrawWinner::with('luckyDraw:id,title,draw_month,entry_fee,status')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        $luckyDrawEntryTokens = (int) $luckyDrawEntries->sum('token_reward');
        $luckyDrawWonTokens = (int) $luckyDrawWinnings
            ->filter(fn ($win) => $win->status === 'opened' || ($win->status === 'confirmed' && $win->opened_at !== null))
            ->sum('token_reward');
        $referralEarningTokens = (float) ($user->referral_earnings ?? 0);
        $proMembershipBoughtTokens = (int) $memberships->sum('token_reward');
        $speedBoosterBoughtTokens = (int) $speedBoosters->sum('token_reward');
        $miningBoosterBoughtTokens = (int) $timeBoosters->sum('token_reward');
        $boughtTokens = $proMembershipBoughtTokens + $speedBoosterBoughtTokens + $miningBoosterBoughtTokens;
        $taskEarnedTokens = (int) UserAdCompletion::where('user_id', $userId)->sum('reward_points')
            + (int) UserSpecialAdCompletion::where('user_id', $userId)->sum('reward_points');
        $miningHistoryQuery = UserMiningHistory::query()->where('user_id', $userId);
        $recordedMining = (float) (clone $miningHistoryQuery)->sum('earned_amount');
        $recordedCreditedPoints = (int) (clone $miningHistoryQuery)->sum('credited_points');
        $legacyMinedPoints = max(0, (int) ($user->total_mined_tokens ?? 0) - $recordedCreditedPoints);
        $miningEarned = $legacyMinedPoints + $recordedMining;
        if ($isMining && $user->mining_last_credited_at) {
            $creditUntil = $user->mining_ends_at ? now()->min($user->mining_ends_at) : now();
            $pendingSeconds = max(0, $user->mining_last_credited_at->diffInSeconds($creditUntil));
            $miningEarned += $pendingSeconds * BoostController::miningPointsPerSecondForUser($user);
        }
        $totalTokensFromRequestedSources = $miningEarned
            + $referralEarningTokens
            + $boughtTokens
            + $taskEarnedTokens
            + $luckyDrawEntryTokens
            + $luckyDrawWonTokens;
        $miningDuration = MinerController::miningCycleDurationLabel($user);
        $tokensSentTotal = (int) UserTokenTransfer::where('sender_id', $userId)->sum('amount');
        $tokensReceivedTotal = (int) UserTokenTransfer::where('recipient_id', $userId)->sum('amount');
        $levelOneIds = User::where('referred_by', $userId)->pluck('id');
        $levelTwoIds = $levelOneIds->isEmpty()
            ? collect()
            : User::whereIn('referred_by', $levelOneIds)->pluck('id');
        $levelThreeIds = $levelTwoIds->isEmpty()
            ? collect()
            : User::whereIn('referred_by', $levelTwoIds)->pluck('id');
        $totalTeam = $levelOneIds->count() + $levelTwoIds->count() + $levelThreeIds->count();

        app(MinerController::class)->creditElapsedMining($user);
        $user->refresh();
        $dashboardBalance = MinerController::dashboardBalanceForUser($user);
        $dashboardMined = (float) ($user->total_mined_tokens ?? 0);
        $sentTokensForDashboard = (int) UserTokenTransfer::where('sender_id', $userId)->sum('amount');
        $subtractedTokensForDashboard = (int) UserPointAdjustment::where('user_id', $userId)
            ->where('action', 'subtract')
            ->sum('amount');
        $dashboardTotalEarning = $dashboardBalance + $sentTokensForDashboard + $subtractedTokensForDashboard;

        return view('user.more.exchanger-profile', [
            'user' => $user,
            'miningSpeed' => BoostController::miningPointsPerSecondForUser($user),
            'miningDuration' => $miningDuration,
            'isMining' => (bool) $isMining,
            'activeMembership' => $activeMembership,
            'memberships' => $memberships,
            'speedBoosters' => $speedBoosters,
            'timeBoosters' => $timeBoosters,
            'weeklyStreakClaims' => $weeklyStreakClaims,
            'monthlyStreakHistory' => $monthlyStreakHistory,
            'luckyDrawEntries' => $luckyDrawEntries,
            'luckyDrawWinnings' => $luckyDrawWinnings,
            'luckyDrawEntryTokens' => $luckyDrawEntryTokens,
            'luckyDrawWonTokens' => $luckyDrawWonTokens,
            'referralEarningTokens' => $referralEarningTokens,
            'boughtTokens' => $boughtTokens,
            'proMembershipBoughtTokens' => $proMembershipBoughtTokens,
            'speedBoosterBoughtTokens' => $speedBoosterBoughtTokens,
            'miningBoosterBoughtTokens' => $miningBoosterBoughtTokens,
            'taskEarnedTokens' => $taskEarnedTokens,
            'totalTokensFromRequestedSources' => $totalTokensFromRequestedSources,
            'miningEarned' => $miningEarned,
            'totalTeam' => $totalTeam,
            'dashboardBalance' => $dashboardBalance,
            'dashboardMined' => $dashboardMined,
            'dashboardTotalEarning' => $dashboardTotalEarning,
            'claimedWeeklyStreaks' => $weeklyStreakClaims->count(),
            'claimedMonthlyStreaks' => $monthlyStreakHistory->count(),
            'timeBoosterCount' => $timeBoosters->count(),
            'purchasedSpeedBoosts' => $speedBoosters->count(),
            'purchasedProMemberships' => $memberships->count(),
            'application' => $application,
            'isVerified' => MiddleManApplication::where('user_id', $user->id)
                ->where('status', 'approved')
                ->exists(),
            'bids' => MiddleManBid::where('user_id', $user->id)->latest()->get(),
            'tokensSentTotal' => $tokensSentTotal,
            'tokensReceivedTotal' => $tokensReceivedTotal,
        ]);
    }

    private function adEmbedUrl(string $url): string
    {
        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        parse_str($parts['query'] ?? '', $query);

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $videoId = trim($path, '/');
            return $videoId !== '' ? 'https://www.youtube-nocookie.com/embed/' . rawurlencode($videoId) : $url;
        }

        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            $videoId = $query['v'] ?? null;
            if (!$videoId && preg_match('~/(?:embed|shorts)/([^/?]+)~', $path, $matches)) {
                $videoId = $matches[1];
            }

            return $videoId ? 'https://www.youtube-nocookie.com/embed/' . rawurlencode($videoId) : $url;
        }

        if (in_array($host, ['vimeo.com', 'www.vimeo.com'], true)
            && preg_match('~/(?:video/)?(\d+)~', $path, $matches)) {
            return 'https://player.vimeo.com/video/' . $matches[1];
        }

        return $url;
    }

    private function isVideoUrl(string $url): bool
    {
        $path = parse_url($url, PHP_URL_PATH) ?? '';

        return (bool) preg_match('/\.(mp4|webm|ogg|mov)(?:$)/i', $path);
    }

    private function isEmbeddableVideoUrl(string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return in_array($host, [
            'youtu.be',
            'www.youtu.be',
            'youtube.com',
            'www.youtube.com',
            'm.youtube.com',
            'youtube-nocookie.com',
            'www.youtube-nocookie.com',
            'vimeo.com',
            'www.vimeo.com',
        ], true);
    }

    public function updateExchangerProfile(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'experience' => ['required', 'string', 'max:1000'],
            'contact_method' => ['required', 'string', 'in:WhatsApp,Telegram,Email'],
            'availability' => ['required', 'string', 'in:Full time,Part time'],
        ]);

        $application = MiddleManApplication::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->latest()
            ->first() ?? MiddleManApplication::where('user_id', Auth::id())->latest()->first();

        if (!$application) {
            return redirect()->route('user.traders', ['section' => 'join'])
                ->withErrors(['profile' => 'Submit an exchanger application before managing your profile.']);
        }

        $application->update($data);

        return redirect()->route('user.exchanger-profile')
            ->with('success', 'Your exchanger profile has been updated.');
    }

    public function updateAccountName(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user = Auth::user();
        $user->name = trim($data['name']);
        $user->save();

        return redirect()->route('user.exchanger-profile')
            ->with('success', 'Your account name has been updated.');
    }

    public function updateAccountPassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($data['password']);
        $user->save();

        return redirect()->route('user.exchanger-profile')
            ->with('success', 'Your password has been changed.');
    }

    public function storeExchangeBid(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:buy,sell'],
            'quantity' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0.00000001', 'max:9999999.99999999'],
        ]);

        $isVerified = MiddleManApplication::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->exists();

        if (!$isVerified) {
            return redirect()->route('user.exchanger-profile')
                ->withErrors(['type' => 'Only verified exchangers can add exchange offers.']);
        }

        MiddleManBid::create([
            'user_id' => Auth::id(),
            'type' => $data['type'],
            'min_tokens' => $data['quantity'],
            'max_tokens' => $data['quantity'],
            'min_price' => $data['price'],
            'max_price' => $data['price'],
            'status' => 'active',
        ]);

        return redirect()->route('user.exchanger-profile')
            ->with('success', 'Your ' . strtoupper($data['type']) . ' offer has been added.');
    }

    public function removeExchangeBid(MiddleManBid $bid)
    {
        $ownedBid = MiddleManBid::whereKey($bid->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $isVerified = MiddleManApplication::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->exists();

        if (!$isVerified) {
            return redirect()->route('user.exchanger-profile')
                ->withErrors(['bid' => 'Only verified exchangers can manage exchange offers.']);
        }

        $ownedBid->update(['status' => 'inactive']);

        return redirect()->route('user.exchanger-profile')
            ->with('success', 'Your exchange offer has been removed.');
    }

    public function addMiddleManBid(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:buy,sell'],
            'min_tokens' => ['required', 'integer', 'min:1'],
            'max_tokens' => ['required', 'integer', 'gte:min_tokens'],
            'min_price' => ['required', 'numeric', 'min:0.00000001'],
            'max_price' => ['required', 'numeric', 'gte:min_price'],
        ]);

        $user = Auth::user();
        $isVerified = MiddleManApplication::where('user_id', $user->id)
            ->where('status', 'approved')
            ->exists();

        if (!$isVerified) {
            return back()->withInput()->withErrors(['type' => 'Only approved exchangers can add bids.']);
        }

        MiddleManBid::create([
            'user_id' => $user->id,
            'type' => $data['type'],
            'min_tokens' => $data['min_tokens'],
            'max_tokens' => $data['max_tokens'],
            'min_price' => $data['min_price'],
            'max_price' => $data['max_price'],
            'status' => 'active',
        ]);

        return redirect()->route('user.traders', ['section' => 'join'])
            ->with('success', 'Your ' . strtoupper($data['type']) . ' bid was added successfully.');
    }

    public function applyMiddleMan(Request $request, PayGateService $payGate)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'profile_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cnic_number' => ['required', 'string', 'max:30'],
            'cnic_front_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cnic_back_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'selfie_with_cnic_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'coin' => ['required', 'string', 'in:TRX,USDT,BTC,ETH,SOL,LTC'],
            'terms' => ['accepted'],
        ]);

        $user = Auth::user();
        $coin = strtoupper($data['coin']);
        if (!$payGate->isConfigured($coin)) {
            return response()->json([
                'success' => false,
                'message' => 'Crypto payments are temporarily unavailable. Please contact support.',
            ], 503);
        }

        $fee = 5.00;
        $profileImagePath = $request->file('profile_image')->store('middle-man/profile', 'public');
        $cnicFrontImagePath = $request->file('cnic_front_image')->store('middle-man/identity', 'local');
        $cnicBackImagePath = $request->file('cnic_back_image')->store('middle-man/identity', 'local');
        $selfieWithCnicImagePath = $request->file('selfie_with_cnic_image')->store('middle-man/identity', 'local');

        [$application, $payment] = DB::transaction(function () use ($data, $user, $coin, $fee, $profileImagePath, $cnicFrontImagePath, $cnicBackImagePath, $selfieWithCnicImagePath) {
            $application = MiddleManApplication::create([
                'user_id' => $user->id,
                'full_name' => $data['full_name'],
                'phone' => $data['phone'],
                'profile_image' => $profileImagePath,
                'cnic_number' => $data['cnic_number'],
                'cnic_image' => $cnicFrontImagePath,
                'cnic_front_image' => $cnicFrontImagePath,
                'cnic_back_image' => $cnicBackImagePath,
                'selfie_with_cnic_image' => $selfieWithCnicImagePath,
                'address' => '',
                'experience' => '',
                'contact_method' => '',
                'availability' => '',
                'status' => 'awaiting_payment',
                'fee_paid' => 0,
                'submitted_at' => null,
            ]);

            $payment = CryptoPayment::create([
                'user_id' => $user->id,
                'coin' => $coin,
                'network' => CryptoPayment::supportedCoins()[$coin]['network'],
                'amount' => 0,
                'usd_amount' => $fee,
                'wallet_address' => null,
                'purpose' => 'middle_man_application',
                'purpose_id' => $application->id,
                'status' => 'pending',
            ]);

            return [$application, $payment];
        });

        return $this->createMiddleManPayment($application, $payment, $payGate);
    }

    public function retryMiddleManPayment(MiddleManApplication $application, PayGateService $payGate)
    {
        abort_unless($application->user_id === Auth::id() && $application->status === 'awaiting_payment', 404);
        abort_unless($payGate->isConfigured(), 503, 'Crypto payments are temporarily unavailable.');

        $payment = CryptoPayment::query()
            ->where('user_id', $application->user_id)
            ->where('purpose', 'middle_man_application')
            ->where('purpose_id', $application->id)
            ->latest('id')
            ->first();

        if ($payment && $payment->status === 'pending' && $payment->gateway_payment_id) {
            return $this->middleManPaymentResponse($application, $payment);
        }

        $payment = CryptoPayment::create([
            'user_id' => $application->user_id,
            'coin' => $payment?->coin ?? 'USDT',
            'network' => CryptoPayment::supportedCoins()[$payment?->coin ?? 'USDT']['network'],
            'amount' => 0,
            'usd_amount' => 5,
            'purpose' => 'middle_man_application',
            'purpose_id' => $application->id,
            'status' => 'pending',
        ]);

        return $this->createMiddleManPayment($application, $payment, $payGate);
    }

    private function createMiddleManPayment(MiddleManApplication $application, CryptoPayment $payment, PayGateService $payGate)
    {
        try {
            $payGate->createOrderPayment(
                $payment,
                route('user.crypto.ipn'),
                'Zerkun exchanger registration #' . $application->id
            );
        } catch (ConnectionException|RequestException|\RuntimeException $exception) {
            $payment->update(['status' => 'failed']);
            Log::error('PayGate.to exchanger registration invoice creation failed.', [
                'payment_id' => $payment->id,
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'application_id' => $application->id,
                'message' => $exception instanceof PayGateException
                    ? $exception->getMessage() . ' You can retry without resubmitting your application.'
                    : 'The payment provider could not create your invoice. You can retry without resubmitting your application.',
            ], 502);
        }

        return $this->middleManPaymentResponse($application, $payment);
    }

    private function middleManPaymentResponse(MiddleManApplication $application, CryptoPayment $payment)
    {
        return response()->json([
            'success' => true,
            'application_id' => $application->id,
            'message' => 'Send the exact amount shown. Your application is submitted for review after payment is confirmed.',
            'payment' => [
                'id' => $payment->id,
                'coin' => $payment->coin,
                'network' => $payment->network,
                'amount' => rtrim(rtrim(number_format((float) $payment->gateway_pay_amount, 18, '.', ''), '0'), '.'),
                'usd_amount' => '$' . number_format($payment->usd_amount, 5),
                'wallet_address' => $payment->wallet_address,
                'gateway_status' => $payment->gateway_status,
            ],
        ]);
    }

    public function sendTokens(Request $request)
    {
        $recipientAddress = $request->input('recipient_address');
        if (is_string($recipientAddress)) {
            $request->merge(['recipient_address' => strtolower(trim($recipientAddress))]);
        }

        $data = $request->validate([
            'recipient_address' => ['required', 'string', 'size:42', 'regex:/\A0x[a-f0-9]{40}\z/', 'exists:users,zrk_address'],
            'amount' => ['required', 'integer', 'min:1'],
        ]);

        $sender = Auth::user();
        $recipientAddress = $data['recipient_address'];
        $amount = (int) $data['amount'];

        if ($sender->zrk_address === $recipientAddress) {
            return back()->withInput()->withErrors(['recipient_address' => 'You cannot send ZRK to yourself.']);
        }

        DB::transaction(function () use ($sender, $recipientAddress, $amount) {
            $lockedSender = User::whereKey($sender->id)->lockForUpdate()->first();
            $recipient = User::where('zrk_address', $recipientAddress)->lockForUpdate()->firstOrFail();

            if ((int) $lockedSender->points < $amount) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'Insufficient ZRK balance. You have ' . \App\Support\ZrkFormatter::format($lockedSender->points) . ' ZRK available.',
                ]);
            }

            $lockedSender->decrement('points', $amount);
            $recipient->increment('points', $amount);

            UserTokenTransfer::create([
                'sender_id' => $lockedSender->id,
                'recipient_id' => $recipient->id,
                'amount' => $amount,
            ]);
        });

        return redirect()->route('user.token-exchange', ['mode' => 'send'])
            ->with('success', \App\Support\ZrkFormatter::format($amount) . ' ZRK sent successfully.');
    }

    public function luckyDraw()
    {
        return view('user.more.lucky-draw');
    }

    public function extra()
    {
        return view('user.more.extra');
    }
}
