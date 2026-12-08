<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $username = env('ADMIN_SEED_USERNAME', 'admin');
        $password = env('ADMIN_SEED_PASSWORD');

        if (!is_string($password) || $password === '') {
            throw new RuntimeException('Set ADMIN_SEED_PASSWORD before running the database seeder.');
        }

        Admin::firstOrCreate(
            ['admin_username' => $username],
            [
                'admin_name' => env('ADMIN_SEED_NAME', 'Administrator'),
                'admin_password' => Hash::make($password),
            ]
        );
    }
}
