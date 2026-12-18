<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('crypto_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('coin')->default('TRX');          // BTC / USDT-TRC20 / ETH / TRX
            $table->string('network')->nullable();            // TRC20 / ERC20 / BEP20
            $table->decimal('amount', 18, 8)->default(0);     // amount in the coin
            $table->decimal('usd_amount', 18, 2)->default(0); // equivalent USD
            $table->string('wallet_address')->nullable();     // destination wallet (website's)
            $table->string('tx_hash')->nullable();            // user's transaction hash
            $table->string('purpose')->nullable();            // deposit / boost / invest / competition
            $table->bigInteger('purpose_id')->nullable();     // related id (token, plan, competition)
            $table->string('status')->default('pending');     // pending / paid / failed / expired
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crypto_payments');
    }
};

