<?php

namespace App\Services\Trainer;

use App\Models\User;
use App\Repositories\Trainer\TrainerRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class TrainerService
{
    public function __construct(
        protected TrainerRepository $repository
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    public function getById(int $id): User
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): User
    {
        return $this->repository->create($data);
    }

    public function update(User $trainer, array $data): User
    {
        if ($trainer->role !== 'trainer') {
            throw ValidationException::withMessages([
                'trainer' => ['Selected user is not a trainer.'],
            ]);
        }

        if (isset($data['password']) && $data['password']) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->repository->update(
            $trainer,
            $data
        );
    }

    public function delete(User $trainer): void
    {
        if ($trainer->role !== 'trainer') {
            throw ValidationException::withMessages([
                'trainer' => ['Selected user is not a trainer.'],
            ]);
        }

        if ($trainer->classesTrained()->exists()) {
            throw ValidationException::withMessages([
                'trainer' => [
                    'Cannot delete a trainer assigned to classes.'
                ],
            ]);
        }

        $this->repository->delete($trainer);
    }

    public function changeStatus(
        User $trainer,
        string $status
    ): User {
        if ($trainer->role !== 'trainer') {
            throw ValidationException::withMessages([
                'trainer' => ['Selected user is not a trainer.'],
            ]);
        }

        return $this->repository->update(
            $trainer,
            ['status' => $status]
        );
    }
}
