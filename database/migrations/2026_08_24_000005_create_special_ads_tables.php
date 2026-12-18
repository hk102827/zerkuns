<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('special_ads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('link')->nullable();
            $table->unsignedInteger('reward_points')->default(1);
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->index(['status', 'sort_order']);
        });

        Schema::create('user_special_ad_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('special_ad_id')->constrained('special_ads')->cascadeOnDelete();
            $table->unsignedInteger('reward_points');
            $table->timestamp('completed_at');
            $table->timestamps();
            $table->unique(['user_id', 'special_ad_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_special_ad_completions');
        Schema::dropIfExists('special_ads');
    }
};
