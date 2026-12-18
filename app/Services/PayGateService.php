<?php

namespace App\Services;

use App\Models\CryptoPayment;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * PayGate.to integration (non-custodial wallet forwarding).
 *
 * Flow: we ask PayGate.to for a temporary receiving address bound to a unique callback URL and to
 * our own payout wallet. Customer funds sent to that address are forwarded to the payout wallet and
 * PayGate.to calls our callback URL (HTTP GET). PayGate.to callbacks are NOT signed, so a callback is
 * only a hint: every payment is re-verified server-side with the payment-status endpoint before use.
 */
class PayGateService
{
    /** Local coin code => PayGate.to ticker (network/coin) as listed by /crypto/info.php. */
    private const TICKERS = [
        'TRX' => 'trx',
        'USDT' => 'trc20/usdt',
        'BTC' => 'btc',
        'ETH' => 'eth',
        'SOL' => 'sol/sol',
        'LTC' => 'ltc',
    ];

    public function tickerForCoin(string $coin): ?string
    {
        return self::TICKERS[strtoupper($coin)] ?? null;
    }

    /** PayGate.to reports the coin in callbacks/status as "network_coin" (e.g. trc20_usdt). */
    public function reportedCoin(string $ticker): string
    {
        return str_replace('/', '_', strtolower($ticker));
    }

    public function payoutAddress(string $coin): ?string
    {
        $address = config('services.paygate.wallets.' . strtoupper($coin));

        return is_string($address) && trim($address) !== '' ? trim($address) : null;
    }

    /** True when a payout wallet exists for the coin (or for any coin when none is given). */
    public function isConfigured(?string $coin = null): bool
    {
        if ($coin !== null) {
            return $this->tickerForCoin($coin) !== null && $this->payoutAddress($coin) !== null;
        }

        foreach (array_keys(self::TICKERS) as $code) {
            if ($this->payoutAddress($code) !== null) {
                return true;
            }
        }

        return false;
    }

    public function createOrderPayment(CryptoPayment $payment, string $callbackUrl, string $description): array
    {
        $ticker = $this->tickerForCoin($payment->coin);
        $payout = $this->payoutAddress($payment->coin);
        if ($ticker === null || $payout === null) {
            throw new PayGateException('This coin is currently unavailable. Please choose another coin.');
        }

        $usd = round((float) $payment->usd_amount, 2);
        $quote = $this->http()->get("/crypto/{$ticker}/convert.php", ['from' => 'usd', 'value' => $usd])->throw()->json();
        if (!is_array($quote) || !is_numeric($quote['value_coin'] ?? null) || (float) $quote['value_coin'] <= 0) {
            throw new PayGateException('PayGate.to returned an invalid price quote.');
        }
        $coinAmount = (string) $quote['value_coin'];

        $minimum = $this->minimumForTicker($ticker);
        if ($minimum !== null && (float) $coinAmount < $minimum) {
            throw new PayGateException(sprintf(
                'The minimum payment for %s is %s %s. Please choose another coin or a larger amount.',
                strtoupper($payment->coin),
                rtrim(rtrim(number_format($minimum, 8, '.', ''), '0'), '.'),
                strtoupper($payment->coin)
            ));
        }

        // Unique, unguessable reference: it makes the receiving address unique and acts as the callback secret.
        $reference = bin2hex(random_bytes(16));
        $callback = $callbackUrl . (str_contains($callbackUrl, '?') ? '&' : '?')
            . http_build_query(['order' => $payment->id, 'ref' => $reference]);

        $wallet = $this->http()->get("/crypto/{$ticker}/wallet.php", [
            'address' => $payout,
            'callback' => $callback,
        ])->throw()->json();

        if (!is_array($wallet)
            || !is_string($wallet['address_in'] ?? null) || $wallet['address_in'] === ''
            || !is_string($wallet['ipn_token'] ?? null) || $wallet['ipn_token'] === '') {
            throw new PayGateException('PayGate.to returned invalid payment details.');
        }

        $payment->update([
            'gateway_payment_id' => $reference,
            'gateway_ipn_token' => $wallet['ipn_token'],
            'gateway_status' => 'waiting',
            'wallet_address' => $wallet['address_in'],
            'amount' => (float) $coinAmount,
            'gateway_pay_amount' => $coinAmount,
        ]);

        return $wallet;
    }

    /**
     * Ask PayGate.to whether the receiving address of this payment has been paid.
     *
     * @return array{paid: bool, status: string, value_coin: float, txid_in: ?string, txid_out: ?string, coin: string}
     */
    public function getPayment(CryptoPayment $payment): array
    {
        $ticker = $this->tickerForCoin($payment->coin);
        if ($ticker === null || !filled($payment->gateway_ipn_token)) {
            throw new PayGateException('This payment cannot be checked with PayGate.to.');
        }

        $response = $this->http()->get('/crypto/payment-status.php', [
            'ipn_token' => $payment->gateway_ipn_token,
            'ticker' => $ticker,
        ])->throw()->json();
        if (!is_array($response) || !isset($response['status'])) {
            throw new PayGateException('PayGate.to returned an invalid payment status response.');
        }

        $status = strtolower((string) $response['status']);

        return [
            'paid' => $status === 'paid',
            'status' => $status,
            'value_coin' => is_numeric($response['value_coin'] ?? null) ? (float) $response['value_coin'] : 0.0,
            'txid_in' => is_string($response['txid_in'] ?? null) && $response['txid_in'] !== '' ? $response['txid_in'] : null,
            'txid_out' => is_string($response['txid_out'] ?? null) && $response['txid_out'] !== '' ? $response['txid_out'] : null,
            'coin' => strtolower((string) ($response['coin'] ?? '')),
        ];
    }

    /** A paid status only counts when coin and amount match what we quoted for this order. */
    public function paymentMatches(CryptoPayment $payment, array $providerPayment): bool
    {
        $ticker = $this->tickerForCoin($payment->coin);
        if ($ticker === null || !($providerPayment['paid'] ?? false)) {
            return false;
        }

        if (($providerPayment['coin'] ?? '') !== '' && $providerPayment['coin'] !== $this->reportedCoin($ticker)) {
            return false;
        }

        $expected = (float) $payment->gateway_pay_amount;
        if ($expected <= 0) {
            return false;
        }

        $tolerance = max(0.0, min(0.05, (float) config('services.paygate.underpay_tolerance', 0.01)));

        return (float) ($providerPayment['value_coin'] ?? 0) >= $expected * (1 - $tolerance);
    }

    private function minimumForTicker(string $ticker): ?float
    {
        $info = Cache::remember('paygate:coin-info', 3600, function () {
            try {
                $response = $this->http()->get('/crypto/info.php')->throw()->json();

                return is_array($response) ? $response : null;
            } catch (\Throwable) {
                return null;
            }
        });
        if (!is_array($info)) {
            return null;
        }

        $entry = str_contains($ticker, '/')
            ? ($info[explode('/', $ticker, 2)[0]][explode('/', $ticker, 2)[1]] ?? null)
            : ($info[$ticker] ?? null);

        return is_array($entry) && is_numeric($entry['minimum_transaction_coin'] ?? null)
            ? (float) $entry['minimum_transaction_coin']
            : null;
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl(rtrim((string) config('services.paygate.base_url'), '/'))
            ->acceptJson()
            ->timeout(20);
    }
}
