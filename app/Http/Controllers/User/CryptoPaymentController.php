<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CollaborationProject;
use App\Models\CryptoPayment;
use App\Models\LuckyDraw;
use App\Models\LuckyDrawEntry;
use App\Models\LuckyDrawParticipant;
use App\Models\LuckyDrawWinner;
use App\Models\MiddleManApplication;
use App\Models\ProMembership;
use App\Models\User;
use App\Models\UserBoost;
use App\Models\UserPromotion;
use App\Services\PayGateException;
use App\Services\PayGateService;
use App\Services\TokenRewardCalculator;
use App\Services\MonthlyLuckyDrawService;
use App\Services\ReferralCommissionService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CryptoPaymentController extends Controller
{
    /**
     * Show the crypto checkout page with supported coins.
     */
    public function deposit()
    {
        $user = Auth::user();
        $coins = CryptoPayment::availableCoins();
        $paymentPurpose = request()->query('purpose', 'deposit');
        $paymentPurposeId = request()->query('purpose_id');

        if ($paymentPurpose === 'collaboration_request') {
            $project = CollaborationProject::query()
                ->whereKey($paymentPurposeId)
                ->where('user_id', $user->id)
                ->where('status', 'awaiting_payment')
                ->firstOrFail();
            $paymentAmount = CollaborationProject::SUBMISSION_FEE;
        } elseif ($paymentPurpose === 'pro_membership') {
            $plan = ProMembership::plans()[(int) $paymentPurposeId] ?? null;
            abort_if(!$plan, 404);
            $paymentAmount = $plan['price'];
        } elseif ($paymentPurpose === 'lucky_draw') {
            $draw = LuckyDraw::query()->whereKey($paymentPurposeId)->where('status', 'active')->firstOrFail();
            $paymentAmount = $draw->entry_fee;
        } else {
            $paymentAmount = request()->query('amount', 10);
        }

        $paymentTitle = match ($paymentPurpose) {
            'collaboration_request' => 'Pay Collaboration Fee',
            'pro_membership' => 'Pro Membership Checkout',
            'boost' => 'Speed Boost Checkout',
            'time_boost' => 'Time Boost Checkout',
            'lucky_draw' => 'Lucky Draw Entry Checkout',
            default => 'Crypto Deposit',
        };

        return view('user.more.deposit', [
            'user' => $user,
            'coins' => $coins,
            'paymentAmount' => $paymentAmount,
            'paymentTitle' => $paymentTitle,
            'paymentPurpose' => $paymentPurpose,
            'paymentPurposeId' => $paymentPurposeId,
        ]);
    }

    /**
     * Create a new pending crypto payment (deposit or purchase).
     */
    public function pay(Request $request, PayGateService $payGate)
    {
        $request->validate([
            'coin' => 'required|string|in:TRX,USDT,BTC,ETH,SOL,LTC',
            'usd_amount' => 'required|numeric|min:1',
            'purpose' => 'nullable|in:deposit,boost,time_boost,collaboration_request,pro_membership,lucky_draw',
            'purpose_id' => 'nullable|integer',
        ]);

        $user = Auth::user();
        $coin = strtoupper($request->coin);
        $usd = round((float) $request->usd_amount, 2);
        $purpose = $request->input('purpose', 'deposit');
        $purposeId = (int) $request->input('purpose_id');
        $coins = CryptoPayment::supportedCoins();
        if (!$payGate->isConfigured($coin)) {
            return response()->json([
                'success' => false,
                'message' => 'Crypto payments are temporarily unavailable. Please contact support.',
            ], 503);
        }

        if (!isset($coins[$coin])) {
            return response()->json(['success' => false, 'message' => 'Invalid coin.'], 400);
        }

        if ($purpose === 'boost' || $purpose === 'time_boost') {
            $boost = BoostController::BOOSTERS[(int) $purposeId] ?? null;
            if ($purpose === 'time_boost') {
                $boost = BoostController::TIME_BOOSTERS[(int) $purposeId] ?? null;
            }
            if (!$boost || $usd !== round((float) $boost['usdt_price'], 2)) {
                return response()->json(['success' => false, 'message' => 'Invalid boost payment.'], 400);
            }

            $alreadyOwned = UserBoost::where('user_id', $user->id)
                ->where('boost_type', $purpose === 'time_boost' ? 'auto_mining' : 'booster')
                ->where('boost_id', (int) $purposeId)
                ->where(function ($query) {
                    $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->exists();
            if ($alreadyOwned) {
                return response()->json(['success' => false, 'message' => 'You already own this boost.'], 400);
            }
        }

        if ($purpose === 'pro_membership') {
            $plan = ProMembership::plans()[(int) $purposeId] ?? null;
            if (!$plan || $usd !== round((float) $plan['price'], 2)) {
                return response()->json(['success' => false, 'message' => 'Invalid Pro membership payment.'], 400);
            }
        }

        if ($purpose === 'lucky_draw') {
            if (LuckyDrawEntry::where('user_id', $user->id)->where('is_active', true)->exists()) {
                return response()->json(['success' => false, 'message' => 'Your entry is already active. You will remain in monthly draws until you win.'], 400);
            }
            $draw = LuckyDraw::query()->whereKey($purposeId)->where('status', 'active')->first();
            if (!$draw || $usd !== 10.00 || round((float) $draw->entry_fee, 2) !== 10.00) {
                return response()->json(['success' => false, 'message' => 'Invalid lucky draw payment.'], 400);
            }
        }

        if ($purpose === 'collaboration_request') {
            if ($usd !== CollaborationProject::SUBMISSION_FEE) {
                return response()->json(['success' => false, 'message' => 'Collaboration requests cost exactly $5.00000.'], 400);
            }

            $payment = DB::transaction(function () use ($user, $purposeId, $coin, $coins, $usd) {
                $project = CollaborationProject::query()
                    ->whereKey($purposeId)
                    ->where('user_id', $user->id)
                    ->where('status', 'awaiting_payment')
                    ->lockForUpdate()
                    ->first();

                if (!$project) {
                    return null;
                }

                $pendingPayment = CryptoPayment::query()
                    ->where('user_id', $user->id)
                    ->where('purpose', 'collaboration_request')
                    ->where('purpose_id', $project->id)
                    ->where('status', 'pending')
                    ->first();

                if ($pendingPayment) {
                    return $pendingPayment->coin === $coin ? $pendingPayment : false;
                }

                return CryptoPayment::create([
                    'user_id' => $user->id,
                    'coin' => $coin,
                    'network' => $coins[$coin]['network'],
                    'amount' => 0,
                    'usd_amount' => $usd,
                    'wallet_address' => null,
                    'tx_hash' => null,
                    'purpose' => 'collaboration_request',
                    'purpose_id' => $project->id,
                    'status' => 'pending',
                ]);
            });

            if ($payment === null) {
                return response()->json(['success' => false, 'message' => 'Collaboration request not found or already submitted.'], 404);
            }
            if ($payment === false) {
                return response()->json(['success' => false, 'message' => 'A payment is already pending for this request.'], 409);
            }

            if ($payment->gateway_payment_id) {
                return $this->paymentResponse($payment);
            }

            return $this->createPayGateRequest($payment, $payGate);
        }

        $payment = null;
        if ($purpose !== 'deposit') {
            $payment = CryptoPayment::query()
                ->where('user_id', $user->id)
                ->where('purpose', $purpose)
                ->where('purpose_id', $purposeId)
                ->where('status', 'pending')
                ->latest('id')
                ->first();

            if ($payment && $payment->coin !== $coin) {
                return response()->json([
                    'success' => false,
                    'message' => 'A payment is already pending for this purchase using a different coin.',
                ], 409);
            }

            if ($payment?->gateway_payment_id) {
                return $this->paymentResponse($payment);
            }
        }

        $payment ??= CryptoPayment::create([
            'user_id' => $user->id,
            'coin' => $coin,
            'network' => $coins[$coin]['network'],
            'amount' => 0,
            'usd_amount' => $usd,
            'wallet_address' => null,
            'tx_hash' => null,
            'purpose' => $purpose,
            'purpose_id' => $purposeId,
            'status' => 'pending',
        ]);

        return $this->createPayGateRequest($payment, $payGate);
    }

    private function createPayGateRequest(CryptoPayment $payment, PayGateService $payGate): JsonResponse
    {
        try {
            $payGate->createOrderPayment(
                $payment,
                route('user.crypto.ipn'),
                'Zerkun ' . str_replace('_', ' ', (string) $payment->purpose) . ' #' . $payment->id
            );
        } catch (ConnectionException|RequestException|\RuntimeException $exception) {
            $payment->update(['status' => 'failed']);
            Log::error('PayGate.to payment creation failed.', [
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

        return $this->paymentResponse($payment);
    }

    private function paymentResponse(CryptoPayment $payment): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Secure payment created. Send the exact amount shown; payment status updates automatically.',
            'payment' => [
                'id' => $payment->id,
                'coin' => $payment->coin,
                'network' => $payment->network,
                'amount' => rtrim(rtrim(number_format((float) $payment->gateway_pay_amount, 8, '.', ''), '0'), '.'),
                'usd_amount' => '$' . number_format($payment->usd_amount, 5),
                'wallet_address' => $payment->wallet_address,
                'gateway_status' => $payment->gateway_status,
                'status_url' => route('user.crypto.confirm'),
            ],
            'wallet_address' => $payment->wallet_address,
        ]);
    }

    /**
     * Check the provider's payment state and apply a confirmed payment once.
     */
    public function confirm(Request $request, PayGateService $payGate)
    {
        $request->validate([
            'payment_id' => 'required|integer',
        ]);

        $payment = CryptoPayment::query()
            ->where('user_id', Auth::id())
            ->whereKey($request->integer('payment_id'))
            ->first();
        if (!$payment) {
            return response()->json(['success' => false, 'message' => 'Payment not found.'], 404);
        }
        if ($payment->status === 'paid') {
            if ($payment->purpose === 'middle_man_application') {
                session()->flash('success', 'Registration fee confirmed. Your exchanger application is now under review.');
            } elseif ($payment->purpose === 'collaboration_request') {
                $project = CollaborationProject::query()
                    ->whereKey($payment->purpose_id)
                    ->where('user_id', Auth::id())
                    ->first();
                if ($project) {
                    $this->flashCollaborationConfirmation();
                }
            }

            $redirectUrl = match ($payment->purpose) {
                'collaboration_request' => route('user.collab.now'),
                'middle_man_application' => route('user.traders', ['section' => 'join']),
                'promotion' => route('user.more.promotion'),
                'pro_membership' => route('user.pro-membership'),
                'lucky_draw' => route('user.lucky-draw'),
                default => route('user.crypto.history'),
            };

            return response()->json([
                'success' => true,
                'paid' => true,
                'message' => 'Payment already completed.',
                'redirect_url' => $redirectUrl,
            ]);
        }
        if (!$payment->gateway_payment_id || !$payment->gateway_ipn_token || !$payGate->isConfigured($payment->coin)) {
            return response()->json(['success' => false, 'message' => 'Payment status is temporarily unavailable.'], 503);
        }
        if (in_array($payment->status, ['failed'], true)) {
            return response()->json([
                'success' => true,
                'paid' => false,
                'status' => 'failed',
                'message' => 'This payment could not be completed. Please create a new payment or contact support.',
            ], 202);
        }

        // PayGate.to asks merchants not to poll its status endpoint; the callback is the main trigger.
        // Browser polling only asks PayGate.to at most once every 30 seconds per payment.
        if (!Cache::add('paygate:status-check:' . $payment->id, 1, 30)) {
            return $this->waitingResponse($payment);
        }

        try {
            $providerPayment = $payGate->getPayment($payment);
        } catch (ConnectionException|RequestException|\RuntimeException $exception) {
            Log::error('PayGate.to payment status check failed.', [
                'payment_id' => $payment->id,
                'exception' => $exception->getMessage(),
            ]);

            return response()->json(['success' => false, 'message' => 'Could not check payment status. Please retry shortly.'], 502);
        }

        if (!$providerPayment['paid']) {
            return $this->waitingResponse($payment, true);
        }

        if (!$payGate->paymentMatches($payment, $providerPayment)) {
            return $this->rejectMismatchedPayment($payment, $providerPayment);
        }

        return $this->settleVerifiedPayment($payment, $providerPayment);
    }

    /**
     * PayGate.to payment callback (HTTP GET). Callbacks are not signed, so the request is only a trigger:
     * it must carry this order's secret reference and the payment is then re-verified with PayGate.to.
     */
    public function ipn(Request $request, PayGateService $payGate)
    {
        $orderId = filter_var($request->query('order'), FILTER_VALIDATE_INT);
        $reference = $request->query('ref');
        if (!$orderId || !is_string($reference) || $reference === '') {
            return $this->callbackReply('invalid', 422);
        }

        $payment = CryptoPayment::query()->whereKey($orderId)->first();
        if (!$payment || !filled($payment->gateway_payment_id) || !hash_equals((string) $payment->gateway_payment_id, $reference)) {
            Log::warning('Rejected PayGate.to callback with an unknown order reference.', ['order' => $orderId]);
            return $this->callbackReply('invalid', 404);
        }

        if ($payment->status === 'paid') {
            return $this->callbackReply('ok', 200);
        }

        try {
            $providerPayment = $payGate->getPayment($payment);
        } catch (ConnectionException|RequestException|\RuntimeException $exception) {
            Log::error('PayGate.to callback could not be verified.', [
                'payment_id' => $payment->id,
                'exception' => $exception->getMessage(),
            ]);
            return $this->callbackReply('retry', 502);
        }

        if (!$providerPayment['paid']) {
            Log::warning('PayGate.to callback received but the payment is not paid.', ['payment_id' => $payment->id]);
            return $this->callbackReply('unpaid', 422);
        }

        if (!$payGate->paymentMatches($payment, $providerPayment)) {
            $this->rejectMismatchedPayment($payment, $providerPayment);
            return $this->callbackReply('mismatch', 422);
        }

        if (!$providerPayment['txid_in']) {
            $txid = $request->query('txid_in');
            $providerPayment['txid_in'] = is_string($txid) && $txid !== '' ? substr($txid, 0, 190) : null;
        }

        $settlement = $this->settleVerifiedPayment($payment, $providerPayment);
        if ($settlement->getStatusCode() >= 400 && $payment->fresh()->status !== 'paid') {
            Log::error('PayGate.to payment was verified but could not be applied to the order.', [
                'payment_id' => $payment->id,
                'settlement_status' => $settlement->getStatusCode(),
            ]);

            return $this->callbackReply('error', 500);
        }

        return $this->callbackReply('ok', 200);
    }

    private function callbackReply(string $body, int $status)
    {
        return response($body, $status)->header('Content-Type', 'text/plain');
    }

    private function waitingResponse(CryptoPayment $payment, bool $checkExpiry = false): JsonResponse
    {
        $status = 'waiting';
        if ($payment->status === 'expired') {
            $status = 'expired';
        } elseif ($checkExpiry && $payment->status === 'pending'
            && $payment->created_at
            && $payment->created_at->lt(now()->subMinutes(max(15, (int) config('services.paygate.expiry_minutes', 180))))) {
            $payment->status = 'expired';
            $payment->gateway_status = 'expired';
            $payment->save();
            $status = 'expired';
        }

        if ($payment->gateway_status !== $status && $status === 'waiting') {
            $payment->gateway_status = 'waiting';
            $payment->save();
        }

        return response()->json([
            'success' => true,
            'paid' => false,
            'status' => $status,
            'message' => $status === 'expired'
                ? 'This payment window has expired. If you already sent the payment it will still be applied automatically; otherwise create a new payment.'
                : 'Waiting for your payment. This page will update when it is confirmed.',
        ], 202);
    }

    private function rejectMismatchedPayment(CryptoPayment $payment, array $providerPayment): JsonResponse
    {
        Log::warning('PayGate.to payment did not match the local order.', [
            'payment_id' => $payment->id,
            'expected_coin_amount' => (string) $payment->gateway_pay_amount,
            'received_coin_amount' => $providerPayment['value_coin'] ?? null,
            'received_coin' => $providerPayment['coin'] ?? null,
        ]);

        if ($payment->status === 'pending') {
            $payment->status = 'failed';
        }
        $payment->gateway_status = 'partially_paid';
        $payment->save();

        return response()->json([
            'success' => false,
            'message' => 'The received amount did not match this payment. Please contact support with payment reference #' . $payment->id . '.',
        ], 422);
    }

    /** Apply a payment that PayGate.to reports as paid and that matches the order, exactly once. */
    private function settleVerifiedPayment(CryptoPayment $payment, array $providerPayment): JsonResponse
    {
        // A late payment on an expired order is still a real payment: re-open it so it is applied once.
        if ($payment->status === 'expired') {
            $payment->status = 'pending';
        }
        $payment->gateway_status = 'paid';
        $payment->save();

        return $this->finalizePayment($payment, $providerPayment['txid_in'] ?? null);
    }

    private function finalizePayment(CryptoPayment $payment, ?string $txHash): JsonResponse
    {
        $result = DB::transaction(function () use ($payment, $txHash): array {
            $user = User::query()->whereKey($payment->user_id)->lockForUpdate()->firstOrFail();
            $payment = CryptoPayment::query()
                ->where('user_id', $user->id)
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return ['status' => 'not_found'];
            }

            if ($payment->status !== 'pending') {
                return ['status' => 'already_processed', 'payment_status' => $payment->status];
            }

            if (in_array($payment->purpose, ['mystery_box', 'spin_wheel'], true)) {
                return ['status' => 'removed_feature'];
            }

            if ($payment->purpose === 'boost' || $payment->purpose === 'time_boost') {
                $boost = BoostController::BOOSTERS[(int) $payment->purpose_id] ?? null;
                $boostType = 'booster';
                $tokenReward = 0;
                if ($payment->purpose === 'time_boost') {
                    $boost = BoostController::TIME_BOOSTERS[(int) $payment->purpose_id] ?? null;
                    $boostType = 'auto_mining';
                }
                if (!$boost) {
                    return ['status' => 'invalid_boost'];
                }

                $tokenPrice = config('zrk.premium_token_price');
                if (!$tokenPrice || (float) $tokenPrice <= 0) {
                    return ['status' => 'token_price_unavailable'];
                }

                $tokenReward = app(TokenRewardCalculator::class)->calculate($payment->usd_amount, $tokenPrice);
                if ($tokenReward < 1) {
                    return ['status' => 'token_reward_unavailable'];
                }

                $alreadyOwned = UserBoost::query()
                    ->where('user_id', $user->id)
                    ->where('boost_type', $boostType)
                    ->where('boost_id', (int) $payment->purpose_id)
                    ->where(function ($query) {
                        $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    })
                    ->exists();
                if ($alreadyOwned) {
                    return ['status' => 'already_owned'];
                }

                app(MinerController::class)->creditElapsedMining($user);

                $payment->tx_hash = $txHash;
                $payment->status = 'paid';
                $payment->paid_at = now();
                $payment->save();

                UserBoost::create([
                    'user_id' => $user->id,
                    'boost_type' => $boostType,
                    'boost_id' => (int) $payment->purpose_id,
                    'name' => $boost['name'],
                    'description' => $boost['desc'],
                    'purchased_price' => $payment->usd_amount,
                    'token_reward' => $tokenReward,
                    'expires_at' => now()->addMonthsNoOverflow($boost['months'] ?? 1),
                ]);

                if ($tokenReward > 0) {
                    $user->points = (int) $user->points + $tokenReward;
                    $user->save();
                    app(ReferralCommissionService::class)->awardForEarning($user, $tokenReward);
                }

                if ($boostType === 'auto_mining') {
                    app(MinerController::class)->applyTimeBoostToActiveCycle($user);
                } else {
                    app(MinerController::class)->applyTimeBoostToActiveCycle($user);
                }

                return [
                    'status' => 'boost_purchased',
                    'boost_name' => $boost['name'],
                    'token_reward' => $tokenReward,
                    'balance' => $user->fresh()->usdt_balance,
                    'points' => (int) $user->fresh()->points,
                ];
            }

            if ($payment->purpose === 'pro_membership') {
                $plan = ProMembership::plans()[(int) $payment->purpose_id] ?? null;
                if (!$plan || (float) $payment->usd_amount !== round((float) $plan['price'], 2)) {
                    return ['status' => 'invalid_pro_membership'];
                }
                $tokenPrice = config('zrk.premium_token_price');
                if (!$tokenPrice || (float) $tokenPrice <= 0) {
                    return ['status' => 'token_price_unavailable'];
                }

                $tokenReward = app(\App\Services\TokenRewardCalculator::class)->calculate($payment->usd_amount, $tokenPrice);
                if ($tokenReward < 1) {
                    return ['status' => 'token_reward_unavailable'];
                }

                app(MinerController::class)->creditElapsedMining($user);
                $startsAt = now();
                $membership = ProMembership::create([
                    'user_id' => $user->id,
                    'plan_id' => (int) $payment->purpose_id,
                    'price_paid' => $plan['price'],
                    'token_reward' => $tokenReward,
                    'starts_at' => $startsAt,
                    'expires_at' => $startsAt->copy()->addMonthsNoOverflow($plan['duration_months'] ?? 1),
                ]);

                $payment->tx_hash = $txHash;
                $payment->status = 'paid';
                $payment->paid_at = now();
                $payment->save();

                $user->mining_started_at = $startsAt;
                $user->mining_last_credited_at = $startsAt;
                $user->mining_ends_at = $membership->expires_at;
                $user->points = (int) $user->points + $tokenReward;
                $user->pro_membership_id = $membership->id;
                $user->save();
                app(ReferralCommissionService::class)->awardForEarning($user, $tokenReward);

                return [
                    'status' => 'pro_membership',
                    'balance' => (float) $user->usdt_balance,
                    'points' => (int) $user->points,
                    'token_reward' => $tokenReward,
                    'plan_name' => $plan['name'],
                ];
            }

            if ($payment->purpose === 'lucky_draw') {
                $draw = LuckyDraw::query()->whereKey($payment->purpose_id)->where('status', 'active')->lockForUpdate()->first();
                if (!$draw || round((float) $payment->usd_amount, 2) !== 10.00 || round((float) $draw->entry_fee, 2) !== 10.00) {
                    return ['status' => 'invalid_lucky_draw'];
                }
                if ($payment->paid_at && $payment->status === 'paid') {
                    return ['status' => 'already_processed', 'payment_status' => $payment->status];
                }
                $existingEntry = LuckyDrawEntry::where('user_id', $user->id)->lockForUpdate()->first();
                if ($existingEntry?->is_active) {
                    return ['status' => 'already_enrolled_lucky_draw'];
                }

                $tokenPrice = config('zrk.premium_token_price');
                if (!$tokenPrice || (float) $tokenPrice <= 0) {
                    return ['status' => 'token_price_unavailable'];
                }
                $tokenReward = app(TokenRewardCalculator::class)->calculate($draw->entry_fee, $tokenPrice);
                if ($tokenReward < 1) {
                    return ['status' => 'token_reward_unavailable'];
                }

                app(MonthlyLuckyDrawService::class)->enroll($user->id, $payment->id, $tokenReward);

                $payment->tx_hash = $txHash;
                $payment->status = 'paid';
                $payment->paid_at = now();
                $payment->save();

                $user->points = (int) $user->points + $tokenReward;
                $user->save();
                app(ReferralCommissionService::class)->awardForEarning($user, $tokenReward);

                return [
                    'status' => 'lucky_draw',
                    'balance' => (float) $user->usdt_balance,
                    'points' => (int) $user->points,
                    'token_reward' => $tokenReward,
                ];
            }

            if ($payment->purpose === 'promotion') {
                $promotion = UserPromotion::query()
                    ->whereKey($payment->purpose_id)
                    ->where('user_id', $user->id)
                    ->where('status', 'pending_payment')
                    ->lockForUpdate()
                    ->first();
                $plan = $promotion ? UserPromotion::durationPlans()[$promotion->duration_days] ?? null : null;
                if (!$promotion || !$plan
                    || round((float) $payment->usd_amount, 2) !== round((float) $plan['price'], 2)
                    || round((float) $promotion->price_paid, 2) !== round((float) $plan['price'], 2)) {
                    return ['status' => 'invalid_promotion'];
                }

                $payment->tx_hash = $txHash;
                $payment->status = 'paid';
                $payment->paid_at = now();
                $payment->save();

                $promotion->status = 'pending_admin_review';
                $promotion->save();

                return [
                    'status' => 'promotion',
                    'balance' => (float) $user->usdt_balance,
                    'points' => (int) $user->points,
                ];
            }

            if ($payment->purpose === 'middle_man_application') {
                $application = MiddleManApplication::query()
                    ->whereKey($payment->purpose_id)
                    ->where('user_id', $user->id)
                    ->where('status', 'awaiting_payment')
                    ->lockForUpdate()
                    ->first();
                if (!$application || round((float) $payment->usd_amount, 2) !== 5.00) {
                    return ['status' => 'invalid_middle_man_application'];
                }

                $payment->tx_hash = $txHash;
                $payment->status = 'paid';
                $payment->paid_at = now();
                $payment->save();

                $application->status = 'pending_admin_review';
                $application->fee_paid = 5.00;
                $application->submitted_at = now();
                $application->save();

                return [
                    'status' => 'middle_man_application',
                    'balance' => (float) $user->usdt_balance,
                    'points' => (int) $user->points,
                ];
            }

            if ($payment->purpose === 'collaboration_request') {
                $project = CollaborationProject::query()
                    ->whereKey($payment->purpose_id)
                    ->where('user_id', $user->id)
                    ->where('status', 'awaiting_payment')
                    ->lockForUpdate()
                    ->first();

                if (!$project || (float) $payment->usd_amount !== CollaborationProject::SUBMISSION_FEE) {
                    return ['status' => 'invalid_collaboration_request'];
                }

                $payment->tx_hash = $txHash;
                $payment->status = 'paid';
                $payment->paid_at = now();
                $payment->save();

                $project->status = 'pending';
                $project->paid_at = now();
                $project->save();

                return [
                    'status' => 'collaboration_request',
                    'balance' => (float) $user->usdt_balance,
                    'project_id' => $project->id,
                    'project_title' => $project->title,
                    'user_name' => $user->name,
                    'user_id' => $user->id,
                    'platform' => $project->platform,
                    'link' => $project->link,
                    'description' => $project->description,
                    'offer_details' => $project->offer_details,
                    'contact_details' => $project->contact_details,
                ];
            }

            $payment->tx_hash = $txHash;
            $payment->status = 'paid';
            $payment->paid_at = now();
            $payment->save();
            return ['status' => 'direct_payment', 'balance' => (float) $user->usdt_balance, 'amount' => $payment->usd_amount];
        });

        if ($result['status'] === 'not_found') {
            return response()->json(['success' => false, 'message' => 'Payment not found.'], 404);
        }
        if (!in_array($result['status'], ['boost_purchased', 'deposit', 'direct_payment', 'collaboration_request', 'pro_membership', 'lucky_draw', 'promotion', 'middle_man_application'], true)) {
            $messages = [
                'already_processed' => 'This payment is already ' . ($result['payment_status'] ?? 'processed') . '.',
                'removed_feature' => 'This purchase feature is no longer available. Please contact support.',
                'invalid_boost' => 'Boost payment data is invalid.',
                'token_price_unavailable' => 'ZRK price is not configured. Please try again later.',
                'token_reward_unavailable' => 'The current ZRK price cannot provide a whole ZRK for this booster.',
                'already_owned' => 'You already own this boost.',
                'invalid_collaboration_request' => 'Collaboration request or payment is invalid.',
                'invalid_pro_membership' => 'Pro membership payment data is invalid.',
                'already_active_membership' => 'You already have an active Pro membership.',
                'invalid_lucky_draw' => 'Lucky draw payment data is invalid.',
                'invalid_promotion' => 'Promotion payment data is invalid.',
                'invalid_middle_man_application' => 'Exchanger application payment data is invalid.',
                'already_joined_lucky_draw' => 'You have already joined this month\'s draw.',
                'already_enrolled_lucky_draw' => 'Your entry is already active. You will be included in monthly draws until you win.',
                'already_won_lucky_draw' => 'You have already won this draw. Please purchase a fresh entry in the next monthly draw.',
            ];
            $statusCode = $result['status'] === 'token_price_unavailable' || $result['status'] === 'token_reward_unavailable' ? 422 : 400;

            return response()->json([
                'success' => false,
                'message' => $messages[$result['status']],
            ], $statusCode);
        }

        $message = match ($result['status']) {
            'boost_purchased' => 'Payment confirmed! ' . $result['boost_name'] . ' has been activated. '
                . ($result['token_reward'] > 0 ? \App\Support\ZrkFormatter::format($result['token_reward']) . ' ZRK added to your balance.' : ''),
            'collaboration_request' => 'Payment confirmed! Your collaboration request has been submitted for review.',
            'pro_membership' => 'Payment confirmed! ' . $result['plan_name'] . ' is now active.',
            'lucky_draw' => 'Payment confirmed! You received ' . \App\Support\ZrkFormatter::format($result['token_reward']) . ' ZRK and are enrolled in monthly draws until you win. After winning, purchase another $10.00000 entry to participate again.',
            'promotion' => 'Payment confirmed! Your promotion is now being reviewed by admin.',
            'middle_man_application' => 'Payment confirmed! Your exchanger application is now under review.',
            'direct_payment' => 'Payment confirmed for the direct purchase.',
            default => 'Payment confirmed!',
        };

        $redirectUrl = null;
        if ($result['status'] === 'collaboration_request') {
            $this->flashCollaborationConfirmation();
            $redirectUrl = route('user.collab.now');
        } elseif ($result['status'] === 'pro_membership') {
            $redirectUrl = route('user.pro-membership');
        } elseif ($result['status'] === 'lucky_draw') {
            $redirectUrl = route('user.lucky-draw');
        } elseif ($result['status'] === 'promotion') {
            $redirectUrl = route('user.more.promotion');
        } elseif ($result['status'] === 'middle_man_application') {
            session()->flash('success', 'Registration fee confirmed. Your exchanger application is now under review.');
            $redirectUrl = route('user.traders', ['section' => 'join']);
        }

        return response()->json([
            'success' => true,
            'paid' => true,
            'message' => $message,
            'new_balance' => $result['balance'],
            'new_usdt' => $result['balance'],
            'new_points' => $result['points'] ?? null,
            'token_reward' => $result['token_reward'] ?? 0,
            'redirect_url' => $redirectUrl,
        ]);
    }

    private function flashCollaborationConfirmation(): void
    {
        session()->flash('success', 'Payment successful. Your collaboration request has been sent to admins for review.');
    }

    /**
     * User's crypto payment history.
     */
    public function history()
    {
        $user = Auth::user();
        $payments = CryptoPayment::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('user.more.crypto-history', [
            'user' => $user,
            'payments' => $payments,
        ]);
    }
}
