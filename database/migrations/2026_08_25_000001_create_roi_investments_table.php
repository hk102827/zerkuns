
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roi_investments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('plan_name');
            $table->decimal('amount_invested', 12, 2);
            $table->unsignedInteger('shares');
            $table->decimal('daily_roi_per_share', 12, 4);
            $table->decimal('roi_earned', 14, 4)->default(0);

            $table->dateTime('last_claimed_at');
            $table->dateTime('ends_at');

            $table->string('status', 20)->default('active');

            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roi_investments');
    }
};
