<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->unsignedTinyInteger('duration_days')->default(30)->after('status');
            $table->timestamp('expires_at')->nullable()->after('duration_days');
        });

        Schema::create('task_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ad_id')->nullable()->constrained('ads')->nullOnDelete();
            $table->string('title');
            $table->string('link')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('reward_points');
            $table->string('completion_mode', 20);
            $table->unsignedInteger('view_duration_seconds')->nullable();
            $table->unsignedTinyInteger('duration_days')->nullable();
            $table->string('status', 20);
            $table->string('event', 30);
            $table->timestamp('changed_at');
            $table->timestamps();
            $table->index(['ad_id', 'changed_at']);
        });

        DB::table('ads')->orderBy('id')->get()->each(function ($ad): void {
            DB::table('task_histories')->insert([
                'ad_id' => $ad->id,
                'title' => $ad->title,
                'link' => $ad->link,
                'description' => $ad->description,
                'reward_points' => $ad->reward_points,
                'completion_mode' => $ad->completion_mode ?? 'click',
                'view_duration_seconds' => $ad->view_duration_seconds ?? 15,
                'duration_days' => $ad->duration_days,
                'status' => $ad->status,
                'event' => 'existing',
                'changed_at' => $ad->created_at ?? now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_histories');

        Schema::table('ads', function (Blueprint $table) {
            $table->dropColumn(['duration_days', 'expires_at']);
        });
    }
};
