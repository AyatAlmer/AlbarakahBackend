<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('ChangeMe@123'),
            'phone' => null,
            'role' => 'admin',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Trainer One',
            'email' => 'trainer@example.com',
            'password' => Hash::make('ChangeMe@123'),
            'phone' => null,
            'role' => 'trainer',
            'status' => 'active',
        ]);
    }
}
