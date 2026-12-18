<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CryptoPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'coin',
        'network',
        'amount',
        'usd_amount',
        'wallet_address',
        'tx_hash',
        'purpose',
        'purpose_id',
        'status',
        'paid_at',
        'gateway_payment_id',
        'gateway_status',
        'gateway_pay_amount',
        'gateway_ipn_token',
    ];

    protected $casts = [
        'amount' => 'float',
        'usd_amount' => 'float',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Coins that can actually be paid right now (a payout wallet is configured); all coins if none is. */
    public static function availableCoins(): array
    {
        $all = static::supportedCoins();
        $configured = array_filter(
            $all,
            static fn ($coin, $code) => filled(config('services.paygate.wallets.' . $code)),
            ARRAY_FILTER_USE_BOTH
        );

        return $configured ?: $all;
    }

    public static function supportedCoins(): array
    {
        return [
            'TRX'    => ['name' => 'Tron (TRX)', 'network' => 'TRC20', 'usd_rate' => 0.22, 'icon' => 'fa-brands fa-tron'],
            'USDT'   => ['name' => 'Tether (USDT)', 'network' => 'TRC20', 'usd_rate' => 1.00, 'icon' => 'fa-solid fa-dollar-sign'],
            'BTC'    => ['name' => 'Bitcoin (BTC)', 'network' => 'BTC', 'usd_rate' => 65000, 'icon' => 'fa-brands fa-bitcoin'],
            'ETH'    => ['name' => 'Ethereum (ETH)', 'network' => 'ERC20', 'usd_rate' => 3500, 'icon' => 'fa-brands fa-ethereum'],
            'SOL'    => ['name' => 'Solana (SOL)', 'network' => 'SOL', 'usd_rate' => 170, 'icon' => 'fa-solid fa-circle'],
            'LTC'    => ['name' => 'Litecoin (LTC)', 'network' => 'LTC', 'usd_rate' => 80, 'icon' => 'fa-solid fa-coins'],
        ];
    }

}

