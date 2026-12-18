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
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('coin')->unique(); // TRX, USDT, BTC, ETH, SOL, LTC
            $table->string('name'); // Display name
            $table->string('network'); // Network type (TRC20, ERC20, etc)
            $table->decimal('usd_rate', 15, 6); // USD conversion rate
            $table->string('wallet_address'); // Wallet to receive payments
            $table->text('icon')->nullable(); // Icon class
            $table->boolean('is_enabled')->default(true); // Enable/disable gateway
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
