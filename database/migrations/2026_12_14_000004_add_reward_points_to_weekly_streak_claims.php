<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_weekly_streak_claims', function (Blueprint $table) {
            $table->unsignedInteger('reward_points')->default(0)->after('bonus_hours');
        });
    }

    public function down(): void
    {
        Schema::table('user_weekly_streak_claims', function (Blueprint $table) {
            $table->dropColumn('reward_points');
        });
    }
};