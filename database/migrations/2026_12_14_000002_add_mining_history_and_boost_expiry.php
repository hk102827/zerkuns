<?php

use App\Http\Controllers\User\BoostController;
use App\Models\ProMembership;
use App\Models\UserBoost;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_boosts', function (Blueprint $table) {
            // Preserve a leading index for the user_id foreign key before removing
            // the old composite unique constraint that prevented re-purchases.
            $table->index('user_id', 'user_boosts_user_id_index');
            $table->dropUnique('user_boosts_user_id_boost_type_boost_id_unique');
            $table->dateTime('expires_at')->nullable()->index();
        });

        Schema::create('user_mining_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('started_at');
            $table->dateTime('ended_at');
            $table->unsignedInteger('duration_seconds');
            $table->decimal('mining_rate', 24, 16);
            $table->decimal('earned_amount', 24, 12);
            $table->unsignedBigInteger('credited_points')->default(0);
            $table->timestamps();
            $table->index(['user_id', 'ended_at']);
        });

        foreach (UserBoost::query()->get() as $boost) {
            $months = $boost->boost_type === 'auto_mining'
                ? (BoostController::TIME_BOOSTERS[(int) $boost->boost_id]['months'] ?? 1)
                : 1;

            if ($boost->created_at) {
                $boost->expires_at = $boost->created_at->copy()->addMonthsNoOverflow($months);
                $boost->saveQuietly();
            }
        }

        foreach (ProMembership::query()->whereNull('expires_at')->get() as $membership) {
            $membership->expires_at = $membership->starts_at->copy()->addMonthNoOverflow();
            $membership->saveQuietly();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_mining_histories');

        Schema::table('user_boosts', function (Blueprint $table) {
            $table->dropIndex(['expires_at']);
            $table->dropColumn('expires_at');
            $table->unique(['user_id', 'boost_type', 'boost_id']);
            $table->dropIndex('user_boosts_user_id_index');
        });
    }
};