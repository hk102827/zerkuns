<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('mining_started_at')->nullable()->after('mining_level');
            $table->timestamp('mining_last_credited_at')->nullable()->after('mining_started_at');
            $table->timestamp('mining_ends_at')->nullable()->after('mining_last_credited_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'mining_started_at',
                'mining_last_credited_at',
                'mining_ends_at',
            ]);
        });
    }
};