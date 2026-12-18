<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\User\BoostController;
use App\Models\User;
use App\Models\UserBoost;
use App\Models\UserAdCompletion;
use App\Models\UserPointAdjustment;
use App\Models\UserSpecialAdCompletion;
use App\Models\UserWeeklyStreakClaim;
use App\Models\ReferralHistory;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawWinner;
use App\Models\Ad;
use App\Models\UserLevelUpHistory;
use App\Models\UserPromotion;
use App\Models\UserTokenTransfer;
use App\Models\MiddleManApplication;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawEntry;
use App\Models\StreakCheckin;
use App\Models\PlatformNotification;
use App\Models\SpecialAd;
use App\Models\TaskHistory;
use App\Models\CollaborationProject;
use App\Models\ProMembership;
use App\Models\CryptoPayment;
use App\Services\TokenRewardCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMinedTokens = (int) User::sum('total_mined_tokens');
        $totalUsers = User::count();
        $totalReferralEarningTokens = (float) User::sum('referral_earnings');
        $totalReferrals = User::whereNotNull('referred_by')->count();
        $totalLuckyDrawBoughtCount = LuckyDrawEntry::whereNotNull('entry_payment_id')->count();
        $totalLuckyDrawBoughtTokens = (int) LuckyDrawEntry::whereNotNull('entry_payment_id')->sum('token_reward');
        $totalLuckyDrawWonTokens = (int) LuckyDrawWinner::sum('token_reward');
        $totalLuckyDrawRevenue = (float) CryptoPayment::where('purpose', 'lucky_draw')
            ->where('status', 'paid')
            ->sum('usd_amount');
        $totalExchangeTokens = (int) UserTokenTransfer::sum('amount');
        $totalWeeklyStreakTokens = (int) StreakCheckin::sum('reward_points');
        $totalTaskTokens = (int) UserAdCompletion::sum('reward_points')
            + (int) UserSpecialAdCompletion::sum('reward_points');
        $totalAddedTokens = (int) UserPointAdjustment::where('action', 'add')->sum('amount');
        $totalSubtractedTokens = (int) UserPointAdjustment::where('action', 'subtract')->sum('amount');

        $totalProMemberships = ProMembership::count();
        $totalProMembershipTokens = (int) ProMembership::sum('token_reward');
        $totalProMembershipRevenue = (float) ProMembership::sum('price_paid');
        $totalSpeedBoosters = UserBoost::where('boost_type', 'booster')->count();
        $totalSpeedBoosterTokens = (int) UserBoost::where('boost_type', 'booster')->sum('token_reward');
        $totalSpeedBoosterRevenue = (float) UserBoost::where('boost_type', 'booster')->sum('purchased_price');
        $totalTimeBoosters = UserBoost::where('boost_type', 'auto_mining')->count();
        $totalTimeBoosterTokens = (int) UserBoost::where('boost_type', 'auto_mining')->sum('token_reward');
        $totalTimeBoosterRevenue = (float) UserBoost::where('boost_type', 'auto_mining')->sum('purchased_price');
        $totalCompletedPromotions = UserPromotion::whereNotNull('completed_at')->count();
        $totalCompletedPromotionRevenue = (float) UserPromotion::whereNotNull('completed_at')->sum('price_paid');

        $reviewedPaidCollaborations = CollaborationProject::whereNotNull('paid_at')
            ->whereIn('status', ['approved', 'rejected']);
        $totalCollaborationHistory = (clone $reviewedPaidCollaborations)->count();
        $totalCollaborationRevenue = (float) (clone $reviewedPaidCollaborations)->sum('submission_fee');

        $approvedPaidExchangers = MiddleManApplication::where('status', 'approved')
            ->where('fee_paid', '>', 0);
        $totalExchangers = (clone $approvedPaidExchangers)->distinct('user_id')->count('user_id');
        $totalExchangerRevenue = (float) (clone $approvedPaidExchangers)->sum('fee_paid');

        $totalTokenSources = $totalMinedTokens
            + $totalReferralEarningTokens
            + $totalLuckyDrawBoughtTokens
            + $totalProMembershipTokens
            + $totalSpeedBoosterTokens
            + $totalTimeBoosterTokens
            + $totalWeeklyStreakTokens
            + $totalTaskTokens
            + $totalAddedTokens
            - $totalSubtractedTokens;
        $totalPremiumRevenue = $totalProMembershipRevenue
            + $totalSpeedBoosterRevenue
            + $totalTimeBoosterRevenue;
        $totalFeeRevenue = $totalCompletedPromotionRevenue
            + $totalCollaborationRevenue
            + $totalExchangerRevenue;
        $totalEarningRevenue = $totalLuckyDrawRevenue
            + $totalPremiumRevenue
            + $totalFeeRevenue;

        return view('admin.dashboard', compact(
            'totalMinedTokens',
            'totalUsers',
            'totalReferralEarningTokens',
            'totalReferrals',
            'totalLuckyDrawBoughtCount',
            'totalLuckyDrawBoughtTokens',
            'totalLuckyDrawWonTokens',
            'totalLuckyDrawRevenue',
            'totalExchangeTokens',
            'totalWeeklyStreakTokens',
            'totalTaskTokens',
            'totalAddedTokens',
            'totalSubtractedTokens',
            'totalTokenSources',
            'totalProMemberships',
            'totalProMembershipTokens',
            'totalProMembershipRevenue',
            'totalSpeedBoosters',
            'totalSpeedBoosterTokens',
            'totalSpeedBoosterRevenue',
            'totalTimeBoosters',
            'totalTimeBoosterTokens',
            'totalTimeBoosterRevenue',
            'totalCompletedPromotions',
            'totalCompletedPromotionRevenue',
            'totalCollaborationHistory',
            'totalCollaborationRevenue',
            'totalExchangers',
            'totalExchangerRevenue',
            'totalPremiumRevenue',
            'totalFeeRevenue',
            'totalEarningRevenue'
        ));
    }

    public function speedBoosterHistory(Request $request)
    {
        $query = UserBoost::where('boost_type', 'booster')->with('user');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $speedBoosters = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $totalSpeedBoosters = UserBoost::where('boost_type', 'booster')->count();
        $totalSpeedBoosterRevenue = UserBoost::where('boost_type', 'booster')->sum('purchased_price');
        $totalSpeedBoosterTokens = (int) UserBoost::where('boost_type', 'booster')->sum('token_reward');

        return view('admin.speed-boosters-history', compact(
            'speedBoosters',
            'totalSpeedBoosters',
            'totalSpeedBoosterRevenue',
            'totalSpeedBoosterTokens'
        ));
    }

    public function timeBoosterHistory(Request $request)
    {
        $query = UserBoost::where('boost_type', 'auto_mining')->with('user');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('plan')) {
            $query->where('name', $request->input('plan'));
        }

        $timeBoosters = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $totalTimeBoosters = UserBoost::where('boost_type', 'auto_mining')->count();
        $totalRevenue = UserBoost::where('boost_type', 'auto_mining')->sum('purchased_price');
        $totalTimeBoosterTokens = (int) UserBoost::where('boost_type', 'auto_mining')->sum('token_reward');
        $plans = UserBoost::where('boost_type', 'auto_mining')->select('name')->distinct()->orderBy('name')->pluck('name');

        return view('admin.time-booster-history', compact(
            'timeBoosters',
            'totalTimeBoosters',
            'totalRevenue',
            'totalTimeBoosterTokens',
            'plans'
        ));
    }

    public function proMemberships(Request $request)
    {
        $query = ProMembership::with('user');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->input('status') === 'active') {
            $query->active();
        } elseif ($request->input('status') === 'expired') {
            $query->whereNotNull('expires_at')->where('expires_at', '<=', now());
        }

        $memberships = $query->latest('created_at')->paginate(20)->withQueryString();
        $totalMemberships = ProMembership::count();
        $totalRevenue = ProMembership::sum('price_paid');
        $totalMembershipTokens = (int) ProMembership::sum('token_reward');
        $plans = ProMembership::plans();

        return view('admin.pro-memberships', compact(
            'memberships',
            'totalMemberships',
            'totalRevenue',
            'totalMembershipTokens',
            'plans'
        ));
    }

    public function exchangeHistory(Request $request)
    {
        $query = UserTokenTransfer::with(['sender', 'recipient']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($transferQuery) use ($search) {
                $transferQuery->whereHas('sender', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('zrk_address', 'like', "%{$search}%");
                })->orWhereHas('recipient', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('zrk_address', 'like', "%{$search}%");
                });
            });
        }

        $transfers = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $transferUserIds = $transfers->getCollection()
            ->flatMap(fn ($transfer) => [$transfer->sender_id, $transfer->recipient_id])
            ->unique()
            ->values();
        $approvedExchangerUserIds = MiddleManApplication::where('status', 'approved')
            ->whereIn('user_id', $transferUserIds)
            ->pluck('user_id')
            ->flip();
        $totalTransfers = UserTokenTransfer::count();
        $totalTokens = UserTokenTransfer::sum('amount');
        $uniqueSenders = UserTokenTransfer::distinct('sender_id')->count('sender_id');
        $uniqueRecipients = UserTokenTransfer::distinct('recipient_id')->count('recipient_id');

        return view('admin.exchange-history', compact(
            'transfers',
            'totalTransfers',
            'totalTokens',
            'uniqueSenders',
            'uniqueRecipients',
            'approvedExchangerUserIds'
        ));
    }

    public function exchangers(Request $request)
    {
        $query = MiddleManApplication::where('fee_paid', '>', 0)
            ->where('status', 'approved')
            ->with('user');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($applicationQuery) use ($search) {
                $applicationQuery->where('full_name', 'like', "%{$search}%")
                    ->orWhere('cnic_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $exchangers = $query->orderByDesc('submitted_at')->paginate(20)->withQueryString();
        $approvedApplications = MiddleManApplication::where('fee_paid', '>', 0)->where('status', 'approved');
        $totalExchangers = (clone $approvedApplications)->distinct('user_id')->count('user_id');
        $totalApprovedApplications = (clone $approvedApplications)->count();
        $totalFees = (clone $approvedApplications)->sum('fee_paid');

        return view('admin.exchangers', compact(
            'exchangers',
            'totalExchangers',
            'totalApprovedApplications',
            'totalFees'
        ));
    }

    public function exchangerRequests(Request $request)
    {
        $query = MiddleManApplication::with(['user', 'payment'])
            ->where('fee_paid', '>', 0)
            ->where('status', 'pending_admin_review');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($applicationQuery) use ($search) {
                $applicationQuery->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('cnic_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('payment', function ($paymentQuery) use ($search) {
                        $paymentQuery->where('tx_hash', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->orderByDesc('submitted_at')->paginate(15)->withQueryString();
        $pendingRequestCount = MiddleManApplication::where('fee_paid', '>', 0)
            ->where('status', 'pending_admin_review')
            ->count();
        $totalRevenue = (float) MiddleManApplication::where('fee_paid', '>', 0)->sum('fee_paid');

        return view('admin.exchanger-requests', compact('requests', 'pendingRequestCount', 'totalRevenue'));
    }

    public function exchangerDocument(MiddleManApplication $application, string $document)
    {
        $field = match ($document) {
            'cnic-front' => $application->cnic_front_image ? 'cnic_front_image' : 'cnic_image',
            'cnic-back' => 'cnic_back_image',
            'selfie-with-cnic' => 'selfie_with_cnic_image',
            default => abort(404),
        };
        $path = $application->{$field};

        abort_unless(is_string($path) && $path !== '' && !str_contains($path, '..') && !str_starts_with($path, '/'), 404);

        $privateDisk = Storage::disk('local');
        if (str_starts_with($path, 'middle-man/identity/') && $privateDisk->exists($path)) {
            return $privateDisk->response($path, basename($path), [
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ], 'inline');
        }

        // Existing applications stored CNIC files on the public disk; keep them reviewable.
        abort_unless(str_starts_with($path, 'middle-man/cnic/') && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path, basename($path), [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ], 'inline');
    }

    public function updateExchangerRequest(Request $request, MiddleManApplication $application)
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        abort_unless(
            $application->fee_paid > 0 && $application->status === 'pending_admin_review',
            404
        );

        $application->update(['status' => $data['status']]);

        $message = $data['status'] === 'approved'
            ? 'Exchanger request approved.'
            : 'Exchanger request rejected.';

        return redirect()->route('admin.exchanger-requests')->with('success', $message);
    }

    public function luckyDrawInvestmentHistory(Request $request)
    {
        $query = LuckyDrawParticipant::with(['user', 'luckyDraw', 'luckyDraw.winners']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->input('status') === 'win') {
            $query->whereHas('luckyDraw.winners', fn ($winnerQuery) => $winnerQuery->whereColumn('lucky_draw_winners.user_id', 'lucky_draw_participants.user_id'));
        } elseif ($request->input('status') === 'active') {
            $query->whereDoesntHave('luckyDraw.winners', fn ($winnerQuery) => $winnerQuery->whereColumn('lucky_draw_winners.user_id', 'lucky_draw_participants.user_id'));
        }

        $investments = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $totalParticipants = LuckyDrawEntry::count();
        $totalInvested = (float) LuckyDrawEntry::query()
            ->leftJoin('crypto_payments', 'crypto_payments.id', '=', 'lucky_draw_entries.entry_payment_id')
            ->whereNotNull('entry_payment_id')
            ->sum('crypto_payments.usd_amount');
        $totalTokensPurchased = (int) LuckyDrawEntry::sum('token_reward');
        $totalWinners = LuckyDrawWinner::distinct('user_id')->count('user_id');
        $totalActiveParticipants = LuckyDrawEntry::where('is_active', true)
            ->whereNotIn('user_id', LuckyDrawWinner::select('user_id'))
            ->count();

        return view('admin.lucky-draw-investment-history', compact(
            'investments',
            'totalInvested',
            'totalParticipants',
            'totalTokensPurchased',
            'totalActiveParticipants',
            'totalWinners'
        ));
    }

    public function levelUpHistory(Request $request)
    {
        $query = UserLevelUpHistory::with('user')
            ->where('claim_type', 'monthly_streak');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('claimed_at', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('claimed_at', '<=', $request->input('to'));
        }

        $histories = $query->orderByDesc('claimed_at')->orderByDesc('id')->paginate(25)->withQueryString();

        $monthlyStreakRecords = UserLevelUpHistory::where('claim_type', 'monthly_streak');
        $totalMonthlyStreaks = (clone $monthlyStreakRecords)->count();
        $totalMonthlyStreakUsers = UserLevelUpHistory::where('claim_type', 'monthly_streak')
            ->distinct('user_id')
            ->count('user_id');

        return view('admin.monthly-streak-history', compact(
            'histories',
            'totalMonthlyStreaks',
            'totalMonthlyStreakUsers'
        ));
    }

    public function weeklyStreakHistory(Request $request)
    {
        $query = UserWeeklyStreakClaim::with('user');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('claimed_at', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('claimed_at', '<=', $request->input('to'));
        }

        $claims = $query->orderByDesc('claimed_at')->orderByDesc('id')->paginate(25)->withQueryString();
        $totalWeeklyClaims = UserWeeklyStreakClaim::count();
        $totalWeeklyClaimHours = UserWeeklyStreakClaim::sum('bonus_hours');

        return view('admin.weekly-streak-history', compact(
            'claims',
            'totalWeeklyClaims',
            'totalWeeklyClaimHours'
        ));
    }

    public function taskTokenHistory(Request $request)
    {
        $regularRewards = DB::table('user_ad_completions as completions')
            ->join('users', 'users.id', '=', 'completions.user_id')
            ->join('ads', 'ads.id', '=', 'completions.ad_id')
            ->select([
                'users.name as user_name',
                'users.email as user_email',
                'ads.title as item_title',
                'completions.reward_points as amount',
                'completions.completed_at as completed_at',
            ])
            ->selectRaw("'Ad task' as task_type");
        $specialRewards = DB::table('user_special_ad_completions as completions')
            ->join('users', 'users.id', '=', 'completions.user_id')
            ->join('special_ads', 'special_ads.id', '=', 'completions.special_ad_id')
            ->select([
                'users.name as user_name',
                'users.email as user_email',
                'special_ads.title as item_title',
                'completions.reward_points as amount',
                'completions.completed_at as completed_at',
            ])
            ->selectRaw("'Special task' as task_type");

        $query = DB::query()->fromSub($regularRewards->unionAll($specialRewards), 'task_rewards');
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($builder) use ($search) {
                $builder->where('user_name', 'like', "%{$search}%")
                    ->orWhere('user_email', 'like', "%{$search}%")
                    ->orWhere('item_title', 'like', "%{$search}%");
            });
        }

        $records = $query->orderByDesc('completed_at')->paginate(20)->withQueryString();
        $totalAmount = UserAdCompletion::sum('reward_points')
            + UserSpecialAdCompletion::sum('reward_points');

        return view('admin.token-history', [
            'records' => $records,
            'historyType' => 'tasks',
            'historyTitle' => 'Task ZRK History',
            'totalAmount' => $totalAmount,
        ]);
    }

    public function addedTokenHistory(Request $request)
    {
        return $this->pointAdjustmentHistory($request, 'add');
    }

    public function subtractedTokenHistory(Request $request)
    {
        return $this->pointAdjustmentHistory($request, 'subtract');
    }

    private function pointAdjustmentHistory(Request $request, string $action)
    {
        $query = UserPointAdjustment::with(['user', 'admin'])->where('action', $action);
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $records = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $totalAmount = UserPointAdjustment::where('action', $action)->sum('amount');

        return view('admin.token-history', [
            'records' => $records,
            'historyType' => $action,
            'historyTitle' => $action === 'add' ? 'Added ZRK History' : 'Subtracted ZRK History',
            'totalAmount' => $totalAmount,
        ]);
    }

    // -----------------------------
    // Lucky Draw Admin
    // -----------------------------

    public function luckyDraws()
    {
        app(\App\Services\MonthlyLuckyDrawService::class)->createDrawForMonth(now()->format('Y-m'));
        $draws = LuckyDraw::withCount(['participants', 'winners'])
            ->orderByDesc('created_at')
            ->paginate(10);

        // Current active draw details
        $currentDraw = LuckyDraw::where('status', 'active')->latest()->first();

        return view('admin.lucky-draws', compact('draws', 'currentDraw'));
    }

    public function luckyDrawWinnersHistory(Request $request)
    {
        $query = LuckyDrawWinner::with(['user', 'luckyDraw']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhereHas('luckyDraw', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $draws = LuckyDraw::query()
            ->whereHas('winners', function ($winnerQuery) use ($request) {
                if ($request->filled('search')) {
                    $search = $request->input('search');
                    $winnerQuery->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })->orWhereHas('luckyDraw', fn ($drawQuery) => $drawQuery->where('title', 'like', "%{$search}%"));
                }
                if ($request->filled('status')) {
                    $winnerQuery->where('status', $request->input('status'));
                }
            })
            ->with(['winners' => function ($winnerQuery) use ($request) {
                $winnerQuery->with('user')->orderByDesc('created_at');
                if ($request->filled('status')) {
                    $winnerQuery->where('status', $request->input('status'));
                }
                if ($request->filled('search')) {
                    $search = $request->input('search');
                    $winnerQuery->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
                }
            }])
            ->orderByDesc('draw_month')
            ->paginate(10)
            ->withQueryString();

        $totalWinners = LuckyDrawWinner::count();
        $totalWinningTokens = LuckyDrawWinner::sum('token_reward');

        return view('admin.lucky-draw-winners-history', compact('draws', 'totalWinners', 'totalWinningTokens'));
    }

    public function luckyDrawDetail($id)
    {
        $draw = LuckyDraw::with('participants.user')->with('winners.user')->findOrFail($id);

        $participants = $draw->participants()->with('user')->orderByDesc('created_at')->get();
        $winners = $draw->winners()->with('user')->get();

        return view('admin.lucky-draw-detail', compact('draw', 'participants', 'winners'));
    }

    public function luckyDrawParticipants(LuckyDraw $draw)
    {
        $participants = $draw->participants()
            ->with('user')
            ->orderByDesc('created_at')
            ->paginate(30)
            ->withQueryString();

        return view('admin.lucky-draw-participants', compact('draw', 'participants'));
    }

    public function luckyDrawWinners(LuckyDraw $draw)
    {
        $winners = $draw->winners()
            ->with('user')
            ->orderByDesc('created_at')
            ->paginate(30)
            ->withQueryString();

        return view('admin.lucky-draw-winners', compact('draw', 'winners'));
    }

    public function runLuckyDrawNow(LuckyDraw $draw)
    {
        try {
            $winners = app(\App\Services\MonthlyLuckyDrawService::class)->settleDraw($draw);
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', $draw->fresh()->status === 'completed'
            ? "Draw completed and {$winners} winner(s) selected and paid."
            : 'Lucky draw could not be completed.');
    }

    public function paidPromotions(Request $request)
    {
        $query = UserPromotion::with('user');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($searchQuery) use ($search) {
                $searchQuery->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('website_link', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $promotions = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        $totalRequests = UserPromotion::count();
        $totalRevenue = UserPromotion::sum('price_paid');
        $pendingReview = UserPromotion::whereIn('status', ['pending_admin_review', 'active'])->count();

        return view('admin.paid-promotions', compact(
            'promotions',
            'totalRequests',
            'totalRevenue',
            'pendingReview'
        ));
    }

    public function paidPromotionDetails(UserPromotion $promotion)
    {
        $promotion->load('user');
        $payments = CryptoPayment::where('user_id', $promotion->user_id)
            ->where('purpose', 'promotion')
            ->where('purpose_id', $promotion->id)
            ->latest()
            ->get();

        return view('admin.paid-promotion-details', compact('promotion', 'payments'));
    }

    public function completePaidPromotion(UserPromotion $promotion)
    {
        abort_unless(in_array($promotion->status, ['pending_admin_review', 'active'], true), 404);

        $promotion->update([
            'status' => 'expired',
            'completed_at' => now(),
        ]);

        return redirect()->route('admin.paid-promotion-requests')
            ->with('success', 'Promotion marked as complete.');
    }

    public function paidPromotionHistory(Request $request)
    {
        $query = UserPromotion::with('user')
            ->whereNotNull('completed_at');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($searchQuery) use ($search) {
                $searchQuery->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('website_link', 'like', "%{$search}%");
            });
        }

        $promotions = $query->orderByDesc('completed_at')->paginate(20)->withQueryString();
        $totalCompletedTasks = UserPromotion::whereNotNull('completed_at')->count();
        $totalCompletedRevenue = UserPromotion::whereNotNull('completed_at')->sum('price_paid');

        return view('admin.paid-promotion-history', compact(
            'promotions',
            'totalCompletedTasks',
            'totalCompletedRevenue'
        ));
    }

public function runDraw(Request $request)
    {
        $request->validate([
            'draw_id' => 'required|integer',
            'selected_ids' => 'required|array|min:1',
            'selected_ids.*' => 'integer',
            'num_winners' => 'required|integer|min:1',
        ]);

        $result = DB::transaction(function () use ($request) {
            $draw = LuckyDraw::findOrFail($request->draw_id);
            if ($draw->status !== 'active') {
                return ['error' => 'This draw has already been completed.'];
            }
            $selectedParticipants = LuckyDrawParticipant::where('lucky_draw_id', $draw->id)
                ->whereIn('id', $request->selected_ids)
                ->get();

            if ($selectedParticipants->isEmpty()) {
                return ['error' => 'No selected participants found.'];
            }

            $tokenPrice = config('zrk.premium_token_price');
            if (!$tokenPrice || (float) $tokenPrice <= 0) {
                return ['error' => 'The fixed ZRK price is unavailable for assigning prizes.'];
            }

            $numWinners = min((int) $request->num_winners, $selectedParticipants->count());
            $shuffled = $selectedParticipants->shuffle()->take($numWinners);
            $prizePool = [200, 275, 350, 425, 500];
            $titles = ['Silver Box', 'Bronze Box', 'Gold Box', 'Platinum Box', 'Diamond Box'];
            $tokenCalculator = app(TokenRewardCalculator::class);
            $availablePrizes = [];
            foreach ($prizePool as $idx => $prizeValue) {
                $tokenReward = $tokenCalculator->calculate($prizeValue, $tokenPrice);
                if ($tokenReward > 0) {
                    $availablePrizes[$idx] = $tokenReward;
                }
            }
            if (!$availablePrizes) {
                return ['error' => 'Current ZRK price cannot calculate a whole-ZRK prize.'];
            }

            foreach ($shuffled as $participant) {
                LuckyDrawParticipant::whereKey($participant->id)->update(['status' => 'selected']);

                $idx = array_rand($availablePrizes);
                $tokenReward = $availablePrizes[$idx];

                LuckyDrawWinner::create([
                    'lucky_draw_id' => $draw->id,
                    'user_id' => $participant->user_id,
                    'box_title' => $titles[$idx],
                    'prize_amount' => $prizePool[$idx],
                    'token_reward' => $tokenReward,
                    'status' => 'unopened',
                ]);
                PlatformNotification::create([
                    'user_id' => $participant->user_id,
                    'title' => 'Congratulations! You won the ZRK Lucky Draw!',
                    'message' => 'You were selected as a winner in ' . $draw->title . '. Your ' . $titles[$idx] . ' contains ' . \App\Support\ZrkFormatter::format($tokenReward) . ' ZRK (worth $' . number_format($prizePool[$idx], 5) . ' at the fixed ZRK price). Visit the ZRK Lucky Draw to claim your ZRK.',
                ]);
            }

            return ['created_winners' => $shuffled->count()];
        });

        if (isset($result['error'])) {
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $result['error']], 400)
                : back()->with('error', $result['error']);
        }

        $createdWinners = $result['created_winners'];

        $msg = "Draw completed! {$createdWinners} winners auto-selected with boxes assigned.";
        
        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => $msg])
            : back()->with('success', $msg);
    }

    public function confirmWinners(Request $request)
    {
        $request->validate([
            'winner_ids' => 'required|array|min:1',
            'winner_ids.*' => 'integer',
        ]);

        // Confirm status of winners (already created in runDraw). This confirms and finalizes the draw.
        $winners = LuckyDrawWinner::whereIn('id', $request->winner_ids)->get();
        foreach ($winners as $w) {
            $w->status = 'confirmed';
            $w->save();
        }

        return back()->with('success', count($winners) . ' winners confirmed. Boxes are now available for users to open.');
    }

    public function participants(Request $request)
    {
        $draws = LuckyDraw::withCount('participants')->orderByDesc('created_at')->get();

        return view('admin.lucky-participants', compact('draws'));
    }

    // -----------------------------
    // Ads Admin
    // -----------------------------

    public function ads()
    {
        Ad::expirePastDue();
        $ads = Ad::orderByDesc('created_at')->get();

        $totalAds = Ad::count();
        $activeAds = Ad::where('status', 'active')->count();
        $totalRewardBudget = Ad::sum('reward_points');

        return view('admin.ads', compact('ads', 'totalAds', 'activeAds', 'totalRewardBudget'));
    }

    public function taskHistory(Request $request)
    {
        $taskHistory = TaskHistory::latest('changed_at')->paginate(25, ['*'], 'tasks_page');
        $promotions = UserPromotion::with('user')->latest()->paginate(25, ['*'], 'promotions_page');

        return view('admin.task-history', compact('taskHistory', 'promotions'));
    }

    public function updateAdStatus(Request $request, Ad $ad)
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,inactive'],
        ]);

        $updates = ['status' => $data['status']];
        if ($data['status'] === 'active') {
            $updates['expires_at'] = now()->addDays((int) $ad->duration_days);
        }

        $ad->update($updates);

        return back()->with('success', 'Task status updated.');
    }

    public function specialAds()
    {
        $specialAds = SpecialAd::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.special-ads', compact('specialAds'));
    }

    public function storeSpecialAd(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'link' => ['nullable', 'url', 'max:500'],
            'reward_points' => ['required', 'integer', 'min:1'],
            'completion_mode' => ['required', 'in:click,time'],
            'view_duration_seconds' => ['required_if:completion_mode,time', 'nullable', 'integer', 'min:1', 'max:3600'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        SpecialAd::create($data);

        return back()->with('success', 'Special ad task added successfully.');
    }

    public function collabRequests(Request $request)
    {
        $query = CollaborationProject::with('user')
            ->where('status', 'pending')
            ->whereNotNull('paid_at');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($projectQuery) use ($search) {
                $projectQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('platform', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->latest()->paginate(20)->withQueryString();
        $totalRequests = CollaborationProject::whereNotNull('paid_at')
            ->where('status', 'pending')
            ->count();
        $totalRevenue = CollaborationProject::whereNotNull('paid_at')
            ->where('status', 'pending')
            ->sum('submission_fee');

        return view('admin.collab-requests', compact('requests', 'totalRequests', 'totalRevenue'));
    }

    public function collabRequestDetails(CollaborationProject $project)
    {
        abort_unless($project->status === 'pending' && $project->paid_at, 404);

        $project->load('user');
        $payment = CryptoPayment::query()
            ->where('user_id', $project->user_id)
            ->where('purpose', 'collaboration_request')
            ->where('purpose_id', $project->id)
            ->where('status', 'paid')
            ->latest('id')
            ->first();

        return view('admin.collab-request-details', compact('project', 'payment'));
    }

    public function updateCollabRequest(Request $request, CollaborationProject $project)
    {
        if ($project->status !== 'pending' || !$project->paid_at) {
            return back()->withErrors(['status' => 'Only paid pending collaboration requests can be reviewed.']);
        }

        $data = $request->validate(['status' => ['required', 'in:approved,rejected']]);
        $project->update(['status' => $data['status']]);

        return redirect()->route('admin.collab-history')
            ->with('success', 'Collaboration request ' . $data['status'] . ' and moved to history.');
    }

    public function collabHistory(Request $request)
    {
        $reviewedRequests = CollaborationProject::whereNotNull('paid_at')
            ->whereIn('status', ['approved', 'rejected']);
        $query = CollaborationProject::with('user')
            ->whereNotNull('paid_at')
            ->whereIn('status', ['approved', 'rejected']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($projectQuery) use ($search) {
                $projectQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('platform', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if (in_array($status, ['approved', 'rejected'], true)) {
                $query->where('status', $status);
            }
        }

        $history = $query->latest()->paginate(20)->withQueryString();
        $totalProjects = (clone $reviewedRequests)->count();
        $totalRevenue = (clone $reviewedRequests)->sum('submission_fee');
        $approvedProjects = (clone $reviewedRequests)->where('status', 'approved')->count();
        $rejectedProjects = (clone $reviewedRequests)->where('status', 'rejected')->count();

        return view('admin.collab-history', compact(
            'history',
            'totalProjects',
            'totalRevenue',
            'approvedProjects',
            'rejectedProjects'
        ));
    }

    public function addCollab()
    {
        return view('admin.add-collab');
    }

    public function storeCollab(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'platform' => ['nullable', 'string', 'max:100'],
            'link' => ['nullable', 'url', 'max:500'],
            'description' => ['required', 'string', 'max:1500'],
        ]);

        CollaborationProject::create([
            'title' => $data['title'],
            'platform' => $data['platform'] ?? null,
            'link' => $data['link'] ?? null,
            'description' => $data['description'],
            'status' => 'approved',
        ]);

        return redirect()->route('admin.add-collab')->with('success', 'Collabed project added successfully.');
    }

    public function addedCollabHistory(Request $request)
    {
        $query = CollaborationProject::whereNull('user_id')->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($projectQuery) use ($search) {
                $projectQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('platform', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $projects = $query->paginate(20)->withQueryString();

        return view('admin.added-collab-history', compact('projects'));
    }

    public function storeAd(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'link'           => 'required|url|max:500',
            'reward_points'  => 'required|integer|min:1',
            'description'    => 'nullable|string|max:1000',
            'completion_mode' => 'required|in:click,time',
            'view_duration_seconds' => 'required_if:completion_mode,time|nullable|integer|min:5|max:3600',
            'duration_days'  => 'required|integer|in:1,7,30',
            'status'         => 'required|in:active,inactive',
        ]);

        Ad::create([
            'title'         => $data['title'],
            'link'          => $data['link'],
            'reward_points' => $data['reward_points'],
            'description'   => $data['description'] ?? null,
            'completion_mode' => $data['completion_mode'],
            'view_duration_seconds' => $data['completion_mode'] === 'time'
                ? (int) $data['view_duration_seconds']
                : 15,
            'duration_days' => (int) $data['duration_days'],
            'expires_at' => $data['status'] === 'active' ? now()->addDays((int) $data['duration_days']) : null,
            'status'        => $data['status'],
        ]);

        return back()->with('success', 'Ad added successfully!');
    }

}
