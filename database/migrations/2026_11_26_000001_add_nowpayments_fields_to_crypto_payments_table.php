<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crypto_payments', function (Blueprint $table) {
            $table->string('gateway_payment_id')->nullable()->unique();
            $table->string('gateway_status')->nullable();
            $table->decimal('gateway_pay_amount', 30, 18)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('crypto_payments', function (Blueprint $table) {
            $table->dropUnique(['gateway_payment_id']);
            $table->dropColumn(['gateway_payment_id', 'gateway_status', 'gateway_pay_amount']);
        });
    }
};
