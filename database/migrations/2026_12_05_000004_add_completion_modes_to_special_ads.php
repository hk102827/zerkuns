<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('special_ads', function (Blueprint $table) {
            $table->string('completion_mode')->default('click');
            $table->unsignedInteger('view_duration_seconds')->default(15);
        });

        Schema::create('user_special_ad_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('special_ad_id')->constrained('special_ads')->cascadeOnDelete();
            $table->timestamp('started_at');
            $table->timestamps();
            $table->unique(['user_id', 'special_ad_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_special_ad_views');

        Schema::table('special_ads', function (Blueprint $table) {
            $table->dropColumn(['completion_mode', 'view_duration_seconds']);
        });
    }
};
