<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('middle_man_applications', function (Blueprint $table) {
            $table->string('profile_image')->nullable();
            $table->string('cnic_front_image')->nullable();
            $table->string('cnic_back_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('middle_man_applications', function (Blueprint $table) {
            $table->dropColumn(['profile_image', 'cnic_front_image', 'cnic_back_image']);
        });
    }
};