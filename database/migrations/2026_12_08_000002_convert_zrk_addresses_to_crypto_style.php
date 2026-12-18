<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('zrk_address', 42)->nullable()->change();
        });

        DB::table('users')
            ->orderBy('id')
            ->chunkById(100, function ($users) {
                foreach ($users as $user) {
                    if (preg_match('/\A0x[a-f0-9]{40}\z/', (string) $user->zrk_address)) {
                        continue;
                    }

                    do {
                        $address = '0x' . bin2hex(random_bytes(20));
                    } while (DB::table('users')->where('zrk_address', $address)->exists());

                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['zrk_address' => $address]);
                }
            });
    }

    public function down(): void
    {
        DB::table('users')
            ->orderBy('id')
            ->chunkById(100, function ($users) {
                foreach ($users as $user) {
                    do {
                        $address = 'ZRK' . strtoupper(bin2hex(random_bytes(12)));
                    } while (DB::table('users')->where('zrk_address', $address)->exists());

                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['zrk_address' => $address]);
                }
            });

        Schema::table('users', function (Blueprint $table) {
            $table->string('zrk_address', 27)->nullable()->change();
        });
    }
};
