<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('streak_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('checkin_date');
            $table->unsignedTinyInteger('day_of_week'); // 1=Mon ... 7=Sun
            $table->unsignedInteger('reward_points')->default(0);
            $table->timestamps();
            $table->unique(['user_id', 'checkin_date']);
        });

        // Add streak columns to users
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('current_streak')->default(0)->after('total_clicks');
            $table->unsignedInteger('best_streak')->default(0)->after('current_streak');
            $table->date('last_checkin_date')->nullable()->after('best_streak');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['current_streak', 'best_streak', 'last_checkin_date']);
        });
        Schema::dropIfExists('streak_checkins');
    }
};
