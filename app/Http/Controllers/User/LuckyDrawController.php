<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CryptoPayment;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawWinner;
use App\Models\User;
use App\Models\LuckyDrawEntry;
use App\Services\TokenRewardCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LuckyDrawController extends Controller
{
    // Legacy prize profiles retained for old winner records.
    const PRIZE_BOXES = [
        ['title' => 'Silver Box', 'amount' => 200],
        ['title' => 'Bronze Box', 'amount' => 275],
        ['title' => 'Gold Box', 'amount' => 350],
        ['title' => 'Platinum Box', 'amount' => 425],
        ['title' => 'Diamond Box', 'amount' => 500],
    ];

    public function index()
    {
        $user = Auth::user();
        $month = now()->format('Y-m');
        $draw = app(\App\Services\MonthlyLuckyDrawService::class)->createDrawForMonth($month);
        $entry = LuckyDrawEntry::where('user_id', $user->id)->first();
        $tokenPrice = config('zrk.premium_token_price');
        $calculator = app(TokenRewardCalculator::class);
        $tokenReward = $tokenPrice ? $calculator->calculate($draw->entry_fee, $tokenPrice) : null;
        $prizeTokenRange = $tokenPrice && (float) $tokenPrice > 0
            ? [
                $calculator->calculate(\App\Services\MonthlyLuckyDrawService::MIN_PRIZE_USDT, $tokenPrice),
                $calculator->calculate(\App\Services\MonthlyLuckyDrawService::MAX_PRIZE_USDT, $tokenPrice),
            ]
            : null;

        $myParticipation = LuckyDrawParticipant::where('lucky_draw_id', $draw->id)
            ->where('user_id', $user->id)
            ->first();
        $participantsCount = $draw->participants()->count();
        $hasWon = LuckyDrawWinner::where('user_id', $user->id)->exists();
        $hasJoined = (bool) ($entry?->is_active ?? false);
        $entryDate = $hasJoined
            ? ($entry?->entered_at ?? $myParticipation?->created_at)
            : null;
        if ($hasJoined && $myParticipation) {
            $tokenReward = (int) $myParticipation->token_reward;
        }

        // User's unopened boxes (for this draw)
        $myBoxes = LuckyDrawWinner::where('user_id', $user->id)
            ->where('status', 'unopened')
            ->get();

        return view('user.more.lucky-draw', compact('draw', 'hasJoined', 'hasWon', 'entry', 'entryDate', 'participantsCount', 'myBoxes', 'user', 'tokenPrice', 'tokenReward', 'prizeTokenRange'));
    }

    public function join(Request $request)
    {
        $month = now()->format('Y-m');

        return DB::transaction(function () use ($month) {
            $user = User::whereKey(Auth::id())->lockForUpdate()->firstOrFail();
            $entry = LuckyDrawEntry::where('user_id', $user->id)->lockForUpdate()->first();
            if ($entry?->is_active) {
                $message = 'Your entry is active and you will remain in monthly draws until you win.';
                return response()->json(['success' => false, 'message' => $message], 400);
            }
            $draw = LuckyDraw::where('draw_month', $month)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$draw) {
                return response()->json(['success' => false, 'message' => 'No active ZRK Lucky Draw for this month.'], 400);
            }

            $tokenPrice = config('zrk.premium_token_price');
            if (!$tokenPrice || (float) $tokenPrice <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'ZRK price is not configured. Please try again later.',
                ], 422);
            }

            $fee = (float) $draw->entry_fee;
            $tokenReward = app(TokenRewardCalculator::class)->calculate($fee, $tokenPrice);
            if ($tokenReward < 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'The current ZRK price cannot provide a whole ZRK for this entry. Please try again later.',
                ], 422);
            }

            return response()->json([
                'success' => false,
                'message' => 'Please complete this entry with direct crypto payment.',
                'redirect_url' => route('user.crypto.deposit', [
                    'amount' => $fee,
                    'purpose' => 'lucky_draw',
                    'purpose_id' => $draw->id,
                ]),
            ]);
        });
    }

    public function openBox(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Lucky draw prizes are credited automatically when the draw is completed.',
        ], 410);
    }

    public function history()
    {
        $user = Auth::user();
        $draws = LuckyDraw::query()
            ->where('status', 'completed')
            ->withCount([
                'participants',
                'winners' => function ($query) {
                    $query->whereIn('status', ['confirmed', 'opened']);
                },
            ])
            ->with(['winners' => function ($query) {
                $query->whereIn('status', ['confirmed', 'opened'])
                    ->with('user')
                    ->orderByDesc('prize_amount');
            }])
            ->orderByDesc('draw_month')
            ->paginate(12);

        return view('user.more.lucky-draw-history', compact('draws', 'user'));
    }

    public function information()
    {
        return view('user.more.lucky-draw-information');
    }

    public function myHistory()
    {
        $userId = Auth::id();
        $participations = LuckyDrawParticipant::query()
            ->where('user_id', $userId)
            ->with('luckyDraw')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();
        $drawIds = $participations->getCollection()
            ->pluck('lucky_draw_id')
            ->filter()
            ->unique()
            ->values();

        $winners = LuckyDrawWinner::query()
            ->where('user_id', $userId)
            ->whereIn('lucky_draw_id', $drawIds)
            ->get()
            ->keyBy('lucky_draw_id');
        $payments = CryptoPayment::query()
            ->where('user_id', $userId)
            ->where('purpose', 'lucky_draw')
            ->whereIn('purpose_id', $drawIds)
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('purpose_id');
        $entry = LuckyDrawEntry::query()->where('user_id', $userId)->first();

        return view('user.more.lucky-draw-my-history', compact(
            'participations',
            'winners',
            'payments',
            'entry'
        ));
    }
}
