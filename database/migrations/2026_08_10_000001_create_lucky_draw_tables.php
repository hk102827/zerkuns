<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lucky_draws', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->decimal('entry_fee', 12, 2)->default(10.00);
            $table->string('draw_month', 7); // YYYY-MM
            $table->string('status')->default('active'); // active, completed
            $table->timestamps();
        });

        Schema::create('lucky_draw_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lucky_draw_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('pending'); // pending, selected
            $table->timestamps();
        });

        Schema::create('lucky_draw_winners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lucky_draw_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('box_title')->nullable();
            $table->decimal('prize_amount', 12, 2)->nullable();
            $table->string('status')->default('unopened'); // unopened, opened
            $table->timestamp('opened_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lucky_draw_winners');
        Schema::dropIfExists('lucky_draw_participants');
        Schema::dropIfExists('lucky_draws');
    }
};
