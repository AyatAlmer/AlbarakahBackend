<?php

namespace App\Services\Trainer;

use App\Models\Assignment;
use App\Models\ClassRoom;
use App\Repositories\Trainer\AssignmentRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class AssignmentService
{
    public function __construct(
        protected AssignmentRepository $repository
    ) {}

    public function getByClass(
        int $trainerId,
        ClassRoom $classRoom
    ): LengthAwarePaginator {
        $this->ensureTrainerOwnsClass(
            $trainerId,
            $classRoom
        );

        return $this->repository->getByClass($classRoom);
    }

    public function create(
        int $trainerId,
        ClassRoom $classRoom,
        array $data
    ): Assignment {
        $this->ensureTrainerOwnsClass(
            $trainerId,
            $classRoom
        );

        $filePath = $data['file']->store(
            'assignments',
            'public'
        );

        unset($data['file']);

        $data['class_id'] = $classRoom->id;
        $data['trainer_id'] = $trainerId;
        $data['file_path'] = $filePath;

        return $this->repository->create($data);
    }

    public function getById(
        int $trainerId,
        Assignment $assignment
    ): Assignment {
        $this->ensureTrainerOwnsAssignment(
            $trainerId,
            $assignment
        );

        return $this->repository->findById(
            $assignment->id
        );
    }

    public function update(
        int $trainerId,
        Assignment $assignment,
        array $data
    ): Assignment {
        $this->ensureTrainerOwnsAssignment(
            $trainerId,
            $assignment
        );

        if (isset($data['file'])) {
            if ($assignment->file_path) {
                Storage::disk('public')->delete(
                    $assignment->file_path
                );
            }

            $data['file_path'] = $data['file']->store(
                'assignments',
                'public'
            );

            unset($data['file']);
        }

        return $this->repository->update(
            $assignment,
            $data
        );
    }

    public function delete(
        int $trainerId,
        Assignment $assignment
    ): void {
        $this->ensureTrainerOwnsAssignment(
            $trainerId,
            $assignment
        );

        if ($assignment->file_path) {
            Storage::disk('public')->delete(
                $assignment->file_path
            );
        }

        $this->repository->delete($assignment);
    }

    protected function ensureTrainerOwnsClass(
        int $trainerId,
        ClassRoom $classRoom
    ): void {
        if ($classRoom->trainer_id !== $trainerId) {
            abort(404);
        }
    }

    protected function ensureTrainerOwnsAssignment(
        int $trainerId,
        Assignment $assignment
    ): void {
        if ($assignment->trainer_id !== $trainerId) {
            abort(404);
        }
    }

    public function getSubmissions(
        int $trainerId,
        Assignment $assignment
    ): LengthAwarePaginator {
        $this->ensureTrainerOwnsAssignment(
            $trainerId,
            $assignment
        );

        return $this->repository->getSubmissions(
            $assignment
        );
    }
}
