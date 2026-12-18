<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lucky_draw_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('entry_payment_id')->nullable()->unique()->constrained('crypto_payments')->nullOnDelete();
            $table->unsignedBigInteger('token_reward')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('entered_at')->nullable();
            $table->timestamp('won_at')->nullable();
            $table->timestamps();
        });

        Schema::table('lucky_draws', function (Blueprint $table) {
            $table->timestamp('completed_at')->nullable();
        });

        // Preserve eligibility for users who already paid for at least one previous draw,
        // while excluding anyone who has ever won.
        $existingEntries = DB::table('lucky_draw_participants')
            ->select('lucky_draw_participants.user_id', DB::raw('MIN(lucky_draw_participants.created_at) as entered_at'))
            ->leftJoin('lucky_draw_winners', 'lucky_draw_winners.user_id', '=', 'lucky_draw_participants.user_id')
            ->whereNull('lucky_draw_winners.id')
            ->groupBy('lucky_draw_participants.user_id')
            ->get();

        foreach ($existingEntries as $entry) {
            DB::table('lucky_draw_entries')->insertOrIgnore([
                'user_id' => $entry->user_id,
                'entry_payment_id' => null,
                'token_reward' => 0,
                'is_active' => true,
                'entered_at' => $entry->entered_at,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('lucky_draws', function (Blueprint $table) {
            $table->dropColumn('completed_at');
        });

        Schema::dropIfExists('lucky_draw_entries');
    }
};
