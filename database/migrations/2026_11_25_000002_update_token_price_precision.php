<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('token_details', function (Blueprint $table) {
            $table->decimal('price', 20, 10)->change();
        });

        DB::table('token_details')->update(['price' => '0.0000000009']);
    }

    public function down(): void
    {
        Schema::table('token_details', function (Blueprint $table) {
            $table->decimal('price', 18, 8)->change();
        });
    }
};
