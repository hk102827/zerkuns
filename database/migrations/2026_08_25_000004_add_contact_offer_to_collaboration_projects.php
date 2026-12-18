<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collaboration_projects', function (Blueprint $table) {
            $table->string('contact_details', 255)->nullable()->after('description');
            $table->text('offer_details')->nullable()->after('contact_details');
        });
    }

    public function down(): void
    {
        Schema::table('collaboration_projects', function (Blueprint $table) {
            $table->dropColumn(['contact_details', 'offer_details']);
        });
    }
};
