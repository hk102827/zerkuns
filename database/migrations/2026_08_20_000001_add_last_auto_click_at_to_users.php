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
        if (!Schema::hasColumn('users', 'last_auto_click_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('last_auto_click_at')->nullable()->after('total_clicks');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'last_auto_click_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('last_auto_click_at');
            });
        }
    }
};
