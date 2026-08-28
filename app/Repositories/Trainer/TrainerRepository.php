<?php

namespace App\Repositories\Trainer;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class TrainerRepository
{
    public function getAll(): Collection
    {
        return User::query()
            ->where('role', 'trainer')
            ->withCount('classesTrained')
            ->latest()
            ->get();
    }

    public function findById(int $id): User
    {
        return User::query()
            ->where('role', 'trainer')
            ->withCount('classesTrained')
            ->findOrFail($id);
    }

    public function create(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'phone' => $data['phone'] ?? null,
            'role' => 'trainer',
            'status' => $data['status'] ?? 'active',
        ]);
    }

    public function update(User $trainer, array $data): User
    {
        $trainer->update($data);

        return $trainer->refresh();
    }

    public function delete(User $trainer): void
    {
        $trainer->delete();
    }
}
