<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('payment_gateways');
    }

    public function down(): void
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('coin')->unique();
            $table->string('name');
            $table->string('network');
            $table->decimal('usd_rate', 15, 6);
            $table->string('wallet_address');
            $table->text('icon')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });
    }
};
