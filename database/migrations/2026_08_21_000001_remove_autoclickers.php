<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::table('user_boosts')->where('boost_type', 'autoclicker')->delete();

        if (Schema::hasColumn('users', 'last_auto_click_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('last_auto_click_at');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('users', 'last_auto_click_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('last_auto_click_at')->nullable()->after('total_clicks');
            });
        }
    }
};
