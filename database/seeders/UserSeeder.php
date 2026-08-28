<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'password' => '12345678',
            'phone' => null,
            'role' => 'admin',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Trainer One',
            'email' => 'trainer@example.com',
            'password' => '12345678',
            'phone' => null,
            'role' => 'trainer',
            'status' => 'active',
        ]);
    }
}
