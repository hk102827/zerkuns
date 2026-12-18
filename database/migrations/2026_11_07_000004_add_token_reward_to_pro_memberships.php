<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pro_memberships', function (Blueprint $table) {
            $table->unsignedBigInteger('token_reward')->default(0)->after('price_paid');
        });
    }

    public function down(): void
    {
        Schema::table('pro_memberships', function (Blueprint $table) {
            $table->dropColumn('token_reward');
        });
    }
};
