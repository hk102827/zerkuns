<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@zerkun.com');
        $password = env('ADMIN_PASSWORD', 'admin123');

        Admin::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Project Admin',
                'password' => Hash::make($password),
            ]
        );
    }
}

