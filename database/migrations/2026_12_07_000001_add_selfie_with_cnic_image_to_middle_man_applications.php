<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('middle_man_applications', function (Blueprint $table) {
            $table->string('selfie_with_cnic_image')->nullable()->after('cnic_back_image');
        });
    }

    public function down(): void
    {
        Schema::table('middle_man_applications', function (Blueprint $table) {
            $table->dropColumn('selfie_with_cnic_image');
        });
    }
};