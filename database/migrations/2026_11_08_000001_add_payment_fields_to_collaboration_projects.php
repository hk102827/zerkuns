<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collaboration_projects', function (Blueprint $table) {
            $table->decimal('submission_fee', 8, 2)->default(0)->after('status');
            $table->timestamp('paid_at')->nullable()->after('submission_fee');
        });
    }

    public function down(): void
    {
        Schema::table('collaboration_projects', function (Blueprint $table) {
            $table->dropColumn(['submission_fee', 'paid_at']);
        });
    }
};
