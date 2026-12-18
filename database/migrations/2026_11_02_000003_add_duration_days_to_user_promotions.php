<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_promotions', function (Blueprint $table) {
            $table->unsignedSmallInteger('duration_days')->default(1)->after('website_link');
        });
    }

    public function down(): void
    {
        Schema::table('user_promotions', function (Blueprint $table) {
            $table->dropColumn('duration_days');
        });
    }
};
