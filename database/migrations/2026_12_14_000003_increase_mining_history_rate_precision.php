<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_mining_histories', function (Blueprint $table) {
            $table->decimal('mining_rate', 24, 16)->change();
        });
    }

    public function down(): void
    {
        Schema::table('user_mining_histories', function (Blueprint $table) {
            $table->decimal('mining_rate', 20, 12)->change();
        });
    }
};