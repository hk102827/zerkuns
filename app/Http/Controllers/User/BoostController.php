<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProMembership;
use App\Models\User;
use App\Models\UserBoost;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class BoostController extends Controller
{
    private const BASE_MINING_POINTS_PER_SECOND = 30 / 86400;

    // Speed boosters apply their displayed multiplier for one month.
    const BOOSTERS = [
        1 => ['name' => 'Essential', 'desc' => '4x mining rate for one month + 1 month auto-mining', 'multiplier' => 4, 'months' => 1, 'usdt_price' => 15.00],
        2 => ['name' => 'Bronze', 'desc' => '6x mining rate for one month + 1 month auto-mining', 'multiplier' => 6, 'months' => 1, 'usdt_price' => 20.00],
        3 => ['name' => 'Silver', 'desc' => '8x mining rate for one month + 1 month auto-mining', 'multiplier' => 8, 'months' => 1, 'usdt_price' => 25.00],
        4 => ['name' => 'Gold', 'desc' => '10x mining rate for one month + 1 month auto-mining', 'multiplier' => 10, 'months' => 1, 'usdt_price' => 30.00],
        5 => ['name' => 'Platinum', 'desc' => '12x mining rate for one month + 1 month auto-mining', 'multiplier' => 12, 'months' => 1, 'usdt_price' => 40.00],
        6 => ['name' => 'Diamond', 'desc' => '14x mining rate for one month + 1 month auto-mining', 'multiplier' => 14, 'months' => 1, 'usdt_price' => 50.00],
        7 => ['name' => 'Elite', 'desc' => '16x mining rate for one month + 1 month auto-mining', 'multiplier' => 16, 'months' => 1, 'usdt_price' => 60.00],
        8 => ['name' => 'Master', 'desc' => '18x mining rate for one month + 1 month auto-mining', 'multiplier' => 18, 'months' => 1, 'usdt_price' => 75.00],
        9 => ['name' => 'Titan', 'desc' => '20x mining rate for one month + 1 month auto-mining', 'multiplier' => 20, 'months' => 1, 'usdt_price' => 90.00],
        10 => ['name' => 'Legend', 'desc' => '22x mining rate for one month + 1 month auto-mining', 'multiplier' => 22, 'months' => 1, 'usdt_price' => 110.00],
        11 => ['name' => 'Cosmic', 'desc' => '24x mining rate for one month + 1 month auto-mining', 'multiplier' => 24, 'months' => 1, 'usdt_price' => 130.00],
        12 => ['name' => 'Infinity', 'desc' => '26x mining rate for one month + 1 month auto-mining', 'multiplier' => 26, 'months' => 1, 'usdt_price' => 150.00],
    ];

    const TIME_BOOSTERS = [
        1 => ['name' => 'Essential', 'desc' => '1 month auto-mining + 2x mining rate for one month', 'months' => 1, 'multiplier' => 2, 'usdt_price' => 10.00, 'type' => 'auto_mining'],
        2 => ['name' => 'Bronze', 'desc' => '2 months auto-mining + 2x mining rate for two months', 'months' => 2, 'multiplier' => 2, 'usdt_price' => 15.00, 'type' => 'auto_mining'],
        3 => ['name' => 'Silver', 'desc' => '3 months auto-mining + 2x mining rate for three months', 'months' => 3, 'multiplier' => 2, 'usdt_price' => 20.00, 'type' => 'auto_mining'],
        4 => ['name' => 'Gold', 'desc' => '4 months auto-mining + 2x mining rate for four months', 'months' => 4, 'multiplier' => 2, 'usdt_price' => 25.00, 'type' => 'auto_mining'],
        5 => ['name' => 'Platinum', 'desc' => '5 months auto-mining + 2x mining rate for five months', 'months' => 5, 'multiplier' => 2, 'usdt_price' => 30.00, 'type' => 'auto_mining'],
        6 => ['name' => 'Diamond', 'desc' => '6 months auto-mining + 2x mining rate for six months', 'months' => 6, 'multiplier' => 2, 'usdt_price' => 35.00, 'type' => 'auto_mining'],
        7 => ['name' => 'Elite', 'desc' => '7 months auto-mining + 2x mining rate for seven months', 'months' => 7, 'multiplier' => 2, 'usdt_price' => 40.00, 'type' => 'auto_mining'],
        8 => ['name' => 'Master', 'desc' => '8 months auto-mining + 2x mining rate for eight months', 'months' => 8, 'multiplier' => 2, 'usdt_price' => 50.00, 'type' => 'auto_mining'],
        9 => ['name' => 'Titan', 'desc' => '9 months auto-mining + 2x mining rate for nine months', 'months' => 9, 'multiplier' => 2, 'usdt_price' => 60.00, 'type' => 'auto_mining'],
        10 => ['name' => 'Legend', 'desc' => '10 months auto-mining + 2x mining rate for ten months', 'months' => 10, 'multiplier' => 2, 'usdt_price' => 70.00, 'type' => 'auto_mining'],
        11 => ['name' => 'Cosmic', 'desc' => '11 months auto-mining + 2x mining rate for eleven months', 'months' => 11, 'multiplier' => 2, 'usdt_price' => 85.00, 'type' => 'auto_mining'],
        12 => ['name' => 'Infinity', 'desc' => '12 months auto-mining + 2x mining rate for twelve months', 'months' => 12, 'multiplier' => 2, 'usdt_price' => 100.00, 'type' => 'auto_mining'],
    ];

    public function index()
    {
        return $this->boosterPage('all');
    }

    public function speedBoosters()
    {
        return $this->boosterPage('click');
    }

    public function speedBoosterHistory()
    {
        $boostHistory = UserBoost::query()
            ->where('user_id', Auth::id())
            ->where('boost_type', 'booster')
            ->latest('created_at')
            ->latest('id')
            ->paginate(15);

        return view('user.speed-boost-history', compact('boostHistory'));
    }

    public function timeBoosters()
    {
        return $this->boosterPage('time');
    }

    public function timeBoosterHistory()
    {
        $boostHistory = UserBoost::query()
            ->where('user_id', Auth::id())
            ->where('boost_type', 'auto_mining')
            ->latest('created_at')
            ->latest('id')
            ->paginate(15);

        return view('user.time-boost-history', compact('boostHistory'));
    }

    public static function proMultiplierForUser(User $user, ?int $proPlanId = null): int
    {
        if ($proPlanId === null && $user->pro_membership_id) {
            $proPlanId = ProMembership::query()
                ->whereKey($user->pro_membership_id)
                ->value('plan_id');
        }

        return 1;
    }

    public static function miningPointsPerSecondForUser(User $user, ?Carbon $at = null): float
    {
        $at ??= now();
        $speedBoostIds = UserBoost::query()
            ->where('user_id', $user->id)
            ->where('boost_type', 'booster')
            ->where('created_at', '<=', $at)
            ->where(function ($query) use ($at) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', $at);
            })
            ->pluck('boost_id')
            ->map(fn ($id) => (int) $id)
            ->unique();
        $timeBoostIds = UserBoost::query()
            ->where('user_id', $user->id)
            ->where('boost_type', 'auto_mining')
            ->where('created_at', '<=', $at)
            ->where(function ($query) use ($at) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', $at);
            })
            ->pluck('boost_id')
            ->map(fn ($id) => (int) $id)
            ->unique();
        $speedMultiplier = (int) $speedBoostIds->map(fn (int $id) => self::BOOSTERS[$id]['multiplier'] ?? 1)->max();
        $timeMultiplier = $timeBoostIds->isNotEmpty() ? 2 : 1;
        $membership = $user->pro_membership_id
            ? ProMembership::query()
                ->whereKey($user->pro_membership_id)
                ->where('starts_at', '<=', $at)
                ->where(function ($query) use ($at) {
                    $query->whereNull('expires_at')->orWhere('expires_at', '>', $at);
                })
                ->first(['plan_id'])
            : null;
        $proPlanId = $membership?->plan_id;
        $proDailyBonus = $proPlanId ? (ProMembership::plans()[(int) $proPlanId]['daily_bonus'] ?? 0) : 0;
        $currentRate = self::BASE_MINING_POINTS_PER_SECOND
            + ($proDailyBonus / 86400);

        return max($speedMultiplier, $timeMultiplier) * $currentRate;
    }

    public static function miningPointsPerDayForUser(User $user, ?Carbon $at = null): float
    {
        return self::miningPointsPerSecondForUser($user, $at) * 86400;
    }

    private function boosterPage(string $category)
    {
        $user = Auth::user();

        // Get user's purchased boost IDs for each type
        $purchasedBoosters = UserBoost::where('user_id', $user->id)
            ->where('boost_type', 'booster')
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->pluck('boost_id')
            ->toArray();
        $purchasedTimeBoosters = UserBoost::where('user_id', $user->id)
            ->where('boost_type', 'auto_mining')
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->pluck('boost_id')
            ->toArray();

        return view('user.boost', [
            'category' => $category,
            'user' => $user,
            'boosters' => self::BOOSTERS,
            'purchasedBoosters' => $purchasedBoosters,
            'timeBoosters' => self::TIME_BOOSTERS,
            'purchasedTimeBoosters' => $purchasedTimeBoosters,
        ]);
    }

    public function purchase(Request $request)
    {
        $request->validate([
            'type' => 'required|in:booster,auto_mining',
            'id' => 'required|integer|min:1',
        ]);

        $user = Auth::user()->fresh();
        $type = $request->type;
        $id = (int) $request->id;

        // Determine price
        if ($type === 'booster') {
            if (!isset(self::BOOSTERS[$id])) {
                return response()->json(['success' => false, 'message' => 'Invalid booster.'], 400);
            }
            $item = self::BOOSTERS[$id];
            $price = $item['usdt_price'];
            $name = $item['name'];
            $desc = $item['desc'];
        } else {
            if (!isset(self::TIME_BOOSTERS[$id])) {
                return response()->json(['success' => false, 'message' => 'Invalid time booster.'], 400);
            }
            $item = self::TIME_BOOSTERS[$id];
            $price = $item['usdt_price'];
            $name = $item['name'];
            $desc = $item['desc'];
        }

        // Check if already purchased
        $existing = UserBoost::where('user_id', $user->id)
            ->where('boost_type', $type)
            ->where('boost_id', $id)
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->exists();

        if ($existing) {
            return response()->json(['success' => false, 'message' => 'You already own this item.'], 400);
        }

        return response()->json([
            'success' => false,
            'message' => 'Please complete this purchase through the direct crypto payment page.',
            'redirect_url' => route('user.crypto.deposit', [
                'amount' => $price,
                'purpose' => $type === 'auto_mining' ? 'time_boost' : 'boost',
                'purpose_id' => $id,
            ]),
        ]);
    }

}
