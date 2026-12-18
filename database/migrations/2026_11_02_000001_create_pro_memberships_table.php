<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pro_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('plan_id');
            $table->decimal('price_paid', 12, 2);
          $table->dateTime('starts_at');
            $table->dateTime('expires_at')->index();
            $table->timestamps();

            $table->index(['user_id', 'expires_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('pro_membership_id')
                ->nullable()
                ->after('mining_ends_at')
                ->constrained('pro_memberships')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pro_membership_id');
        });

        Schema::dropIfExists('pro_memberships');
    }
};
