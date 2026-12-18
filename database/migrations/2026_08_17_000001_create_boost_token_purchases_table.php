<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('boost_token_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('token_name');            // e.g. Gold Token
            $table->decimal('multiplier', 8, 2)->default(1); // e.g. 3.00
            $table->decimal('usdt_price', 12, 2)->default(0);
            $table->unsignedBigInteger('points_before')->default(0);
            $table->unsignedBigInteger('points_after')->default(0);
            $table->unsignedBigInteger('bonus_points')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boost_token_purchases');
    }
};
