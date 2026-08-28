<?php

namespace App\Repositories\Auth;

use App\Models\User;

class AuthRepository
{
    public function createStudent(array $data): User
    {
        return User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'phone'    => $data['phone'] ?? null,
            'role'     => 'student',
            'status'   => 'active',
        ]);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }
}
