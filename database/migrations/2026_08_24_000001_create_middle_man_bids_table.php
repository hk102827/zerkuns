<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('middle_man_bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10);
            $table->unsignedBigInteger('min_tokens');
            $table->unsignedBigInteger('max_tokens');
            $table->decimal('min_price', 15, 8);
            $table->decimal('max_price', 15, 8);
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->index(['status', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('middle_man_bids');
    }
};
