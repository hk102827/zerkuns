<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('user_promotions', function (Blueprint $table) {
                $table->dropColumn('status');
            });

            Schema::table('user_promotions', function (Blueprint $table) {
                $table->enum('status', ['paid', 'pending_payment', 'pending_admin_review', 'pending_details', 'active', 'expired'])->default('paid');
            });

            return;
        }

        DB::statement("ALTER TABLE user_promotions MODIFY status ENUM('paid', 'pending_payment', 'pending_admin_review', 'pending_details', 'active', 'expired') NOT NULL DEFAULT 'paid'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('user_promotions', function (Blueprint $table) {
                $table->dropColumn('status');
            });

            Schema::table('user_promotions', function (Blueprint $table) {
                $table->enum('status', ['paid', 'pending_details', 'active', 'expired'])->default('paid');
            });

            return;
        }

        DB::statement("ALTER TABLE user_promotions MODIFY status ENUM('paid', 'pending_details', 'active', 'expired') NOT NULL DEFAULT 'paid'");
    }
};
