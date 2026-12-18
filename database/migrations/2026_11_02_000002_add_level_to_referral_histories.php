<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('referral_histories', function (Blueprint $table) {
            $table->unsignedTinyInteger('level')->default(1)->after('referred_user_id');
            $table->index(['user_id', 'level']);
        });
    }

    public function down(): void
    {
        Schema::table('referral_histories', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'level']);
            $table->dropColumn('level');
        });
    }
};
