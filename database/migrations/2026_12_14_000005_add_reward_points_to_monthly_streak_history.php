<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_level_up_histories', function (Blueprint $table) {
            $table->unsignedInteger('reward_points')->default(0)->after('claim_type');
        });
    }

    public function down(): void
    {
        Schema::table('user_level_up_histories', function (Blueprint $table) {
            $table->dropColumn('reward_points');
        });
    }
};