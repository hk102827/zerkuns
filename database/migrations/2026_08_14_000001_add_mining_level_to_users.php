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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('mining_level')->default(1)->after('points');
            $table->timestamp('last_daily_visit_at')->nullable()->after('mining_level');
            $table->string('last_level_claim_month')->nullable()->after('last_daily_visit_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['mining_level', 'last_daily_visit_at', 'last_level_claim_month']);
        });
    }
};
