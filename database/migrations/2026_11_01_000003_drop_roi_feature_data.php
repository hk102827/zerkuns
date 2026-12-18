<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('roi_investments');

        Schema::table('user_investments', function (Blueprint $table) {
            $table->dropColumn('roi_points');
        });
    }

    public function down(): void
    {
        Schema::table('user_investments', function (Blueprint $table) {
            $table->decimal('roi_points', 14, 2)->default(0);
        });

        Schema::create('roi_investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('plan_name');
            $table->decimal('amount_invested', 12, 2);
            $table->unsignedInteger('shares');
            $table->decimal('daily_roi_per_share', 12, 4);
            $table->decimal('roi_earned', 14, 4)->default(0);
            $table->timestamp('last_claimed_at');
            $table->timestamp('ends_at');
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->index(['user_id', 'status']);
        });
    }
};
