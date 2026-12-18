<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('user_boosts')->where('boost_type', 'vip_miner')->delete();
    }

    public function down(): void
    {
        // Deleted purchases cannot be restored.
    }
};
