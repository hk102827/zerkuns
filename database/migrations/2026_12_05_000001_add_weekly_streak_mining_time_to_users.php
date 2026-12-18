<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('weekly_streak_bonus_hours')->default(0);
            $table->unsignedInteger('weekly_streak_claimed_weeks')->default(0);
        });

        Schema::create('user_weekly_streak_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('streak_day');
            $table->unsignedTinyInteger('bonus_hours')->default(4);
            $table->timestamp('claimed_at');
            $table->timestamps();
            $table->index(['user_id', 'claimed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_weekly_streak_claims');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['weekly_streak_bonus_hours', 'weekly_streak_claimed_weeks']);
        });
    }
};
