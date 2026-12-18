<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('points')->default(0)->after('id');
            $table->unsignedBigInteger('total_clicks')->default(0)->after('points');
            $table->boolean('is_admin')->default(false)->after('total_clicks');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['points', 'total_clicks', 'is_admin']);
        });
    }
};

