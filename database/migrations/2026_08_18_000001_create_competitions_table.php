<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->decimal('entry_fee', 12, 2)->default(2.00);
            $table->decimal('reward_amount', 12, 2)->default(50.00);
            $table->string('status')->default('active'); // active, completed
            $table->timestamps();
        });

        Schema::create('competition_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('entered'); // entered, selected
            $table->timestamps();
        });

        Schema::create('competition_winners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('prize_amount', 12, 2)->nullable();
            $table->string('status')->default('pending'); // pending, credited
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competition_winners');
        Schema::dropIfExists('competition_participants');
        Schema::dropIfExists('competitions');
    }
};

