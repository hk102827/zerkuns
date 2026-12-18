<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('token_details', function (Blueprint $table) {
            $table->id();
            $table->decimal('price', 18, 8);
            $table->date('official_launch_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('token_details');
    }
};
