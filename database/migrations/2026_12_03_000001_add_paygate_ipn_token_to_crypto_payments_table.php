<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crypto_payments', function (Blueprint $table) {
            // PayGate.to payment-tracking token returned when the receiving wallet is created.
            $table->text('gateway_ipn_token')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('crypto_payments', function (Blueprint $table) {
            $table->dropColumn('gateway_ipn_token');
        });
    }
};
