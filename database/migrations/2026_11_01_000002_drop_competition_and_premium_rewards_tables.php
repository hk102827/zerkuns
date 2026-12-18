<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('competition_winners');
        Schema::dropIfExists('competition_participants');
        Schema::dropIfExists('competitions');
        Schema::dropIfExists('premium_spin_wheels');
        Schema::dropIfExists('premium_boxes');
    }

    public function down(): void
    {
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->decimal('entry_fee', 12, 2)->default(2.00);
            $table->decimal('reward_amount', 12, 2)->default(50.00);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('competition_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('entered');
            $table->timestamps();
        });

        Schema::create('competition_winners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('prize_amount', 12, 2)->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('premium_boxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('crypto_payments')->nullOnDelete();
            $table->string('reward_type', 30);
            $table->unsignedInteger('reward_id')->nullable();
            $table->string('reward_name');
            $table->text('reward_description')->nullable();
            $table->string('status', 20)->default('unopened');
            $table->timestamp('purchased_at');
            $table->timestamp('opened_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status']);
        });

        Schema::create('premium_spin_wheels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('crypto_payments')->nullOnDelete();
            $table->string('category', 30);
            $table->string('reward_type', 30);
            $table->unsignedInteger('reward_id')->nullable();
            $table->string('reward_name');
            $table->text('reward_description')->nullable();
            $table->json('reward_sequence');
            $table->string('status', 20)->default('unopened');
            $table->timestamp('purchased_at');
            $table->timestamp('opened_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'category', 'status']);
        });
    }
};
