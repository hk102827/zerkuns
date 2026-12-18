<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_boosts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('boost_type');            // 'booster' or 'autoclicker'
            $table->unsignedBigInteger('boost_id');  // the booster/autoclicker ID
            $table->string('name');                   // name of the boost
            $table->string('description')->nullable();
            $table->unsignedInteger('level')->default(1);
            $table->decimal('purchased_price', 12, 2)->default(0);
            $table->timestamps();

            // Prevent duplicate purchase of same boost for same user
            $table->unique(['user_id', 'boost_type', 'boost_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_boosts');
    }
};
