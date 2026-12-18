<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('middle_man_applications', function (Blueprint $table) {
            $table->string('cnic_number', 30)->nullable()->after('phone');
            $table->string('cnic_image')->nullable()->after('cnic_number');
            $table->text('address')->nullable()->after('cnic_image');
        });
    }

    public function down(): void
    {
        Schema::table('middle_man_applications', function (Blueprint $table) {
            $table->dropColumn(['cnic_number', 'cnic_image', 'address']);
        });
    }
};
