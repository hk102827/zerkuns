<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

    public function down(): void
    {
        Schema::dropIfExists('premium_spin_wheels');
    }
};
