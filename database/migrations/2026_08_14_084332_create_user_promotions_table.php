<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title')->nullable();
            $table->longText('message')->nullable();
            $table->string('website_link')->nullable();
            $table->decimal('price_paid', 10, 2)->default(20.00);
            $table->enum('status', ['paid', 'pending_payment', 'pending_admin_review', 'pending_details', 'active', 'expired'])->default('paid');
            $table->timestamp('purchased_at')->nullable();
            $table->timestamp('active_from')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_promotions');
    }
};
